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
    $this->actions[$priority][] = $action;
    return $this;
  }

  /**
   * Runs the appropriate action.
   */
  public function push(ContentEntityInterface $entity, $options = []) {
    $response = NULL;
    foreach ($this->actions as $priority) {
      foreach ($priority as $sf_actions) {
        if ($sf_actions->supportsAction($entity, 'push')) {
          if ($sf_actions instanceof SalesforceActionsInterface) {
            $response = $sf_actions->push($entity, $options);
          }
        }
      }
    }
    return $response;
  }

  public function pull(ContentEntityInterface $entity, $options = []) {
    $response = NULL;
    foreach ($this->actions as $priority) {
      foreach ($priority as $sf_actions) {
        if ($sf_actions->supportsAction($entity, 'pull')) {
          if ($sf_actions instanceof SalesforceActionsInterface) {
            $response = $sf_actions->pull($entity, $options);
          }
        }
      }
    }
    return $response;
  }

  public function sync($options = []) {
    $response = NULL;
    foreach ($this->actions as $priority) {
      foreach ($priority as $sf_actions) {
        if ($sf_actions->supportsAction(NULL, 'sync')) {
          if ($sf_actions instanceof SalesforceActionsInterface) {
            $response = $sf_actions->sync($options);
          }
        }
      }
    }
    return $response;
  }

}
