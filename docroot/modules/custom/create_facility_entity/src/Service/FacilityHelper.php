<?php

namespace Drupal\create_facility_entity\Service;

use Drupal\create_facility_entity\Entity\FacilityEntityInterface;

/**
 * Facility Helper.
 */
class FacilityHelper {

  public function load($facility_id) {
    $facility_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
    $facility = $facility_storage->load($facility_id);

    if (!$facility instanceof FacilityEntityInterface) {
      throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException();
    }

    return ($facility);
  }

}
