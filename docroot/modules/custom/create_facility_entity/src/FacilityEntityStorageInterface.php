<?php

namespace Drupal\create_facility_entity;

use Drupal\Core\Entity\ContentEntityStorageInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\create_facility_entity\Entity\FacilityEntityInterface;

/**
 * Defines the storage handler class for Facility entity entities.
 *
 * This extends the base storage class, adding required special handling for
 * Facility entity entities.
 *
 * @ingroup create_facility_entity
 */
interface FacilityEntityStorageInterface extends ContentEntityStorageInterface {

  /**
   * Gets a list of Facility entity revision IDs for a specific Facility entity.
   *
   * @param \Drupal\create_facility_entity\Entity\FacilityEntityInterface $entity
   *   The Facility entity entity.
   *
   * @return int[]
   *   Facility entity revision IDs (in ascending order).
   */
  public function revisionIds(FacilityEntityInterface $entity);

  /**
   * Gets a list of revision IDs having a given user as Facility entity author.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   *   The user entity.
   *
   * @return int[]
   *   Facility entity revision IDs (in ascending order).
   */
  public function userRevisionIds(AccountInterface $account);

}
