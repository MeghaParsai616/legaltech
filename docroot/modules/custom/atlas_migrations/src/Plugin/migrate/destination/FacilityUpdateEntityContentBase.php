<?php

namespace Drupal\atlas_migrations\Plugin\migrate\destination;

use Drupal\Core\Entity\EntityInterface;
use Drupal\create_facility_entity\Entity\FacilityEntity;
use Drupal\create_facility_entity\Entity\FacilityEntityInterface;
use Drupal\migrate\MigrateSkipProcessException;
use Drupal\migrate\Plugin\MigrationInterface;
use Drupal\migrate\Plugin\migrate\destination\EntityContentBase;
use Drupal\migrate\Row;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * @MigrateDestination(
 *   id = "update_facility",
 * )
 */
class FacilityUpdateEntityContentBase extends EntityContentBase {

    /** @var string $entityType */
  public static $entityType = 'facility_entity';

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition, MigrationInterface $migration = NULL) {
    return parent::create($container, $configuration, 'entity:' . static::$entityType, $plugin_definition, $migration);
  }

  /**
   * {@inheritdoc}
   */
  public function import(Row $row, array $old_destination_id_values = array()) {
    // Add custom code here, if needed.
    return parent::import($row, $old_destination_id_values);
  }

  /**
   * {@inheritdoc}
   */
  protected function getEntity(Row $row, array $old_destination_id_values) {
    $source = $row->getSource();
    $case_id = $source['ATLAS Case ID'] ?? NULL;
    if ($case_id) {
      $entities = $this->storage->loadByProperties(['case_id' => $case_id]);
    }
    $entity = reset($entities);
    if (!$entity instanceof FacilityEntityInterface) {
      throw new MigrateSkipProcessException('No Facilities match the Case ID: ' . $case_id);
    }

    $destination = $row->getDestination();
    $salesforce_id = $destination['salesforce_id'] ?? NULL;
    $entity->set('salesforce_id', $salesforce_id);
    return $entity;
  }

  protected function updateEntity(EntityInterface $entity, Row $row) {
    return $entity;
  }

}
