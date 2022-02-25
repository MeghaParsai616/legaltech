<?php

namespace Drupal\atlas_endpoints\Plugin\rest\resource;

use Drupal\atlas_endpoints\Service\AlchemerToPesMassager;
use Drupal\atlas_endpoints\Service\PesMassagerInterface;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\create_facility_entity\Service\FacilityHelper;
use Drupal\create_pes_entity\Service\NlpClient;
use Drupal\create_pes_entity\Service\PesHelper;
use Drupal\rest\Annotation\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse as RestResourceResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Provides a resource to work with PES entities.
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
   * PES data massager.
   *
   * @var Drupal\atlas_endpoints\Service\PesMassagerInterface
   */
  protected  $massager;

  /**
   * The error.
   *
   * @var array
   */
  protected $error = [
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
    EntityTypeManagerInterface $entity_type_manager,
    PesMassagerInterface $massager,
    PesHelper $pes_helper,
    NlpClient $nlp_client
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger);
    $this->currentUser = $current_user;
    $this->requestStack = $request_stack->getCurrentRequest();
    $this->logger = $logger;
    $this->pesStorage = $entity_type_manager->getStorage('pes');
    $this->massager = $massager;
    $this->pesHelper = $pes_helper;
    $this->nlpClient = $nlp_client;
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
      $container->get('pes.massager'),
      $container->get('pes.facility.helper'),
      $container->get('pes.nlp_client')
    );
  }

  public function post($body) {
    $this->log('Headers: ', $this->requestStack->headers->all());
    $this->log('Resource: PES<br>Method: POST', $body);

    // Initial validation.
    $isValid = $this->validate($body);
    if (!$isValid) {
      return new RestResourceResponse(['error' => $this->getLastError()]);
    }
    // Prepare data for being saved.
    $massaged = $this->massager->massage($body);
    $pes = $this->createPes($massaged);
    $pes->save();

    $output['status'] = 'processed';
    $output['data'] = $massaged;

    return new RestResourceResponse($output);
  }

  protected function validate($data) {
    $valid = TRUE;
    // TODO: Restore this validation.
    // if (!isset($data['#19']) || empty($data['#19'])) {
    //   $this->error['message'] = 'Salesforce ID not found.';
    //   $valid = FALSE;
    // }
    if (!isset($data['#16']) || empty($data['#16'][0])) {
      $this->error['message'] = 'Terms of service have not been accepted.';
      $valid = FALSE;
    }
    return $valid;
  }

  protected function createPes(array $data) {
    $timestamp = \Drupal::time()->getRequestTime();
    $date = DrupalDateTime::createFromTimestamp($timestamp, 'UTC')->format("Y-m-d");
    $lastPesId = $this->pesHelper->getLastId() + 1;

    // Natural Language Processor.
    $edited_review = '';
    if (!empty($data['text_review'])) {
      // Making a variable to use more than once.
      $edited_review = $this->nlpClient->parse($data['text_review']);
    }
    $nlp_or_human_review = 0;
    if (!empty($edited_review)) {
      $nlp_or_human_review = 1;
    }

    $newPes = $this->pesStorage->create([
      'status' => 0,
      'date_submitted' => $date,
      'name' => 'PES response-' . $lastPesId,
      'facility_salesforce_id' => $data['salesforce_id'],
      'facility_rating' => $data['facility_rating'] ?? 0,
      'text_review_raw' => $data['text_review'] ?? '',
      'text_review_edited' => $edited_review,
      'respondent_type' => $data['respondent_type'] ?? '_none',
      'extent_helped' => $data['extent_helped'] ?? '_none',
      'ability_to_deal' => $data['ability_to_deal'],
      'talked_including_family' => $data['talked_including_family'],
      'treatment_right_away' => $data['treatment_right_away'] ?? '_none',
      'staff_showed_respect' => $data['staff_showed_respect'] ?? '_none',
      'info_on_services' => $data['info_on_services'] ?? '_none',
      'length_of_treatment' => $data['length_of_treatment'] ?? '_none',
      'nlp_or_human_review' => $nlp_or_human_review,
      'pes_state' => $data['pes_state'],
      'session_id' => session_id(),
    ]);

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
