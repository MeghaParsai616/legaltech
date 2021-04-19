<?php

namespace Drupal\atlas_endpoints\Plugin\rest\resource;

use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\EntityTypeManagerInterface;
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
    RequestStack $request_stack,
    EntityTypeManagerInterface $entity_type_manager
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger);
    $this->currentUser = $current_user;
    $this->requestStack = $request_stack->getCurrentRequest();
    $this->logger = $logger;
    $this->pesStorage = $entity_type_manager->getStorage('pes');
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
      $container->get('entity_type.manager'),
    );
  }

  public function post($body) {
    $this->log('Headers: ', $this->requestStack->headers->all());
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
    $pes->save();

    $output['status'] = 'processed';
    $output['data'] = $massaged;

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
    $massaged['salesforce_id'] = '001f4000015kHeYAAU';
    $massaged['facility_rating'] = '10';
    $massaged['text_review'] = 'REVIEW';
    $massaged['respondent_type'] = '1'; // Patient
    $massaged['extent_helped'] = '1'; // Helped not at all
    $massaged['ability_to_deal'] = '1'; // Much worse able to deal with problems
    $massaged['talked_including_family'] = '1'; // Yes
    $massaged['treatment_right_away'] = '1'; // Never able to get treatment right away
    $massaged['staff_showed_respect'] = '1'; // Staff never showed respect
    $massaged['info_on_services'] = '1'; // Info provided
    $massaged['length_of_treatment'] = '1'; // Less than 1 week
    $massaged['pes_state'] = 2229;
    return $massaged;
  }

  protected function addPes(array $data) {
    $timestamp = \Drupal::time()->getRequestTime();
    $date = DrupalDateTime::createFromTimestamp($timestamp, 'UTC')->format("Y-m-d");
    $pesId = ''; // Get the last PES ID and add 1
    $newPes = $this->pesStorage->create([
      'date_submitted' => $date,
      'name' => 'PES response-' . $pesId,
      'facility_salesforce_id' => $data['salesforce_id'],
      'facility_rating' => $data['facility_rating'] ?? 0,
      'text_review_raw' => $data['text_review'] ?? '',
      'respondent_type' => $data['respondent_type'] ?? '_none',
      'extent_helped' => $data['extent_helped'] ?? '_none',
      'ability_to_deal' => $data['ability_to_deal'],
      'talked_including_family' => $data['talked_including_family'],
      'treatment_right_away' => $data['treatment_right_away'] ?? '_none',
      'staff_showed_respect' => $data['staff_showed_respect'] ?? '_none',
      'info_on_services' => $data['info_on_services'] ?? '_none',
      'length_of_treatment' => $data['length_of_treatment'] ?? '_none',
      'nlp_or_human_review' => $data['nlp_or_human_review'] ?? '_none',
      'pes_state' => $data['pes_state'] ?? '',
    ]);
    $newPes->save();
    return $newPes;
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

  protected function getLastError() {
    return $this->error;
  }

}
