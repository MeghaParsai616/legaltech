<?php

namespace Drupal\professional_views\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\professional_views\PesAverages;
use Drupal\professional_views\UserInformation;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\create_facility_entity\Service\FacilityHelper;
use Drupal\create_pes_entity\Service\PesFacilityHelper;
use Drupal\create_pes_entity\Service\PesStateHelper;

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
  private $getStatePes;
  private $pesAverages;
  private $userInformation;

  /**
   * ProfessionalViewsController constructor.
   *
   * @param \Drupal\professional_views\PesAverages $pesAverages
   */
  public function __construct(
    FacilityHelper $facilityHelper,
    PesFacilityHelper $pesFacilityHelper,
    PesStateHelper $pesStateHelper,
    pesAverages $pesAverages,
    UserInformation $userInformation
  ) {
    $this->facilityHelper = $facilityHelper;
    $this->pesFacilityHelper = $pesFacilityHelper;
    $this->pesStateHelper = $pesStateHelper;
    $this->pesAverages = $pesAverages;
    $this->userInformation = $userInformation;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('facility.helper'),
      $container->get('pes.facility.helper'),
      $container->get('pes.state.helper'),
      $container->get('professional_views.pes_averages'),
      $container->get('professional_views.get_user_information'),
    );
  }

  /**
   * Professional views routes
   *
   * @return array
   */
  public function professionalFacility($type, $id) {
    // TODO:
    return [
      '#markdown' => '',
    ];
  }

  public function professionalPayer() {
    // TODO: Is this being used?
    $user_information = $this->userInformation->getUserInformation();
    $current_user = \Drupal\user\Entity\User::load(\Drupal::currentUser()->id());
    $roles = (array)$current_user->getRoles();

    $test_var = $user_information['payer_manager']['private_insurance_name'] ?? '';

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
      return AccessResult::allowed();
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
