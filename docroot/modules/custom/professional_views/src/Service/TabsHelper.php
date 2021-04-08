<?php

namespace Drupal\professional_views\Service;

class TabsHelper {

  public function getVariables($variables, $user_type) {
    //get some variables around accreditation
    $accop = $variables['facility']->get('accreditation_op')->first();
    $accip = $variables['facility']->get('accreditation_ip')->first();
    $accres = $variables['facility']->get('accreditation_res')->first();

    if ($accop || $accip || $accres) {
      $accloc = '1';
    } else {
      $accloc = '0';
    }

    /* Determine if tabs are needed */
    //get boolean values
    $btq = $variables['facility']->get('behavioral_therapy_at_loc')->value;
    $tq = $variables['facility']->get('tracking_questions_at_loc')->value;
    $mhq = $variables['facility']->get('mental_health_questions_at_loc')->value;
    $phq = $variables['facility']->get('ph_questions_at_loc')->value;

    //set up the tabs array
    $tabs = array();

    //check booleans + accreditation to see if tabs are needed
    if ($btq == '1' || $tq == '1' || $mhq == '1' || $phq == '1' || $accloc == '1') {
      //tabs are needed; get treatment types
      $temptt = array();
      $locs = $variables['facility']->get('treatment_type');
      foreach ($locs as $type) {
        array_push($temptt, $type->entity->name->value);
      } //end foreach location type
      $variables['temptt'] = $temptt;

      //make the tabs array
      $outpatientExists = 0;
      foreach ($temptt as $setting) {
        if (stripos($setting, 'residential') !== false) {
          //it has residential: #1
          $tabs['res'] = '1';
        } elseif (stripos($setting, 'inpatient') !== false) {
          //it has inpatient: #2
          $tabs['ip'] = '2';
        } elseif (stripos($setting, 'outpatient') !== false) {
          //it has outpatient. Check to see if we've already added it.
          if ($outpatientExists === 0) {
            //marker is still 0; add it: #0
            $tabs['op'] = '0';
            //now mark it
            $outpatientExists = 1;
          }
        } //end check for substrings
      } //end iterate temptt array

      //put 'em in display order
      asort($tabs);

      //replace with tab display titles
      $tabs = str_replace('0', 'Outpatient Program', $tabs);
      $tabs = str_replace('1', 'Residential Program', $tabs);
      $tabs = str_replace('2', 'Inpatient Program', $tabs);
      $variables['tabs'] = $tabs;

      /* Handle Tab-Only Positive/Negative Vocabularies */
      $variables['formattedASAMTrack_ip'] = formatTaxonomy('track_asam_measures_ip', $variables, $user_type);
      $variables['formattedASAMTrack_op'] = formatTaxonomy('track_asam_measures_op', $variables, $user_type);
      $variables['formattedASAMTrack_res'] = formatTaxonomy('track_asam_measures_res', $variables, $user_type);

      /* Handle Tab-Only Vocabularies that should be alphabetical */
      $variables['azBehavioralTherapies_ip'] = atozVocab('behavioral_therapies_ip', $variables);
      $variables['azBehavioralTherapies_op'] = atozVocab('behavioral_therapies_op', $variables);
      $variables['azBehavioralTherapies_res'] = atozVocab('behavioral_therapies_res', $variables);
    }//end tabs needed
    return $variables;
  }

}
