<?php

namespace Drupal\atlas_endpoints\Plugin\rest\resource;

use Drupal\Core\Database\Connection;
use Drupal\rest\Annotation\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse as RestResourceResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Client;
use Biscolab\GoogleMaps\Api\Geocoding;
use Biscolab\GoogleMaps\Enum\GoogleMapsApiConfigFields;
use Biscolab\GoogleMaps\Api\Elevation;
use Drupal\taxonomy\Entity\Term;

/**
 * Provides a resource to work with PES entities.
 *
 * @RestResource(
 *   id = "store_substance_resource",
 *   label = @Translation("Store Substance Resource"),
 *   uri_paths = {
 *     "canonical" = "/api/v1/substance/create",
 *     "create" = "/api/v1/substance/create"
 *   }
 * )
 */
class StoreSubstanceEndpoint extends ResourceBase {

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
    connection $database,
    ClientInterface $client
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger);
    $this->database = $database;
    $this->client = $client;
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
      $container->get('database'),
      $container->get('http_client')
    );
  }

  public function post($data) {
    $term = $data['term'];

    $new_term = Term::create([
      'vid' => 'substance',
      'name' => $term,
    ]);
    
    $new_term->enforceIsNew();
    $new_term->save();
    
    return new RestResourceResponse('TRUE');
  }

}
