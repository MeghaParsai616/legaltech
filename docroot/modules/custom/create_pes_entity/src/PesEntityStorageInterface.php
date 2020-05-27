<?php

namespace Drupal\create_pes_entity;

use Drupal\Core\Entity\ContentEntityStorageInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\create_pes_entity\Entity\PesEntityInterface;

/**
 * Defines the storage handler class for PES entity entities.
 *
 * This extends the base storage class, adding required special handling for
 * PES entity entities.
 *
 * @ingroup create_pes_entity
 */
interface PesEntityStorageInterface extends ContentEntityStorageInterface {

  /**
   * Gets a list of PES entity revision IDs for a specific PES entity.
   *
   * @param \Drupal\create_pes_entity\Entity\PesEntityInterface $entity
   *   The PES entity entity.
   *
   * @return int[]
   *   PES entity revision IDs (in ascending order).
   */
  public function revisionIds(PesEntityInterface $entity);

  /**
   * Gets a list of revision IDs having a given user as PES entity author.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   *   The user entity.
   *
   * @return int[]
   *   PES entity revision IDs (in ascending order).
   */
  public function userRevisionIds(AccountInterface $account);

}
