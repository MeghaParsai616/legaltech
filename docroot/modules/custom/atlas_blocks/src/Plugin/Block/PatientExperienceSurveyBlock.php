<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\user\Entity\User;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a PowerBI block.
 *
 * @Block(
 *  id = "patient_experience_survey_block",
 *  admin_label = @Translation("Patient Experience Survey Block"),
 * )
 */
class PatientExperienceSurveyBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * @var AccountInterface $account
   */
  protected $account;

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
    $current_route_match
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->account = $account;
    $this->userInfo = $user_information;
    $this->currentRoute = $current_route_match;
    $this->currentUser = User::load($account->id());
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
      $container->get('current_route_match')
    );
  }
  /**
   * {@inheritdoc}
   */
  public function build() {
    $salesforce_id = '0012T00001eRAVQQA4';
    $iframe = [];
    $iframe['url'] = '';
    $iframe['user'] = [
      'sfid' => $salesforce_id,
    ];
    $data['iframe'] = $iframe;

    return [
      '#theme' => 'pes_iframe',
      '#data' => $data,
      '#cache' => [
        'context' => 'url'
      ],
    ];
  }

}
