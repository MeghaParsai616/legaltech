<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a PowerBI block.
 *
 * @Block(
 *  id = "data_files_for_download_block",
 *  admin_label = @Translation("Data Files for Download Block"),
 * )
 */
class DataFilesForDownloadBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * @var AccountInterface $account
   */
  protected $account;

  /**
   * @var String $account
   */
  protected $userType;

  /**
   * @param array $configuration
   * @param string $plugin_id
   * @param mixed $plugin_definition
   * @param \Drupal\Core\Session\AccountInterface $account
   */
  public function __construct(
    array $configuration, $plugin_id, $plugin_definition,
    AccountInterface $account,
    $user_information,
    $states_helper
    ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->account = $account;
    $this->userInfo = $user_information->getUserInformation();
    $this->statesHelper = $states_helper;
  }

  /**
   * @param \Symfony\Component\DependencyInjection\ContainerInterface $container
   * @param array $configuration
   * @param string $plugin_id
   * @param mixed $plugin_definition
   *
   * @return static
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('current_user'),
      $container->get('professional_views.get_user_information'),
      $container->get('states.helper'),
    );
  }
  /**
   * {@inheritdoc}
   */
  public function build() {
    $this->userType = \Drupal::routeMatch()->getParameters()->get('type');

    $files = [];
    $states = [];
    if ($this->userType == 'payer') {
      $files = $this->getMultiFiles();
      $states = $this->getPayerStates();
    }
    else {
      $files = $this->getSingleFiles();
    }

    $data['data_files'] = $files;
    $data['states'] = $states;

    return [
      '#theme' => 'data_files_download',
      '#data' => $data,
      '#cache' => [
        'context' => 'url'
      ],
    ];
  }

  protected function getSingleFiles() {
    $state = strtolower($this->getStateCode());
    return [
      [
        'data_file' => '/system/files/'.  $state . '/' . $state . '_pes_csv.csv',
        'id' => '',
        'title' => 'Patient Experience Data',
      ],
      [
        'data_file' => '/system/files/'.  $state . '/' . $state . '_tfs_csv.csv',
        'id' => '',
        'title' => 'Treatment Facility Survey Data',
      ],
      [
        'data_file' => '/system/files/docs/claims.csv',
        'id' => '',
        'title' => 'Claims Data',
      ]
    ];
  }

  protected function getMultiFiles() {
    return [
      [
        'data_file' => '',
        'id' => 'pesDL',
        'title' => 'Patient Experience Data',
      ],
      [
        'data_file' => '',
        'id' => 'tfsDL',
        'title' => 'Treatment Facility Survey Data',
      ],
      [
        'data_file' => '/system/files/docs/claims.csv',
        'id' => '',
        'title' => 'Claims Data',
      ]
    ];
  }

  protected function getStateCode() {
    if ($this->userType === 'facility') {
      return $this->getFacilityState();
    }

    if ($this->userType === 'payer') {
      return array_key_first($this->getPayerStates());
    }

    if ($this->userType === 'partner') {
      return array_key_first($this->getPartnerStates());
    }
  }

  protected function getFacilityState() {
    $facility = NULL;
    $stateCode = NULL;
    $facilityHelper = \Drupal::service('facility.helper');
    $currentRoute = \Drupal::routeMatch();
    if ($currentRoute->getRouteName() == 'custom.routes.professional-facility') {
      // Professional view.
      $view_type = $currentRoute->getParameter('type');
      if ($view_type == 'facility') {
        $facility_id = $currentRoute->getParameter('id');
        $facility = $facilityHelper->load($facility_id);
      }
    }
    if ($currentRoute->getRouteName() == 'entity.facility_entity.canonical') {
      // Facility Entity view.
      $facility = $currentRoute->getParameters()->get('facility_entity');
    }

    if ($facility) {
      $stateCode = $facility->facility_state->entity->name->value;
    }
    return $stateCode;
  }

  protected function getFirstPayerState() {
    return array_key_first($this->userInfo['payer_info']['private_insurance_states']);
  }

  protected function getFirstPartnerState() {
    return array_key_first($this->userInfo['partner_info']['partner_state']);
  }

  protected function getPayerStates() {
    $states = $this->userInfo['payer_info']['private_insurance_states'] ?? [];
    $state_codes = array_keys($states);
    return $this->statesHelper->getStateNames($state_codes);
  }

  protected function getPartnerStates() {
    $states = $this->userInfo['partner_info']['partner_state'] ?? [];
    $state_codes = array_keys($states);
    return $this->statesHelper->getStateNames($state_codes);
  }

}
