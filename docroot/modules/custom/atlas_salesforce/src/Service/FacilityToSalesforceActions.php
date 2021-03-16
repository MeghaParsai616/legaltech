<?php

namespace Drupal\atlas_salesforce\Service;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\salesforce\Rest\RestException;
use Drupal\salesforce\SObject;
use Exception;

class FacilityToSalesforceActions implements SalesforceActionsInterface {

  public function __construct() {
    $this->client = \Drupal::service('salesforce.client');
    $this->sfHelper = \Drupal::service('atlas2sf_helper');
  }

  public function push(ContentEntityInterface $entity, $options) {
    $account = NULL;
    $sf_object = 'Account';
    $sf_sync_field = 'Id';
    $sf_sync_value = $entity->salesforce_id->value ?? '';

    if (!empty($sf_sync_value)) {
      $private_insurance_accepted = $this->sfHelper->getTermNames($entity->private_insurance_accepted);

      try {
        $sf_values = $this->sfHelper->valueConvert($sf_object, [
          'Name' => $entity->name->value ?? '',
          'Attested__c' => $entity->attested->value ?? FALSE,
          'ATLAS_Case_ID__c' => $entity->case_id->value ?? 0,
          'Facility_Hours_Inpatient_Residential__c' => $entity->facility_hours_ip->value ?? '',
          'Facility_Hours_Outpatient__c' => $entity->facility_hours_op->value ?? '',
          'Phone' => $entity->facility_phone->value ?? '',
          'Mission_Statement__c' => $entity->facility_mission->value ?? '',
          'Website' => $entity->facility_webpage->value ?? '',
          'Private_Insurance_Accepted__c' => $private_insurance_accepted,
          'Parent_Organization__c' => $entity->facility_parent_organization->entity->name->value ?? '',
          'Offers_Sliding_Fee_Scale__c' => $entity->offers_sliding_fee_scale->value ?? NULL ,
          'Email__c' => $entity->facility_email->value ?? '',
        ]);
      } catch (RestException $e) {
        //
      }
    }

    if (!empty($sf_values)) {
      try {
        $account = $this->client->objectUpsert(
          $sf_object,
          $sf_sync_field,
          $sf_sync_value,
          $sf_values
        );
      } catch (RestException $e) {
        //
      }
    }

    return $account;
  }

  /**
   * Pulls facility values from Salesforce.
   */
  public function pull(ContentEntityInterface $entity, $options) {
    $account = NULL;
    $sf_object = 'Account';
    $sf_sync_value = $entity->salesforce_id->value ?? '';

    try {
      $account = $this->client->objectRead(
        $sf_object,
        $sf_sync_value
      );
    } catch (Exception $e) {
      //
    }

    if (($account instanceof SObject)) {
      // Update the facility entity.
      $entity->set('name', $account->field('Name'));
      $entity->set('attested', $account->field('Attested__c'));
      $entity->set('case_id', $account->field('ATLAS_Case_ID__c'));
      $entity->set('facility_hours_ip', $account->field('Facility_Hours_Inpatient_Residential__c'));
      $entity->set('facility_hours_op', $account->field('Facility_Hours_Outpatient__c'));
      $entity->set('facility_phone', $account->field('Phone'));
      $entity->set('facility_mission', $account->field('Mission_Statement__c'));
      $entity->set('facility_webpage', $account->field('Website'));

      $tids = $this->sfHelper->getTermIds($account->field('Private_Insurance_Accepted__c'), 'private_insurance_accepted');
      $entity->set('private_insurance_accepted', $tids);

      $tids = $this->sfHelper->getTermIds($account->field('Parent_Organization__c'), 'parent_organization');
      $entity->set('facility_parent_organization', $tids);

      $entity->set('offers_sliding_fee_scale', $account->field('Offers_Sliding_Fee_Scale__c'));
      $entity->set('facility_email', $account->field('Email__c'));
    }

    return $entity;
  }

  public function supportsAction(ContentEntityInterface $entity, $action) {
    $supported_actions = [
      'push',
      'pull',
    ];
    if ($entity->bundle() === 'facility_entity' && in_array($action, $supported_actions)) {
      return TRUE;
    }
    return FALSE;
  }

}
