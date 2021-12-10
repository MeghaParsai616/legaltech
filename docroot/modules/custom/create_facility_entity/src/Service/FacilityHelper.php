<?php

namespace Drupal\create_facility_entity\Service;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Drupal\create_facility_entity\Entity\FacilityEntityInterface;

/**
 * Facility Helper.
 */
class FacilityHelper {

  /**
   *
   */
  public function load($facility_id) {
    $facility_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
    $facility = $facility_storage->load($facility_id);

    if (!$facility instanceof FacilityEntityInterface) {
      throw new NotFoundHttpException();
    }

    return ($facility);
  }

  /**
   * Loads a facility by its Salesforce id.
   */
  public function loadBySfid($sfid) {
    $facility_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
    $facilities = $facility_storage->loadByProperties(['salesforce_id' => $sfid]);
    $facility = reset($facilities);

    if (!$facility instanceof FacilityEntityInterface) {
      throw new NotFoundHttpException();
    }

    return $facility;
  }

}
