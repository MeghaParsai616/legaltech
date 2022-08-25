<?php

namespace Drupal\atlas_appriss\Service;

/**
 * Zip code helper.
 */
class zipcodeHelper {

  protected $stateNames = [];
  protected $zipcodes = [];

  /**
   *
   */
  public function __construct() {
    $this->zipcodes = $this->loadZipcodes();
    $this->stateNames = $this->loadStates();
  }

  /**
   * Gets the State name of the given zip code.
   */
  public function getState($zipcode) {
    if (empty($zipcode)) {
      return '';
    }

    $zip = $this->trimZeros($zipcode);
    $state_code = $this->zipcodes[$zip] ?? '';
    $state = $this->stateNames[$state_code] ?? '';
    return $state;
  }

  /**
   *
   */
  public function loadZipcodes() {
    $path = drupal_get_path('module', 'shpf_common') . '/assets/zipcodes.json';
    $string = file_get_contents($path);
    if ($string === FALSE) {
      // Deal with error...
    }

    $data = json_decode($string, TRUE);
    if ($data === NULL) {
      // Deal with error...
    }
    return $data;
  }

  /**
   *
   */
  public function loadStates() {
    $path = drupal_get_path('module', 'shpf_common') . '/assets/states.json';
    $string = file_get_contents($path);
    if ($string === FALSE) {
      // Deal with error...
    }

    $data = json_decode($string, TRUE);
    if ($data === NULL) {
      // Deal with error...
    }
    return $data;
  }

  /**
   *
   */
  private function trimZeros($zipcode) {
    return (int) $zipcode;
  }

}
