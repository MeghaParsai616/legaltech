<?php

namespace Drupal\professional_views;

/**
 * Retrieve current user and get permissions and roles
 */
class UserInformation {

  public function __construct(
    $account,
    $entity_type_manager,
    $current_route_match
  ) {
    $this->account = $account;
    $this->currentUser = $entity_type_manager->getStorage('user')->load($this->account->id());
    $this->currentRoute = $current_route_match;
  }
  /**
   * Returns current user
   */
  public function getUserInformation() {
    $user_information = [];

    // Set array of roles
    $roles = $this->account->getRoles();
    $user_information["roles"] = $roles;

    // Set user_type value
    $user_information["user_type"] = [];
    if (in_array("facility_manager", $roles) || in_array("facility_designee", $roles)) {
      $user_information["user_type"][] = "facility";
    }
    if (in_array("payer_manager", $roles) || in_array("payer_designee", $roles)) {
      $user_information["user_type"][] = "payer";
    }
    if (in_array("partner_manager", $roles) || in_array("partner_designee", $roles)) {
      $user_information["user_type"][] = "partner";
    }

    // Get facility user info
    $user_information["facility_manager"] = [];
    $user_information["facility_designee"] = [];
    if (in_array('facility', $user_information["user_type"])) {
      $user_information['facility_manager'] = array_column(
        $this->currentUser->get('field_facility_manager')->getValue(), 'target_id'
      );
      $user_information['facility_designee'] = array_column(
        $this->currentUser->get('field_facility_designee')->getValue(), 'target_id'
      );
    }

    // Get payer field info
    $user_information['payer_info'] = [];
    if (in_array('payer', $user_information["user_type"])) {
      $role_field = in_array('payer_manager', $roles) ? 'field_payer_manager' : 'field_payer_designee';
      $org_tid = $this->currentUser->get($role_field)->target_id;
      $org_term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($org_tid);
      $org_name = $org_term->label();
      $payer_state_tid = (array)$org_term->get('field_payer_state')->getValue();

      $private_insurance_states = array();
      foreach ($payer_state_tid as &$value) {
        $term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($value['target_id']);
        $payer_state_name = $term->label();
        $private_insurance_states[$payer_state_name] = $value['target_id'];
      }

      $payer_info = [
        'private_insurance_tid' => $org_tid,
        'private_insurance_name' => $org_name,
        'private_insurance_states' => $private_insurance_states,
        ];
      $user_information["payer_info"] = $payer_info;
    }

    // Get partner field info
    $user_information['partner_info'] = [];
    if (in_array('partner', $user_information["user_type"])) {
      $role_field = in_array('partner_manager', $roles) ? 'field_partner_manager' : 'field_partner_designee';
      $org_tid = $this->currentUser->get($role_field)->target_id;
      $org_term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($org_tid);
      $org_name = $org_term->label();
      $partner_state_tid = $org_term->get('field_partner_state')->target_id;
      $term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($partner_state_tid);
      $partner_state_name = $term->label();
      $partner_state[$partner_state_name] = $partner_state_tid;

      $partner_info = [
        'partner_tid' => $org_tid,
        'partner_name' => $org_name,
        'partner_state' => $partner_state,
        ];
      $user_information["partner_info"] = $partner_info;
    }

    return $user_information;
  }

  /**
   * Returns a role based on the current path and assigned roles and role priority.
   *
   * @return string
   */
  public function getProfessionalViewRole() {
    $roles = $this->account->getRoles();
    $type = $this->currentRoute->getParameters()->get('type');
    if ($type == 'facility') {
      return $this->getFacilityRole($roles);
    }
    if ($type == 'partner') {
      return $this->getPartnerRole($roles);
    }
    if ($type == 'payer') {
      return $this->getPayerRole($roles);
    }
    return '';
  }

  protected function getFacilityRole($roles) {
    if (in_array('facility_manager', $roles)) {
      return 'facility_manager';
    }
    if (in_array('facility_designee', $roles)) {
      return 'facility_designee';
    }
  }

  protected function getPartnerRole($roles) {
    if (in_array('partner_manager', $roles)) {
      return 'partner_manager';
    }
    if (in_array('partner_designee', $roles)) {
      return 'partner_designee';
    }
  }

  protected function getPayerRole($roles) {
    if (in_array('payer_manager', $roles)) {
      return 'payer_manager';
    }
    if (in_array('payer_designee', $roles)) {
      return 'payer_designee';
    }
  }

}
