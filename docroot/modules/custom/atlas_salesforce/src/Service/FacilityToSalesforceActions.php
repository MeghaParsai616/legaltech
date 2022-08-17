<?php

namespace Drupal\atlas_salesforce\Service;

use Drupal\Core\Cache\Cache;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\EntityMalformedException;
use Drupal\salesforce\Rest\RestException;
use Drupal\salesforce\SObject;
use Drupal\taxonomy\Entity\Term;
use Drush\Drush;
use Exception;

define("CRON_SYNC_PULL_LIMIT", 100);
define("CRON_SYNC_PUSH_LIMIT", 100);
define("PROD_BASE_PATH", 'https://www.treatmentatlas.org');

class FacilityToSalesforceActions implements SalesforceActionsInterface {

  /** @var \Drupal\salesforce\Rest\RestClientInterface */
  protected $client;

  /** @var \Drupal\atlas_salesforce\Service\SalesforceHelper  */
  protected $sfHelper;

  /** @var \Drupal\Core\Entity\EntityStorageInterface  */
  protected $termStorage;

  /** @var \Drupal\Core\Entity\EntityStorageInterface  */
  protected $facilityStorage;

  /** @var Drupal\address\Repository\SubdivisionRepository */
  protected $subdivisionRepo;

  /** @var \Psr\Log\LoggerInterface */
  protected $logger;

  public function __construct() {
    $this->client = \Drupal::service('salesforce.client');
    $this->sfHelper = \Drupal::service('atlas2sf_helper');
    $this->termStorage = \Drupal::service('entity_type.manager')->getStorage('taxonomy_term');
    $this->facilityStorage = \Drupal::service('entity_type.manager')->getStorage('facility_entity');
    $this->subdivisionRepo = \Drupal::service('address.subdivision_repository');
    $this->logger = \Drupal::logger('atlas_salesforce');
  }

  public function push(ContentEntityInterface $entity, $options = []) {
    if ($this->sfHelper->getAvoidPushToSF()) {
      return;
    }

    if ($entity->skipPush) {
      unset($entity->skipPush);
      return;
    }

    $account = NULL;
    $sf_object = 'Account';
    $sf_sync_field = 'Id';
    $sf_id = $entity->salesforce_id->value ?? '';

    $atlas_url = $entity->toUrl()->setAbsolute(TRUE)->toString();
    $private_insurance_accepted = $this->sfHelper->getTermNames($entity->private_insurance_accepted);
    $treatment_type = $this->sfHelper->getTermNames($entity->treatment_type);
    $address = $entity->facility_address->first()->getValue();
    $city = $address['locality'];
    $state_name = $this->subdivisionRepo->getList(['US'])[$address['administrative_area']] ?? '';

    try {
      $sf_values = $this->sfHelper->valueConvert($sf_object, [
        'External_Facility_Name__c' => $entity->name->value ?? '',
        'Attested__c' => $entity->attested->value ?? FALSE,
        'ATLAS_Case_ID__c' => $entity->case_id->value ?? 0,
        'Facility_Hours_Inpatient_Residential__c' => $entity->facility_hours_ip->value ?? '',
        'Facility_Hours_Outpatient__c' => $entity->facility_hours_op->value ?? '',
        'Phone' => $entity->facility_phone->value ?? '',
        'Mission_Statement__c' => $entity->facility_mission->value ?? '',
        'Website' => $entity->facility_webpage->value ?? '',
        'ATLAS_URL__c' => $atlas_url ?? '',
        'Treatment_Type__c' => $treatment_type,
        'BillingStreet' => implode(', ', array_filter([trim($address['address_line1']), trim($address['address_line2'])])),
        'BillingCity' => $city,
        'BillingState' => $state_name,
        'BillingPostalCode' => $address['postal_code'] ?? '',
        'Private_Insurance_Accepted__c' => $private_insurance_accepted,
        'Parent_Organization__c' => $entity->facility_parent_organization->entity->name->value ?? '',
        'Offers_Sliding_Fee_Scale__c' => $entity->offers_sliding_fee_scale->value ?? NULL,
        'Email__c' => $entity->facility_email->value ?? '',
      ]);
    } catch (RestException $e) {
      $this->logger->warning($e->getMessage());
    }

    if (!empty($sf_values)) {
      try {
        $account = $this->client->objectUpsert(
          $sf_object,
          $sf_sync_field,
          $sf_id,
          $sf_values
        );
      } catch (RestException $e) {
        // TODO:
        $this->sfHelper->enqueuePush($entity);
      }
    }

    return $account;
  }

  /**
   * Pulls facility values from Salesforce.
   */
  public function pull($sfid) {
    $sf_object = 'Account';

    $account = NULL;
    if (!empty($sfid)) {
      try {
        $account = $this->client->objectRead(
          $sf_object,
          $sfid
        );
      } catch (Exception $e) {
        return;
      }
    }

    return $account;
  }

  /**
   * Updates an existing Facility entity.
   */
  public function update(ContentEntityInterface $entity) {
    $sfid = $entity->salesforce_id->value;
    $account = NULL;
    if (!empty($sfid)) {
      $account = $this->pull($sfid);
    }

    $updated_entity = NULL;
    if ($account instanceof SObject) {
      // Update the facility entity.
      $updated_entity = $entity;
      $updated_entity->set('name', $account->field('External_Facility_Name__c'));
      $updated_entity->set('attested', $account->field('Attested__c'));
      $updated_entity->set('case_id', $account->field('ATLAS_Case_ID__c'));
      $updated_entity->set('facility_hours_ip', $account->field('Facility_Hours_Inpatient_Residential__c'));
      $updated_entity->set('facility_hours_op', $account->field('Facility_Hours_Outpatient__c'));
      $updated_entity->set('facility_phone', $account->field('Phone'));
      $updated_entity->set('facility_mission', $account->field('Mission_Statement__c'));
      $updated_entity->set('facility_webpage', $account->field('Website'));

      $treatment_type_tids = $this->sfHelper->getTermIds($account->field('Treatment_Type__c'), 'treatment_type');
      $updated_entity->set('treatment_type', $treatment_type_tids);

      $address = $updated_entity->facility_address->first();
      $states = $this->subdivisionRepo->getList(['US']);
      $state_name = $account->field('BillingState');
      $state_code = array_search($state_name, $states);

      // First address line will be the BillingStreet until the first comma.
      [$address_line1, $address_line2] = explode(',', $account->field('BillingStreet'), 2);
      $address->set('address_line1', trim($address_line1));
      $address->set('address_line2', trim($address_line2));

      $address->set('locality', $account->field('BillingCity'));
      $address->set('administrative_area', $state_code);
      $address->set('postal_code', $account->field('BillingPostalCode'));
      $updated_entity->facility_address->set(0, $address);

      $state_tid = $this->sfHelper->getTermId($state_code, 'state', 'field_state_code');
      $updated_entity->set('facility_state', $state_tid);

      $private_insurance_tids = $this->sfHelper->getTermIds($account->field('Private_Insurance_Accepted__c'), 'private_insurance_accepted');
      $updated_entity->set('private_insurance_accepted', $private_insurance_tids);

      $parent_organization_tids = $this->sfHelper->getTermIds($account->field('Parent_Organization__c'), 'parent_organization');
      $updated_entity->set('facility_parent_organization', $parent_organization_tids);

      if (!empty($account->field('ParentId'))) {
        $parent_org = $this->sfHelper->getParentOrg($account->field('ParentId'));
        if ($parent_org) {
          $updated_entity->set('facility_parent_org', ['target_id' => $parent_org->id()]);
        }
      }
      else {
        $items = $updated_entity->get('facility_parent_org');
        for ($i = 0; $i < $items->count(); $i++) {
          $items->removeItem($i);
          // Caution: decrement the counter as removeItem() also does a rekey().
          $i--;
        }
      }

      $updated_entity->set('offers_sliding_fee_scale', $account->field('Offers_Sliding_Fee_Scale__c'));
      $updated_entity->set('facility_email', $account->field('Email__c'));
      $updated_entity->set('status', $account->field('Active_ATLAS_Facility__c'));
    }

    return $updated_entity;
  }

  /**
   * Creates a new Facility entity.
   */
  public function create($sfid) {
    $account = NULL;
    if (!empty($sfid)) {
      $account = $this->pull($sfid);
    }

    $new_entity = NULL;
    if (($account instanceof SObject) && $account->field('Sync_to_ATLAS__c') == TRUE) {
      $tids_private_insurance = $this->sfHelper->getTermIds($account->field('Private_Insurance_Accepted__c'), 'private_insurance_accepted');
      $tids_parent_organization = $this->sfHelper->getTermIds($account->field('Parent_Organization__c'), 'parent_organization');
      $parent_org_id = NULL;
      $parent_org = $this->sfHelper->getParentOrg($account->field('ParentId'));
      if ($parent_org) {
        $parent_org_id = ['target_id' => $parent_org->id()];
      }

      $states = $this->subdivisionRepo->getList(['US']);
      $state_name = $account->field('BillingState');
      $state_code = array_search($state_name, $states);
      $state_tid = $this->sfHelper->getTermId($state_code, 'state', 'field_state_code');
      // First address line will be the BillingStreet value until the first comma.
      [$address_line1, $address_line2] = explode(',', $account->field('BillingStreet'), 2);
      // Treatment type.
      $treatment_type_tids = $this->sfHelper->getTermIds(
        $account->field('Treatment_Type__c'),
        'treatment_type'
      );

      // Create the new facility.
      $new_entity = $this->facilityStorage->create([
        'name' => $account->field('External_Facility_Name__c'),
        'attested' => $account->field('Attested__c'),
        'case_id' => $account->field('ATLAS_Case_ID__c'),
        'salesforce_id' => $account->field('Id'),
        'facility_hours_ip' => $account->field('Facility_Hours_Inpatient_Residential__c'),
        'facility_hours_op' => $account->field('Facility_Hours_Outpatient__c'),
        'facility_phone' => $account->field('Phone'),
        'facility_mission' => $account->field('Mission_Statement__c'),
        'facility_webpage' => $account->field('Website'),
        'private_insurance_accepted' => $tids_private_insurance,
        'facility_parent_organization' => $tids_parent_organization,
        'facility_parent_org' => $parent_org_id,
        'offers_sliding_fee_scale' => $account->field('Offers_Sliding_Fee_Scale__c'),
        'facility_email' => $account->field('Email__c'),
        'treatment_type' => $treatment_type_tids,
        'facility_address' => [
          'country_code' => 'US',
          'address_line1' => $address_line1,
          'address_line2' => $address_line2,
          'locality' => $account->field('BillingCity'),
          'administrative_area' => $state_code,
          'postal_code' => $account->field('BillingPostalCode'),
        ],
        'facility_state' => $state_tid,
        'status' => $account->field('Active_ATLAS_Facility__c'),
      ]);
    }

    return $new_entity;
  }

  /**
   * Pulls Accounts from Salesforce that need to be synced.
   */
  public function syncPull() {
    $sfids = $this->sfHelper->getAccountIdsToSync(CRON_SYNC_PULL_LIMIT);
    foreach ($sfids as $sfid) {
      // Load entities by Salesforce ID.
      $properties = ['salesforce_id' => $sfid];
      $entities = $this->facilityStorage->loadByProperties($properties);
      $entity = reset($entities);
      if ($entity instanceof ContentEntityInterface) {
        // Update the existing facility.
        $updated_entity = $this->update($entity);
        if ($updated_entity instanceof ContentEntityInterface) {
          // TODO: remove when confirmed no longer needed:
          // $updated_entity->skipPush = TRUE;
          $updated_entity->save();
          // Set the account as processed by setting sync to false.
          $this->sfHelper->setAtlasSync($sfid, FALSE);
          // Log the result.
          $message = "Facility entity: " . $entity->name->value . " was successfully updated.";
          $this->logger->notice($message);
          if (PHP_SAPI === 'cli') {
            Drush::output()->writeln($message);
          }
        }
      }
      else {
        // Create a new facility entity.
        $new_entity = $this->create($sfid);
        if ($new_entity instanceof ContentEntityInterface) {
          $new_entity->skipPush = TRUE;
          $new_entity->save();
          // Set the account as processed by setting sync to false.
          $base_path = PROD_BASE_PATH;
          $values = [
            'Sync_to_ATLAS__c' => FALSE,
            'ATLAS_URL__c' => PROD_BASE_PATH . $new_entity->toUrl()->toString(),
          ];
          $this->sfHelper->updateObject('Account', $sfid, $values);
          // Log the result.
          $message = "Facility entity: " . $entity->name->value . " was successfully created.";
          $this->logger->notice($message);
          if (PHP_SAPI === 'cli') {
            Drush::output()->writeln($message);
          }
        }
      }
    }
  }

  /**
   * Push Facilities data to Salesforce in batches.
   */
  public function syncPush() {
    if ($this->sfHelper->getAvoidPushToSF()) {
      return;
    }
    $facility_ids = $this->sfHelper->getFacilitiesToSync(CRON_SYNC_PUSH_LIMIT);
    foreach ($facility_ids as $facility_id) {
      $entity = $this->facilityStorage->load($facility_id);
      if ($entity instanceof ContentEntityInterface) {
        if ($this->push($entity)) {
          $entity->set('field_exported', TRUE);
          // Prevents pushing facility data twice.
          // @see atlas_salesforce_entity_update().
          $entity->skipPush = TRUE;
          $entity->save();
          $message = "Facility entity: " . $entity->name->value . " was successfully pushed to Salesforce.";
          $this->logger->notice($message);
        }
      }
    }
  }

  public function syncParentAccounts($vid, $sfid = NULL) {
    $parentOrgData = $this->sfHelper->getParentAccounts($sfid);

    $counts = [
      'updated' => 0,
      'created' => 0,
      'skipped' => 0,
    ];
    foreach ($parentOrgData as $data) {
      $term = $this->sfHelper->getTerm(array('field_salesforce_id' => $data->field('Id')), $vid);

      if (!empty($term)) {
        if ($term->getName() != $data->field('Name')) {
          $term->setName($data->field('Name'));
          $term->save();
          $counts['updated']++;
        }
        else {
          $counts['skipped']++;
        }
      }
      else {
        $term = Term::create([
          'vid' => $vid,
          'name' => $data->field('Name'),
          'field_salesforce_id' => [$data->field('Id')],
        ]);
        $term->save();
        $counts['created']++;
      }
    }

    return $counts;
  }

  public function linkParentAccounts() {

  }

  public function supportsAction(ContentEntityInterface $entity = NULL, $action) {
    $sync_actions = [
      'syncPull',
      'syncPush',
      'syncParentAccounts',
      'getParentID',
    ];
    if (in_array($action, $sync_actions)) {
      return TRUE;
    };

    $entity_actions = [
      'push',
      'pull',
    ];
    if ($entity && $entity->bundle() === 'facility_entity' && in_array($action, $entity_actions)) {
      return TRUE;
    }
    return FALSE;
  }

}
