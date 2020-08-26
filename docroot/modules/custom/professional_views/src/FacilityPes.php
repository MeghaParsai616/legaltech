<?php

namespace Drupal\professional_views;

/**
 * Retrieve pes entries for a facility
 */
class FacilityPes {
  /**
   * Returns faciity pes entities
   */
  public function getFacilityPes($caseid) {
    $pes_storage = \Drupal::entityTypeManager()->getStorage('pes');
    $facility_pes_ids = $pes_storage->getQuery()
      ->condition('status', '1')
      ->condition('facility_id', $caseid)
      ->condition('facility_rating', 0, '>=')
      ->sort('date_submitted', 'DESC')
      ->execute();
    $facility_pes = $pes_storage->loadMultiple($facility_pes_ids);
    
    return ($facility_pes);
  }
}
