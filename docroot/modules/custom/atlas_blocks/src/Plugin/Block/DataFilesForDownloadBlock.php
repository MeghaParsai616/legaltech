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
  public function __construct(array $configuration, $plugin_id, $plugin_definition, AccountInterface $account) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->account = $account;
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
      $container->get('current_user')
    );
  }
  /**
   * {@inheritdoc}
   */
  public function build() {
    $this->userType = \Drupal::routeMatch()->getParameters()->get('type');

    $files = [];
    if ($this->userType !== 'payer') {
      $files = $this->getSingleFiles();
    }
    else {
      $files = $this->getMultiFiles();
    }

    $data['data_files'] = $files;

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
      return $this->getPayerState();
    }

    if ($this->userType === 'partner') {
      return $this->getPartnerState();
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

  protected function getPayerState() {
    $user_info = \Drupal::service('professional_views.get_user_information')->getUserInformation();
    return array_key_first($user_info['payer_info']['private_insurance_states']);
  }

  protected function getPartnerState() {
    $user_info = \Drupal::service('professional_views.get_user_information')->getUserInformation();
    return array_key_first($user_info['partner_info']['partner_state']);
  }

}
