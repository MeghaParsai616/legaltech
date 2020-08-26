<?php

namespace Drupal\professional_views;

/**
 * Retrieve facility entity
 */
class Facility {
  /**
   * Returns faciity entity
   */
  public function getFacilityEntity($facility_id) {
    $facility_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
    $facility_entities = $facility_storage->loadByProperties(['id' => $facility_id]);

    if ($entity = reset($facility_entities)) {
      $facility_entity = $entity;
    } else {
      throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException();
    }

    return ($facility_entity);
  }
}
