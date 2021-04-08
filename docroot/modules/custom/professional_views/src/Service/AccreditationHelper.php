<?php

namespace Drupal\professional_views\Service;

class AccreditationHelper {

  public function getVariables($variables) {
    //get some variables around accreditation
    $accop = $variables['facility']->get('accreditation_op')->first();
    $accip = $variables['facility']->get('accreditation_ip')->first();
    $accres = $variables['facility']->get('accreditation_res')->first();
    $accfac = $variables['facility']->get('accreditation_fac')->first();

    //set variables to help decide whether to show accreditation
    if ($accop) {
      if ($variables['facility']->get('accreditation_op')->entity->name->value == 'Not accredited') {
        $variables['acc_op'] = 'unaccredited';
      } else {
        $variables['acc_op'] = 'show';
      }
    } else {
      $variables['acc_op'] = 'none';
    }
    if ($accip) {
      if ($variables['facility']->get('accreditation_ip')->entity->name->value == 'Not accredited') {
        $variables['acc_ip'] = 'unaccredited';
      } else {
        $variables['acc_ip'] = 'show';
      }
    } else {
      $variables['acc_ip'] = 'none';
    }
    if ($accres) {
      if ($variables['facility']->get('accreditation_res')->entity->name->value == 'Not accredited') {
        $variables['acc_res'] = 'unaccredited';
      } else {
        $variables['acc_res'] = 'show';
      }
    } else {
      $variables['acc_res'] = 'none';
    }
    if ($accfac) {
      if ($variables['facility']->get('accreditation_fac')->entity->name->value == 'Not accredited') {
        $variables['acc_fac'] = 'unaccredited';
      } else {
        $variables['acc_fac'] = 'show';
      }
    } else {
      $variables['acc_fac'] = 'none';
    }
    return $variables;
  }

}
