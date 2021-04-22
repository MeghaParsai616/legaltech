<?php

namespace Drupal\professional_views\Service;

class IconsHelper {

  public function getIconClasses($variables) {
    // Classes.
    $check = 'fas fa-check-circle';
    $eks = 'fas fa-times-circle';
    $dash = 'fas fa-minus-circle';
    $nota = 'fas fa-question-circle';

    // Make a list of top-level items needing big icons
    $facilityFields = [
      'offers_same_day_appointments',
      'helps_if_no_beds',
      'examines_six_factors_intake',
      'meds_for_oud',
      'naloxone_available_onsite',
      'naloxone_training_offered',
      'meds_for_aud',
      'meds_offered_for_mh_fac',
      'meds_offered_for_mh_ip',
      'meds_offered_for_mh_op',
      'meds_offered_for_mh_res',
      'offers_behavioral_therapy',
      'individual_counseling_fac',
      'individual_counseling_ip',
      'individual_counseling_op',
      'individual_counseling_res',
      'tracks_six_factors_fac',
      'tracks_six_factors_ip',
      'tracks_six_factors_op',
      'tracks_six_factors_res',
      'lab_tests_track_progress_fac',
      'lab_tests_track_progress_ip',
      'lab_tests_track_progress_op',
      'lab_tests_track_progress_res',
      'offers_mh_care_fac',
      'offers_mh_care_ip',
      'offers_mh_care_op',
      'offers_mh_care_res',
      'offers_ph_care_fac',
      'offers_ph_care_ip',
      'offers_ph_care_op',
      'offers_ph_care_res',
      'recovery_support_services',
      'uses_ehr',
    ];

    // Go through the list and assign the appropriate icon classes
    $icons = [];
    foreach ($facilityFields as $fieldName) {
      if ($fieldName == 'naloxone_training_offered') {
        //special handling for this one field
        if (isset($variables['facility']) && !empty($variables['facility']->get('naloxone_training_offered')->referencedEntities())) {
          //it exists
          $icons[$fieldName] = $check;
        }
        else if (isset($variables['content'][$fieldName][0])) {
          $icons[$fieldName] = $check;
        }
        else {
          $icons[$fieldName] = $eks;
        }
        continue;
      }

      $currField = NULL;
      if (isset($variables['content'][$fieldName][0]['#markup'])) {
        $currField = $variables['content'][$fieldName][0]['#markup'];
      } else {
        $field = isset($variables['facility'])
          ? $variables['facility']->$fieldName
          : NULL;
        $allowedValues = $field ? $field->getSetting('allowed_values') : NULL;
        $currField = $allowedValues && array_key_exists($field->value, $allowedValues) ? $allowedValues[$field->value] : NULL;
      }

      // Default to Not available.
      $icons[$fieldName] = $nota;
      if ($currField == 'Yes' || $currField == 'Onsite') {
        $icons[$fieldName] = $check;
      }
      if ($currField == 'No' || $currField == 'Not Offered') {
        $icons[$fieldName] = $eks;
      }
      if ($currField == 'Different Location' || $currField == 'Will Connect Patient with Care') {
        $icons[$fieldName] = $dash;
      }
    }

    return $icons;
  }
}
