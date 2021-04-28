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
    $uid = $this->account->id();
    $role = $this->getUserRole();
    $iframe = [];
    $iframe['url'] = 'https://atlas-powerbi-shatterproof.azurewebsites.net';
    $iframe['user'] = [
      'id' => $uid,
      'role' => $role,
    ];
    $data['iframe'] = $iframe;

    return [
      '#theme' => 'powerbi_iframe',
      '#data' => $data,
      '#cache' => [
        'context' => 'url'
      ],
    ];
  }

  public function getUserRole() {
    return 'partner_manager';
  }

}
