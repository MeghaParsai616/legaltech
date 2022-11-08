<?php

namespace Drupal\atlas_endpoints\Plugin\rest\resource;

use Drupal\Core\Database\Connection;
use Drupal\rest\Annotation\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse as RestResourceResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a resource to work with PES entities.
 *
 * @RestResource(
 *   id = "locations_resource",
 *   label = @Translation("Locations Resource"),
 *   uri_paths = {
 *     "canonical" = "/api/v1/locations",
 *     "create" = "/api/v1/locations"
 *   }
 * )
 */
class FacilitiesLocationEndpoint extends ResourceBase {

  /**
   * A database instance.
   *
   * @var \Drupal\Core\Database\Connection
   */
  protected $database;

  /**
   * Constructs a Drupal\rest\Plugin\ResourceBase object.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    array $serializer_formats,
    LoggerInterface $logger,
    connection $database
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger);
    $this->database = $database;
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
      $container->get('database')
    );
  }

  public function post($data) {

    $location = $data['name'];
    $query = $this->database->select('facility_entity', 'fe');
    $query->fields('fe', ['facility_address__locality', 'facility_address__postal_code']);
    $query->condition('facility_address__locality', '%' . $location . '%', 'LIKE');
    $result = $query->execute()->fetchAll();
    foreach ($result as $key => $locations) {
      $output[$key] = [ $locations->facility_address__locality, $locations->facility_address__postal_code ];
    }

    return new RestResourceResponse($output);
  }

}
