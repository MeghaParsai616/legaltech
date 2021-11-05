<?php

namespace Drupal\facility_edits\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Facility Edits Controllers
 */
Class FacilityEditsController extends ControllerBase {

  public function facilityEditsReview($id) {

    $database = \Drupal::service('database');
    // $ins_vid = 

    $facility_arr = $database->query("SELECT name, value FROM {webform_submission_data} WHERE webform_id = 'facility_descriptive_edit_form' and sid = 
      :sid", [
        ':sid' => $id,
      ])->fetchAllKeyed();

    $facility_addr = $database->query("SELECT property, value FROM {webform_submission_data} WHERE webform_id = 'facility_descriptive_edit_form' and name = 'address' and sid = 
      :sid", [
        ':sid' => $id,
      ])->fetchAllKeyed();

    $facility_ins_tids = $database->query("SELECT value FROM {webform_submission_data} WHERE webform_id = 'facility_descriptive_edit_form' and name = 'insurance_plans_accepted' and sid = 
      :sid", [
        ':sid' => $id,
      ])->fetchAllKeyed(0,0);

    $terms = \Drupal::service('entity_type.manager')->getStorage('taxonomy_term')->loadTree("private_insurance_accepted");
    $facility_ins = [];
    foreach ($terms as $term) {
     if (in_array($term->tid, $facility_ins_tids)) {
       array_push($facility_ins, $term->name);
     }
    }

    return [
      '#theme' => 'facility_edits_review_template',
      '#facility_arr' => $facility_arr,
      '#facility_addr' => $facility_addr,
      '#facility_ins' => $facility_ins,
    ];
    
  }

}
