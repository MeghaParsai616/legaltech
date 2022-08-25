<?php

namespace Drupal\atlas_appriss\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Cache\UncacheableDependencyTrait;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Site\Settings;
use Firebase\JWT\JWT;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\key\KeyRepository;

/**
 * Provides a 'ApprissPreviewBlock' block.
 *
 * @Block(
 *  id = "appriss_preview_block",
 *  admin_label = @Translation("Appriss preview block"),
 * )
 */
class ApprissPreviewBlock extends BlockBase implements ContainerFactoryPluginInterface {

  use UncacheableDependencyTrait;

  /**
   * Drupal\key\KeyRepository definition.
   *
   * @var \Drupal\key\KeyRepository
   */
  protected $keyRepository;
  /**
   * Constructs a new ApprissPreviewBlock object.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param string $plugin_definition
   *   The plugin implementation definition.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    KeyRepository $key_repository
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->keyRepository = $key_repository;
  }
  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('key.repository')
    );
  }
  /**
   * {@inheritdoc}
   */
  public function build() {
    // Do NOT cache a page with this block on it.
    \Drupal::service('page_cache_kill_switch')->trigger();

    $renderer = \Drupal::service('renderer');
    $config = \Drupal::config('system.site');
    $build = [];
    $client = $this->keyRepository->getKey('appriss_client_id')->getKeyValue();
    $secret = $this->keyRepository->getKey('appriss_client_secret')->getKeyValue();
    $jti = rtrim(base64_encode(random_bytes(8)));

    $expiration = \time() + 86340;
    $payload = [
      'iss' => $client,
      'iat' => \time() - 60,
      'exp' => $expiration,
      'jti' => $jti,
    ];

    $encoded = JWT::encode($payload, $secret, 'HS256');

    // Load the Appriss proprietary script.
    $assesment_library = 'atlas_appriss/appriss.assessment.prod'; //Settings::get('appriss_assessment_library') ?: 'atlas_appriss/appriss.assessment.dev';
    $build['appriss_preview_block']['#attached'] = ['library' => [
      $assesment_library,
      'atlas_appriss/appriss.behavior'
    ]];

    // Set the template file.
    $build['appriss_preview_block']['#theme'] = 'atlas_appriss_preview_block';

    // Get the token into the template.
    $build['appriss_preview_block']['#block_api_token'] = $encoded;

    $build['appriss_preview_block']['#content'] = '';

    return $build;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheMaxAge() {
    return 0;
  }
}
