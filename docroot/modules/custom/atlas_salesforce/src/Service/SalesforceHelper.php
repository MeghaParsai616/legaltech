<?php

namespace Drupal\atlas_salesforce\Service;

use DateTime;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\salesforce\SelectQuery;
use Drupal\salesforce\SFID;
use Drupal\taxonomy\Entity\Term;
use Drupal\taxonomy\TermInterface;

class SalesforceHelper {

  /** @var \Drupal\salesforce\Rest\RestClientInterface */
  protected $client;

  /** @var \Drupal\Core\Entity\EntityStorageInterface  */
  protected $termStorage;

  /** @var \Psr\Log\LoggerInterface */
  protected $logger;

  /**
   * Determines if environment is prod and if is able or not to push content to SF.
   *
   * @see src/Service/FacilityToSalesforceActions.php
   *
   * @var boolean
   */
  protected $avoid_push_to_sf = TRUE;

  public function __construct() {
    $this->client = \Drupal::service('salesforce.client');
    $this->termStorage = \Drupal::service('entity_type.manager')->getStorage('taxonomy_term');
    $this->facilityStorage = \Drupal::service('entity_type.manager')->getStorage('facility_entity');
    $host = \Drupal::request()->getSchemeAndHttpHost();
    $sf_provider = \Drupal::configFactory()
      ->getEditable('salesforce.settings')
      ->get('salesforce_auth_provider');
    $sf_login_url = \Drupal::configFactory()
      ->getEditable('salesforce.salesforce_auth.' . $sf_provider)
      ->get('provider_settings')['login_url'];
    if ((str_contains($host, 'treatmentatlas.org') &&
        str_contains($sf_login_url, 'https://login.salesforce.com')) or
        str_contains($sf_login_url, 'https://test.salesforce.com')) {
      $this->avoid_push_to_sf = FALSE;
    }
  }

  /**
   * Returns the list of Account Ids that need to be synced.
   */
  public function getAccountIdsToSync($limit = 10) {
    $query = new SelectQuery('Account');
    $query->fields = ['Id'];
    $query->conditions = [['Sync_to_ATLAS__c', '=', 'TRUE']];
    $query->limit = $limit;

    $result = NULL;
    try {
      $result = $this->client->query($query);
    }
    catch (\Exception $e) {
      \Drupal::logger('atlas_salesforce')->warning($e->getMessage());
    }

    $sfids = [];
    if ($result) {
      foreach ($result->records() as $sfid => $record) {
        $sfids[] = $sfid;
      }
    }
    return $sfids;
  }

  /**
   * Returns the list of Account Ids that need to be synced.
   */
  public function getParentAccounts($sfid = NULL) {
    $query = new SelectQuery('Account');
    $query->fields = [
      'Id',
      'X18_Char_Account_ID__c',
      'Name',
    ];
    if (!is_null($sfid)) {
      $query->conditions = [['Id', '=', "'$sfid'"]];
    }
    else {
      $query->conditions = [['Type', '=', "'ATLAS Parent Organization'"]];
    }

    $result = NULL;
    try {
      $result = $this->client->query($query);
    }
    catch (\Exception $e) {
      \Drupal::logger('atlas_salesforce')->warning($e->getMessage());
    }

    $data = [];
    if ($result) {
      foreach ($result->records() as $id => $record) {
        $data[$id] = $record;
      }
    }
    return $data;
  }

  /**
   * Returns the list of Account Ids that need to be synced.
   */
  public function getParentID($sfid) {
    $query = new SelectQuery('Account');
    $query->fields = [
      'Id',
      'ParentId',
    ];
    $query->conditions[] = ['Id', '=', "'$sfid'"];

    $result = NULL;
    try {
      $result = $this->client->query($query);
    }
    catch (\Exception $e) {
      \Drupal::logger('atlas_salesforce')->warning($e->getMessage());
    }

    $data = [];
    if ($result) {
      foreach ($result->records() as $id => $record) {
        $data[$id] = $record;
      }
    }
    if (!empty($data)) {
      return $data[$sfid];
    }
    return FALSE;
  }

  /**
   * Returns a parent_org taxonomy term
   *
   * @param $sfid
   *
   * @return \Drupal\taxonomy\Entity\Term|false
   */
  public function getParentOrg($sfid) {
    if (empty($sfid)) {
      return FALSE;
    }
    $parent_org = $this->getTerm(['field_salesforce_id' => $sfid], 'parent_org');
    if (empty($parent_org)) {
      $parentOrgData = $this->getParentAccounts($sfid);
      if (!empty($parentOrgData[$sfid])) {
        $parent_org = Term::create([
          'vid' => 'parent_org',
          'name' => $parentOrgData[$sfid]->field('Name'),
          'field_salesforce_id' => [$parentOrgData[$sfid]->field('Id')],
        ]);
        $parent_org->save();
      }
      else {
        \Drupal::logger('atlas_salesforce')->warning("Failed to load data for $sfid.");
        return FALSE;
      }
    }

    return $parent_org;
  }

  /**
   * Returns a list of facility Ids that need to be Synced.
   */
  public function getFacilitiesToSync($limit = 10) {
    $query = $this->facilityStorage->getQuery();
    $orGroup = $query->orConditionGroup()
      ->condition('field_exported', FALSE)
      ->condition('field_exported', NULL, 'IS NULL');
    $query->condition($orGroup);
    $query->sort('id');
    $query->range(0, $limit);
    $fids = $query->execute();
    return $fids;
  }

  /**
   * Return non synced facilities for debugging purposes.
   */
  public function getNonSyncedFacilities($limit = 10) {
    $results = [];
    $query = $this->facilityStorage->getQuery();
    $orGroup = $query->orConditionGroup()
      ->condition('field_exported', FALSE)
      ->condition('field_exported', NULL, 'IS NULL');
    $query->condition($orGroup);
    $query->sort('id');
    $query->range(0, $limit);
    $fids = $query->execute();

    $facilities = $this->facilityStorage->loadMultiple($fids);
    foreach ($facilities as $facility) {
      $result['id'] = $facility->id();
      $result['name'] = $facility->name->value;
      $result['case_id'] = $facility->case_id->value;
      $result['salesforce_id'] = $facility->salesforce_id->value;
      $results[] = $result;
    }

    return $results;
  }

  public function setAtlasSync($sfid, bool $value = FALSE) {
    $values = [
      'Sync_to_ATLAS__c' => $value
    ];
    $this->updateObject('Account', $sfid, $values);
  }

  public function updateObject($object_type, $sfid, array $values) {
    try {
      $this->client->objectUpdate($object_type, $sfid, $values);
      return TRUE;
    }
    catch (\Exception $e) {
      $this->logger->warning($e->getMessage());
    }
  }

  public function valueConvert($object_type, $params) {
    $describe = $this
      ->client
      ->objectDescribe($object_type);

    foreach ($params as $field => &$value) {

      try {
        $field_definition = $describe->getField($field);
      } catch (\Exception $e) {
        $this->logger->warning($e->getMessage());
        continue;
      }

      switch (strtolower($field_definition['type'])) {
        case 'boolean':
          if ($value == 'false') {
            $value = FALSE;
          }
          $value = (bool) $value;
          break;

        case 'date':
        case 'datetime':
          if (!empty($value)) {
            $date = new DrupalDateTime($value, 'UTC');
            $value = $date->format(DateTime::ISO8601);
          }
          break;

        case 'double':
          $value = (double) $value;
          break;

        case 'integer':
          $value = (int) $value;
          break;

        case 'multipicklist':
          if (is_array($value)) {
            $value = implode(';', $value);
          }
          break;

        case 'id':
        case 'reference':
          if (empty($value)) {
            break;
          }
          // If value is an SFID, cast to string.
          if ($value instanceof SFID) {
            $value = (string) $value;
          }
          // Otherwise, send it through SFID constructor & cast to validate.
          else {
            $value = (string) (new SFID($value));
          }
          break;
      }

      if ($field_definition['length'] > 0 && strlen($value) > $field_definition['length']) {
        $value = substr($value, 0, $field_definition['length']);
      }
    }

    return $params;
  }

  public function getTermNames(FieldItemListInterface $field) {
    $terms = $field->referencedEntities();
    $names = [];
    foreach ($terms as $term) {
      $names[] = $term->name->value;
    }
    return $names;
  }

  public function getTermIds($values, $vid) : array {
    $tids = [];
    if (empty(trim($values))) {
      return [];
    }

    $items = explode(';', $values);
    foreach ($items as $item) {
      // Ignore empty strings.
      if (empty(trim($item))) {
        continue;
      }

      $tid = $this->getTermId($item, $vid);
      if (!empty($tid)) {
        $tids[] = $tid;
      }
    }
    return $tids;
  }

  public function getTermId($value, $vid, $field='name') {
    $properties = [];
    if (!empty($value)) {
      $properties[$field] = $value;
    }
    if (!empty($vid)) {
      $properties['vid'] = $vid;
    }
    $terms = $this->termStorage->loadByProperties($properties);
    $term = reset($terms);
    return $term instanceof ContentEntityInterface ? $term->id() : NULL;
  }

  public function getTerm(array $info, string $vid) {
    $properties = [];
    foreach ($info as $key => $value) {
      $properties[$key] = $value;
    }
    if (!empty($vid)) {
      $properties['vid'] = $vid;
    }
    $terms = $this->termStorage->loadByProperties($properties);
    $term = reset($terms);
    return $term instanceof Term ? $term : NULL;
  }

  /**
   * Returns the list of Account Ids that need to be synced.
   */
  public function getIdByParentOrg($parent_id, $limit = 1) {
    $query = new SelectQuery('Account');
    $query->fields = ['Id'];
    $query->addCondition('Parent_Organization__c', "'" . strval($parent_id) . "'");
    $query->limit = $limit;

    $result = NULL;
    try {
      $result = $this->client->query($query);
    }
    catch (\Exception $e) {
      $this->logger->warning($e->getMessage());
    }

    $sfids = [];
    if ($result) {
      foreach ($result->records() as $sfid => $record) {
        $sfids[] = $sfid;
      }
    }
    return $sfids;
  }

  public function enqueuePush(ContentEntityInterface $entity) {
    // TODO:
  }

  /**
   * Returns if environment is prod and if set to avoid to push content to SF.
   */
  public function getAvoidPushToSF(){
    return $this->avoid_push_to_sf;
  }

}
