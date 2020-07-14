<?php

namespace Drupal\create_pes_entity\Entity;

use Drupal\views\EntityViewsData;

/**
 * Provides Views data for PES entity entities.
 */
class PesEntityViewsData extends EntityViewsData {

  /**
   * {@inheritdoc}
   */
  public function getViewsData() {
    $data = parent::getViewsData();

    // Additional information for Views integration, such as table joins, can be
    // put here.
    return $data;
  }

}
