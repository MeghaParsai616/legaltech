<?php

namespace Drupal\create_facility_entity;

use Drupal\Core\Entity\Sql\SqlContentEntityStorage;
use Drupal\Core\Session\AccountInterface;
use Drupal\create_facility_entity\Entity\FacilityEntityInterface;
use Drupal\Core\Entity\ContentEntityStorageInterface;

/**
 * Defines the storage handler class for Facility entity entities.
 *
 * This extends the base storage class, adding required special handling for
 * Facility entity entities.
 *
 * @ingroup create_facility_entity
 */
class FacilityEntityStorage extends SqlContentEntityStorage implements FacilityEntityStorageInterface {

  /**
   * {@inheritdoc}
   */
  public function revisionIds(FacilityEntityInterface $entity) {
    return $this->database->query(
      'SELECT vid FROM {facility_entity_revision} WHERE id=:id ORDER BY vid',
      [':id' => $entity->id()]
    )->fetchCol();
  }

  /**
   * {@inheritdoc}
   */
  public function userRevisionIds(AccountInterface $account) {
    return $this->database->query(
      'SELECT vid FROM {facility_entity_field_revision} WHERE uid = :uid ORDER BY vid',
      [':uid' => $account->id()]
    )->fetchCol();
  }

}
