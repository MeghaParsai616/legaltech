<?php

namespace Drupal\atlas_endpoints\Service;

use Drupal\Component\Utility\Html;
use Drupal\create_facility_entity\Service\FacilityHelper;

/**
 * Alchemer to PES massager.
 */
class AlchemerToPesMassager implements PesMassagerInterface {

  protected $data = [];

  protected $facility;

  public function __construct(FacilityHelper $facility_helper) {
    $this->facilityHelper = $facility_helper;
  }

  /**
   * {@inheritdoc}
   */
  public function massage(array $data) : array {
    // Remove unwanted characters.
    $this->data = $this->sanitize($data);
    $sfid = $this->getSalesforceId();
    // Massage.
    $massaged['salesforce_id'] = $sfid;
    $this->facility = $this->getFacility($sfid);

    $massaged['facility_rating'] = $this->getFacilityRating();
    $massaged['text_review'] = $this->getTextReview();
    $massaged['respondent_type'] = $this->getRespondentType();
    $massaged['extent_helped'] = $this->getExtentHelped();
    $massaged['ability_to_deal'] = $this->getAbilityToDeal();
    $massaged['talked_including_family'] = $this->getTalkedIncludingFamily();
    $massaged['treatment_right_away'] = $this->getTreatmentRightAway();
    $massaged['staff_showed_respect'] = $this->getStaffShowedRespect();
    $massaged['info_on_services'] = $this->getInfoOnServices();
    $massaged['length_of_treatment'] = $this->getLengthOfTreatment();
    $massaged['nlp_or_human_review'] = '_none';
    $massaged['pes_state'] = $this->getFacilityState($sfid);
    // TODO: Terms of service #16.
    return $massaged;
  }

  protected function getFacility($sfid) {
    return $this->facilityHelper->loadBySfid($sfid);
  }

  protected function getSalesforceId() {
    $value = $this->data['#19'];
    $value = Html::escape($value);
    return $value ?? '';
  }

  protected function getFacilityRating() : int {
    $value = $this->data['#6'];
    $value = Html::escape($value);
    $value = preg_replace('/\h/u', ' ', $value);
    $map = [
      ['text' => '0 Worst treatment possible', 'key' => 0],
      ['text' => '1', 'key' => 1],
      ['text' => '2', 'key' => 2],
      ['text' => '3', 'key' => 3],
      ['text' => '4', 'key' => 4],
      ['text' => '5', 'key' => 5],
      ['text' => '6', 'key' => 6],
      ['text' => '7', 'key' => 7],
      ['text' => '8', 'key' => 8],
      ['text' => '9', 'key' => 9],
      ['text' => '10 Best treatment possible', 'key' => 10],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => 77],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? 77;
  }

  protected function getFacilityState() {
    $state = NULL;
    if (empty($this->facility)) {
      return;
    }
    if (!empty($this->facility) && !$this->facility->facility_state->isEmpty()) {
      $state = $this->facility->facility_state->entity;
    }
    return $state;
  }

  protected function getRespondentType() {
    $value = strtolower($this->data['#3']);
    $map = [
      ['text' => 'The patient who received services at this facility', 'key' => 1],
      ['text' => 'A family member or friend of the patient', 'key' => 2],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? -1;
  }

  protected function getExtentHelped() {
    $value = strtolower($this->data['#5']);
    $map = [
      ['text' => 'Not at all', 'key' => 1],
      ['text' => 'A little', 'key' => 2],
      ['text' => 'Somewhat', 'key' => 3],
      ['text' => 'A lot', 'key' => 4],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => -7],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? -7;
  }

  protected function getTextReview() {
    $value = $this->data['#7'] ?? '';
    return Html::escape(trim($value));
  }

  protected function getAbilityToDeal() {
    $value = $this->data['#8'];
    $map = [
      ['text' => 'Much worse', 'key' => 1],
      ['text' => 'A little worse', 'key' => 2],
      ['text' => 'About the same', 'key' => 3],
      ['text' => 'A little better', 'key' => 4],
      ['text' => 'Much better', 'key' => 5],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => 77],
      ['text' => 'Did not respond', 'key' => -7],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? -7;
  }

  protected function getTalkedIncludingFamily() {
    $value = $this->data['#9'];
    $map = [
      ['text' => 'Yes', 'key' => 1],
      ['text' => 'No', 'key' => 2],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => 77],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? 77;
  }

  protected function getTreatmentRightAway() {
    $value = $this->data['#10'];
    $map = [
      ['text' => 'Never', 'key' => 1],
      ['text' => 'Sometimes', 'key' => 2],
      ['text' => 'Usually', 'key' => 3],
      ['text' => 'Always', 'key' => 4],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => 77],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? 77;
  }

  protected function getStaffShowedRespect() {
    $value = $this->data['#11'];
    $map = [
      ['text' => 'Never', 'key' => 1],
      ['text' => 'Sometimes', 'key' => 2],
      ['text' => 'Usually', 'key' => 3],
      ['text' => 'Always', 'key' => 4],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => 77],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? 77;
  }

  protected function getInfoOnServices() {
    $value = $this->data['#12'];
    $map = [
      ['text' => 'Yes', 'key' => 1],
      ['text' => 'No', 'key' => 2],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => 77],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? 77;
  }

  protected function getLengthOfTreatment() {
    $value = $this->data['#13'];
    $value = Html::escape($value);
    $map = [
      ['text' => 'Less than 1 week', 'key' => 1],
      ['text' => '1-2 weeks', 'key' => 2],
      ['text' => '3-4 weeks', 'key' => 3],
      ['text' => '1-2 months', 'key' => 4],
      ['text' => 'More than 2 months', 'key' => 5],
      ['text' => "Don&#039t Know/Don&#039t Want to Answer", 'key' => 77],
    ];
    $key = $this->getMappedKey($map, $value);
    return $key ?? 77;
  }

  protected function getMappedKey(array $map, $value) {
    foreach ($map as $item) {
      $cmp = strcmp(strtolower($value), strtolower($item['text']));
      if ($cmp == 0) {
        return $item['key'];
      }
    }
    return NULL;
  }

  protected function sanitize(array $data) {
    $clean_data = [];
    foreach ($data as $key => $value) {
      if (!is_array($data[$key])) {
        $clean_data[$key] = utf8_encode($data[$key]);
        $clean_data[$key] = Html::escape($data[$key]);
      }
      else {
        $clean_data[$key] = $this->sanitize($data[$key]);
      }
    }
    return $clean_data;
  }

}
