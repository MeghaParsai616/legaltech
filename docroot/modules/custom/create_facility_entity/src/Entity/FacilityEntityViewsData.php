<?php

namespace Drupal\create_facility_entity\Entity;

use Drupal\views\EntityViewsData;

/**
 * Provides Views data for Facility entity entities.
 */
class FacilityEntityViewsData extends EntityViewsData {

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
