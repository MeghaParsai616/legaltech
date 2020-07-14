<?php

namespace Drupal\create_pes_entity;

use Drupal\Core\Entity\Sql\SqlContentEntityStorage;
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
class PesEntityStorage extends SqlContentEntityStorage implements PesEntityStorageInterface {

  /**
   * {@inheritdoc}
   */
  public function revisionIds(PesEntityInterface $entity) {
    return $this->database->query(
      'SELECT vid FROM {pes_revision} WHERE id=:id ORDER BY vid',
      [':id' => $entity->id()]
    )->fetchCol();
  }

  /**
   * {@inheritdoc}
   */
  public function userRevisionIds(AccountInterface $account) {
    return $this->database->query(
      'SELECT vid FROM {pes_field_revision} WHERE uid = :uid ORDER BY vid',
      [':uid' => $account->id()]
    )->fetchCol();
  }

}
