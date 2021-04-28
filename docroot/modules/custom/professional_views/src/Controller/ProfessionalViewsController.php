<?php

namespace Drupal\professional_views\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Session\AccountInterface;
use Drupal\professional_views\UserInformation;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Controller\ControllerBase;
use Drupal\create_facility_entity\Service\FacilityHelper;
use Drupal\create_pes_entity\Service\PesFacilityHelper;
use Drupal\create_pes_entity\Service\PesStateHelper;

/**
 * Professional Views Controller.
 */
Class ProfessionalViewsController extends ControllerBase {
  /**
   * @var \Drupal\professional_views\UserInformation
   */
  protected $userInformation;

  /**
   * ProfessionalViewsController constructor.
   *
   * @param \Drupal\professional_views\PesAverages $pesAverages
   */
  public function __construct(UserInformation $userInformation, $block_manager) {
    $this->userInformation = $userInformation;
    $this->blockManager = $block_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('professional_views.get_user_information'),
      $container->get('plugin.manager.block'),
    );
  }

  /**
   * Professional views routes
   *
   * @return array
   */
  public function professionalFacility($type, $id) {
    $build['powerbi_block'] = $this->blockManager->createInstance('power_bi_block')->build();
    $build['data_files_block'] = $this->blockManager->createInstance('data_files_for_download_block')->build();
    return $build;
  }

  public function professionalPayer() {
    // TODO: Is this code being used?
    $user_information = $this->userInformation->getUserInformation();
    $roles = $this->currentUser->getRoles();
    $test_var = $user_information['payer_manager']['private_insurance_name'] ?? '';

    return [
      '#theme' => 'professional_payer_template',
      '#current_user' => $this->currentUser,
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
      return (in_array($id, $user['facility_manager']) || in_array($id, $user['facility_designee']))
        ? AccessResult::allowed()
        : AccessResult::forbidden();
    }
    if ($type === 'payer') {
      return isset($user['payer_info']['private_insurance_tid']) && $id == $user['payer_info']['private_insurance_tid']
        ? AccessResult::allowed()
        : AccessResult::forbidden();
    }
    if ($type === 'partner') {
      return $id == $user['partner_info']['partner_tid']
        ? AccessResult::allowed()
        : AccessResult::forbidden();
    }
    return AccessResult::forbidden();
  }

}
