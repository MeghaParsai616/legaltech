<?php

namespace Drupal\atlas_salesforce\Service;

use DateTime;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\salesforce\SFID;

abstract class SalesforceActions {

  /** @var \Drupal\salesforce\Rest\RestClientInterface */
  protected $client;

  public function __construct() {
    $this->client = \Drupal::service('salesforce.client');
    $this->termStorage = \Drupal::service('entity_type.manager')->getStorage('taxonomy_term');
  }

  protected function valueConvert($object_type, $params) {

    $describe = $this
      ->client
      ->objectDescribe($object_type);

    foreach ($params as $field => &$value) {

      try {
        $field_definition = $describe->getField($field);
      } catch (\Exception $e) {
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

  public function getTermIds($values, $vid) {
    $tids = [];
    $items = explode(';', $values);
    foreach ($items as $item) {
      $tid = $this->getTermId($item, $vid);
      if (!empty($tid)) {
        $tids[] = $tid;
      }
    }
    return $tids;
  }

  protected function getTermId($name, $vid) {
    $properties = [];
    if (!empty($name)) {
      $properties['name'] = $name;
    }
    if (!empty($vid)) {
      $properties['vid'] = $vid;
    }
    $terms = $this->termStorage->loadByProperties($properties);
    $term = reset($terms);
    return $term instanceof ContentEntityInterface ? $term->id() : NULL;
  }

  abstract public function push(ContentEntityInterface $entity, $options);
  abstract public function pull(ContentEntityInterface $entity, $options);
  abstract public function supportsAction(ContentEntityInterface $entity, $action);

}
