<?php

namespace Drupal\professional_views\Service;

class IconsHelper {

  public function getVariables($variables) {
    $check = 'fas fa-check-circle';
    $eks = 'fas fa-times-circle';
    $dash = 'fas fa-minus-circle';
    $nota = 'fas fa-question-circle';
    //make a list of top-level items needing big icons
    $bigIcons = [];
    $bigIcons['offers_same_day_appointments'] = '';
    $bigIcons['helps_if_no_beds'] = '';
    $bigIcons['examines_six_factors_intake'] = '';
    $bigIcons['meds_for_oud'] = '';
    $bigIcons['naloxone_available_onsite'] = '';
    $bigIcons['naloxone_training_offered'] = '';
    $bigIcons['meds_for_aud'] = '';
    $bigIcons['meds_offered_for_mh_fac'] = '';
    $bigIcons['meds_offered_for_mh_ip'] = '';
    $bigIcons['meds_offered_for_mh_op'] = '';
    $bigIcons['meds_offered_for_mh_res'] = '';
    $bigIcons['offers_behavioral_therapy'] = '';
    $bigIcons['individual_counseling_fac'] = '';
    $bigIcons['individual_counseling_ip'] = '';
    $bigIcons['individual_counseling_op'] = '';
    $bigIcons['individual_counseling_res'] = '';
    $bigIcons['tracks_six_factors_fac'] = '';
    $bigIcons['tracks_six_factors_ip'] = '';
    $bigIcons['tracks_six_factors_op'] = '';
    $bigIcons['tracks_six_factors_res'] = '';
    $bigIcons['lab_tests_track_progress_fac'] = '';
    $bigIcons['lab_tests_track_progress_ip'] = '';
    $bigIcons['lab_tests_track_progress_op'] = '';
    $bigIcons['lab_tests_track_progress_res'] = '';
    $bigIcons['offers_mh_care_fac'] = '';
    $bigIcons['offers_mh_care_ip'] = '';
    $bigIcons['offers_mh_care_op'] = '';
    $bigIcons['offers_mh_care_res'] = '';
    $bigIcons['offers_ph_care_fac'] = '';
    $bigIcons['offers_ph_care_ip'] = '';
    $bigIcons['offers_ph_care_op'] = '';
    $bigIcons['offers_ph_care_res'] = '';
    $bigIcons['recovery_support_services'] = '';
    $bigIcons['uses_ehr'] = '';

    //go through the list and assign the appropriate icon classes
    foreach ($bigIcons as $key => $value) {
      if ($key == 'naloxone_training_offered') {
        //special handling for this one field
        if (isset($variables['facility']) && !empty($variables['facility']->get('naloxone_training_offered')->referencedEntities())) {
          //it exists
          $bigIcons[$key] = $check;
        }
        else if (isset($variables['content'][$key][0])) {
          $bigIcons[$key] = $check;
        }
        else {
          $bigIcons[$key] = $eks;
        } //end check if value in field
      } else {
        $currField = NULL;
        if (isset($variables['content'][$key][0]['#markup'])) {
          $currField = $variables['content'][$key][0]['#markup'];
        }
        else {
          $field = isset($variables['facility'])
            ? $variables['facility']->$key
            : NULL;
          $allowedValues = $field ? $field->getSetting('allowed_values') : NULL;
          $currField = $allowedValues && $field->value && array_key_exists($field->value, $allowedValues) ? $allowedValues[$field->value] : NULL;
        }

        if ($currField) {
          if ($currField == 'Yes' || $currField == 'Onsite') {
            $bigIcons[$key] = $check;
          } else if ($currField == 'No' || $currField == 'Not Offered') {
            $bigIcons[$key] = $eks;
          } else if ($currField == 'Different Location' || $currField == 'Will Connect Patient with Care') {
            $bigIcons[$key] = $dash;
          } else {
            $bigIcons[$key] = $nota;
          }
        } else {
          $bigIcons[$key] = $nota;
        }
      }
    }
    $variables['bigIcons'] = $bigIcons;
    return $variables;
  }

}
