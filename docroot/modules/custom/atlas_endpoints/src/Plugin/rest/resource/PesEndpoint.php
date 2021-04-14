<?php

namespace Drupal\atlas_endpoints\Plugin\rest\resource;

use Drupal\Core\Session\AccountProxyInterface;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse as RestResourceResponse;
use Exception;
use Psr\Log\LoggerInterface;
use stdClass;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Provides a resource to work with PES entities
 *
 * @RestResource(
 *   id = "pes_resource",
 *   label = @Translation("PES Resource"),
 *   uri_paths = {
 *     "canonical" = "/api/v1/pes",
 *     "https://www.drupal.org/link-relations/create" = "/api/v1/pes"
 *   }
 * )
 */
class PesEndpoint extends ResourceBase {

  /**
   * A current user instance.
   *
   * @var \Drupal\Core\Session\AccountProxyInterface
   */
  protected $currentUser;

  /**
   * The request stack.
   *
   * @var \Symfony\Component\HttpFoundation\RequestStack
   */
  protected $requestStack;

  /**
   * The error.
   *
   * @var array
   */
  protected $error = [
    'code' => 0,
    'message' => '',
  ];

  /**
   * Constructs a Drupal\rest\Plugin\ResourceBase object.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    array $serializer_formats,
    LoggerInterface $logger,
    AccountProxyInterface $current_user,
    RequestStack $request_stack
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger);
    $this->currentUser = $current_user;
    $this->requestStack = $request_stack->getCurrentRequest();
    $this->logger = $logger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->getParameter('serializer.formats'),
      $container->get('logger.factory')->get('atlas_endpoints'),
      $container->get('current_user'),
      $container->get('request_stack'),
    );
  }

  public function post($body) {
    $error = [];
    $response = [];
    $this->log('Resource: PES<br>Method: POST', $body);
    // Initial validation.
    $isValid = $this->validate($body);
    if (!$isValid) {
      return new RestResourceResponse(['error' => $this->getLastError()]);
    }
    // Prepare data for being saved.
    $massaged = $this->massage($body);
    $pes = $this->addPes($massaged);

    $output['status'] = 'processed';
    $output['data'] = $pes;

    return new RestResourceResponse($output);
  }

  protected function validate($data) {
    return TRUE;
    $valid = TRUE;
    if (!isset($data['salesforce_id'])) {
      $this->error['code'] = 100;
      $this->error['message'] = 'Salesforce ID not found.';
      $valid = FALSE;
    }
    if (!isset($data['survey_data'])) {
      $this->error['code'] = 110;
      $this->error['message'] = 'Survey data not found.';
      $valid = FALSE;
    }
    // Required Question IDs.
    $requiredIds = [
      5,
    ];
    if (!$this->keysExist($requiredIds, $data['survey_data'])) {
      $this->error['code'] = 120;
      $this->error['message'] = 'Missing required questions.';
      $valid = FALSE;
    }
    return $valid;
  }

  protected function massage($data) {
    return $data;
  }

  protected function getLastError() {
    return $this->error;
  }

  protected function addPes($data) {
    return TRUE;
  }

  protected function keysExist(array $keys, array $arr) {
    foreach ($keys as $key) {
      if (!array_key_exists($key, $arr)) {
        return FALSE;
      }
    }
    return TRUE;
  }

  protected function log($message, $variable = NULL) {
    $formattedVar = '';
    if ($variable) {
      $formattedVar = '</br><pre><code>' . print_r($variable, TRUE) . '</code></pre>';
    }
    $this->logger->notice($message . $formattedVar);
  }

}
