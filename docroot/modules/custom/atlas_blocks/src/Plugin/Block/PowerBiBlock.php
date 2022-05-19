<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\user\Entity\User;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a PowerBI block.
 *
 * @Block(
 *  id = "power_bi_block",
 *  admin_label = @Translation("PowerBI block"),
 * )
 */
class PowerBiBlock extends BlockBase implements ContainerFactoryPluginInterface {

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
    $role = $this->userInfo->getProfessionalViewRole();
    if (!$role) {
      return [
        '#markup' => ''
      ];
    }

    $uuid = $this->currentUser->uuid();
    $iframe = [];
    if (isset($_ENV['AH_SITE_ENVIRONMENT'])){
      switch ($_ENV['AH_SITE_ENVIRONMENT']) {
        case 'prod':
        case 'test':
          $powerBIURL = 'https://atlas-powerbi-shatterproof.azurewebsites.net';
          break;
        default:
          $powerBIURL = 'https://atlas-powerbi-shatterproof-dev.azurewebsites.net';
          break;
      }
    }
    else {
      $powerBIURL = 'https://atlas-powerbi-shatterproof-dev.azurewebsites.net';
    }

    $iframe['url'] = $powerBIURL;
    $iframe['user'] = [
      'id' => $uuid,
      'role' => $role,
    ];
    $data['iframe'] = $iframe;

    $build = [
      '#theme' => 'powerbi_iframe',
      '#data' => $data,
    ];

    $cacheableMetadata = new CacheableMetadata();
    $cacheableMetadata->addCacheContexts(['url', 'user']);
    $cacheableMetadata->applyTo($build);

    return $build;
  }

}
