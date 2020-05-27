<?php

namespace Drupal\create_pes_entity;

use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Access\AccessResult;

/**
 * Access controller for the PES entity entity.
 *
 * @see \Drupal\create_pes_entity\Entity\PesEntity.
 */
class PesEntityAccessControlHandler extends EntityAccessControlHandler {

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    /** @var \Drupal\create_pes_entity\Entity\PesEntityInterface $entity */

    switch ($operation) {

      case 'view':

        if (!$entity->isPublished()) {
          return AccessResult::allowedIfHasPermission($account, 'view unpublished pes entity entities');
        }


        return AccessResult::allowedIfHasPermission($account, 'view published pes entity entities');

      case 'update':

        return AccessResult::allowedIfHasPermission($account, 'edit pes entity entities');

      case 'delete':

        return AccessResult::allowedIfHasPermission($account, 'delete pes entity entities');
    }

    // Unknown operation, no opinion.
    return AccessResult::neutral();
  }

  /**
   * {@inheritdoc}
   */
  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL) {
    return AccessResult::allowedIfHasPermission($account, 'add pes entity entities');
  }


}
