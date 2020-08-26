<?php

namespace Drupal\professional_views\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\professional_views\PesAverages;
use Drupal\professional_views\Facility;
use Drupal\professional_views\FacilityPes;
use Drupal\professional_views\StatePes;
use Drupal\professional_views\UserInformation;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Controller\ControllerBase;

/**
 * Test Controllers
 */
Class ProfessionalViewsController extends ControllerBase {
  /**
   * @var \Drupal\professional_views\Facility
   * @var \Drupal\professional_views\FacilityPes
   * @var \Drupal\professional_views\StatePes
   * @var \Drupal\professional_views\PesAverages 
   * @var \Drupal\professional_views\UserInformation 
   */
  private $getFacility;
  private $getFacilityPes;
  private $getStatePes;
  private $pesAverages;
  private $userInformation;

  /**
   * ProfessionalViewsController constructor.
   *
   * @param \Drupal\professional_views\PesAverages $pesAverages
   */
  public function __construct(Facility $getFacility, FacilityPes $getFacilityPes, StatePes $getStatePes, PesAverages $pesAverages, UserInformation $userInformation) {
    $this->getFacility = $getFacility;
    $this->getFacilityPes = $getFacilityPes;
    $this->getStatePes = $getStatePes;
    $this->pesAverages = $pesAverages;
    $this->userInformation = $userInformation;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    $getFacility = $container->get('professional_views.get_facility');
    $getFacilityPes = $container->get('professional_views.get_facility_pes');
    $getStatePes = $container->get('professional_views.get_state_pes');
    $pesAverages = $container->get('professional_views.pes_averages');
    $userInformation = $container->get('professional_views.get_user_information');

    return new static($getFacility, $getFacilityPes, $getStatePes, $pesAverages, $userInformation);
  }

  /**
   * Professional views routes
   *
   * @return array
   */
  public function professionalFacility($type, $id) {
    // set fields for facility pes averages
    $pes_fields = [
      'staff_showed_respect' => 4,
      'treatment_right_away' => 4,
      'ability_to_deal' => 5,
      'extent_helped' => 4,
      'info_on_services' => 2,
      'talked_including_family' => 2 
    ];
    if (!in_array($type, ['facility', 'payer', 'partner'])) {
      throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException();
    } else {
      $user = $this->userInformation->getUserInformation();
      if ($type === 'facility') {
        if (!is_numeric($id)) {
          throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException();
        } else {
          $facility_entity = $this->getFacility->getFacilityEntity($id);

          $caseid = $facility_entity->get("case_id")->getString();
          $tobacco_policy = $facility_entity->tobacco_policy->view();
          $map_display_options = EntityViewDisplay::collectRenderDisplay($facility_entity, 'default')->getComponent('field_facility_geofield');
          $map = $facility_entity->field_facility_geofield->view($map_display_options);
          $facility_state_tid = $facility_entity->get("facility_state")->getString();
          $term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($facility_state_tid);
          $facility_state_name = $term->label();

          $pes_storage = \Drupal::entityTypeManager()->getStorage('pes');
          $facility_pes = $this->getFacilityPes->getFacilityPes($caseid);
          $state_pes = $this->getStatePes->getStatePes($facility_state_tid);
          $state_pes_info['state_pes_count'][$facility_state_name] = count($state_pes);

          $pes_facility_averages = $this->pesAverages->calculatePesAverages($pes_fields, $facility_pes);
          $pes_facility_rating = $this->pesAverages->calculatePesRating($facility_pes);
          $pes_state_averages[$facility_state_name] = $this->pesAverages->calculatePesAverages($pes_fields, $state_pes);
          $pes_state_rating[$facility_state_name] = $this->pesAverages->calculatePesRating($state_pes);
        }
      } else {
        foreach($user['payer_info']['private_insurance_states'] as $state => $tid) {
          $state_pes = $this->getStatePes->getStatePes($tid);
          $state_pes_info['state_pes_count'][$state] = count($state_pes);
          $pes_state_averages[$state] = $this->pesAverages->calculatePesAverages($pes_fields, $state_pes);
          $pes_state_rating[$state] = $this->pesAverages->calculatePesRating($state_pes);
        }
      }
    }

    return [
      '#theme' => 'professional_facility_template',
      '#user' => $user,
      '#facility' => $facility_entity,
      '#tobacco_policy' => $tobacco_policy,
      '#map' => $map,
      '#pes' => $facility_pes,
      '#pes_facility_averages' => $pes_facility_averages,
      '#pes_facility_rating' => $pes_facility_rating,
      '#pes_state_averages' => $pes_state_averages,
      '#pes_state_rating' => $pes_state_rating
    ];
  }

  public function professionalPayer() {
    $user_information = $this->userInformation->getUserInformation();
    $current_user = \Drupal\user\Entity\User::load(\Drupal::currentUser()->id());
    $roles = (array)$current_user->getRoles();

    $test_var = $user_information['payer_manager']['private_insurance_name'];

    return [
      '#theme' => 'professional_payer_template',
      '#current_user' => $current_user,
      '#roles' => $roles,
      '#user_information' => $user_information,
      '#test_var' => $test_var,
    ];
  }

   /**
   * Checks access for a specific request.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   *   Run access checks for this account.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function accessView($type, $id, AccountInterface $account) {
    $user = $this->userInformation->getUserInformation();

    if (in_array('administrator', $user['roles'])) {
      return AccessResult::allowed();
    }

    if ($type === 'facility') {
      return (in_array($id, $user['facility_manager']) || in_array($id, $user['facility_designee'])) ? AccessResult::allowed() : AccessResult::forbidden();
    } elseif ($type === 'payer') {
      return $id == $user['payer_info']['private_insurance_tid'] ? AccessResult::allowed() : AccessResult::forbidden();
    } elseif ($type === 'partner') {
      return $id == $user['partner_info']['partner_tid'] ? AccessResult::allowed() : AccessResult::forbidden();
    } else {
      return AccessResult::forbidden();
    }

  }
  
}
