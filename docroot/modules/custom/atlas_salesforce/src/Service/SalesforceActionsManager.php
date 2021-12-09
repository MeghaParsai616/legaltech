<?php

namespace Drupal\atlas_salesforce\Service;

use Drupal\Core\Entity\ContentEntityInterface;

/**
 * Salesforce Actions Service collector.
 *
 * @package Drupal\atlas_salesforce
 */
class SalesforceActionsManager {

  /**
   * Collection of available actions.
   *
   * @see src/Service/FacilityToSalesforceActions.php
   *
   * @var array
   */
  protected $actions = [];

  /**
   * Appends action classes to the manager.
   */
  public function addAction(SalesforceActionsInterface $action, $priority = 0) {
    $this->actions[] = $action;
    return $this;
  }

  /**
   * Runs the appropriate action.
   */
  public function push(ContentEntityInterface $entity, $options = []) {
    $response = NULL;
    foreach ($this->actions as $action) {
      if ($action->supportsAction($entity, 'push')) {
        if ($action instanceof SalesforceActionsInterface) {
          $response = $action->push($entity, $options);
        }
      }
    }
    return $response;
  }

  public function pull(ContentEntityInterface $entity, $options = []) {
    $response = NULL;
    foreach ($this->actions as $action) {
      if ($action->supportsAction($entity, 'pull')) {
        if ($action instanceof SalesforceActionsInterface) {
          $response = $action->pull($entity, $options);
        }
      }
    }
    return $response;
  }

  public function syncPull($options = []) {
    $response = NULL;
    foreach ($this->actions as $action) {
      if ($action->supportsAction(NULL, 'syncPull')) {
        if ($action instanceof SalesforceActionsInterface) {
          $response = $action->syncPull($options);
        }
      }
    }
    return $response;
  }

  public function syncPush($options = []) {
    $response = NULL;
    foreach ($this->actions as $action) {
      if ($action->supportsAction(NULL, 'syncPush')) {
        if ($action instanceof SalesforceActionsInterface) {
          $response = $action->syncPush($options);
        }
      }
    }
    return $response;
  }

  public function syncParentAccounts($options = []) {
    $response = NULL;
    foreach ($this->actions as $action) {
      if ($action->supportsAction(NULL, 'syncParentAccounts')) {
        if ($action instanceof SalesforceActionsInterface) {
          $response = $action->syncParentAccounts($options);
        }
      }
    }
    return $response;
  }
}
