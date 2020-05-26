<?php

namespace Drupal\create_facility_entity;

use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Access\AccessResult;

/**
 * Access controller for the Facility entity entity.
 *
 * @see \Drupal\create_facility_entity\Entity\FacilityEntity.
 */
class FacilityEntityAccessControlHandler extends EntityAccessControlHandler {

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    /** @var \Drupal\create_facility_entity\Entity\FacilityEntityInterface $entity */

    switch ($operation) {

      case 'view':

        if (!$entity->isPublished()) {
          return AccessResult::allowedIfHasPermission($account, 'view unpublished facility entity entities');
        }


        return AccessResult::allowedIfHasPermission($account, 'view published facility entity entities');

      case 'update':

        return AccessResult::allowedIfHasPermission($account, 'edit facility entity entities');

      case 'delete':

        return AccessResult::allowedIfHasPermission($account, 'delete facility entity entities');
    }

    // Unknown operation, no opinion.
    return AccessResult::neutral();
  }

  /**
   * {@inheritdoc}
   */
  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL) {
    return AccessResult::allowedIfHasPermission($account, 'add facility entity entities');
  }


}
