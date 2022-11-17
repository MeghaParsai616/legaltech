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
    $location = $data['name'];
    $places = new \Biscolab\GoogleMaps\Api\Places([
      GoogleMapsApiConfigFields::KEY => 'AIzaSyAaKfNvWs3YqtBlUl8HxZr-gB4RHKy6NZ4'
    ]);

    $query = 'facility center in '. $location;
    $params = [];
    $results_by_name = $places->textSearch($query, $params);
    
    foreach ($results_by_name as $candidate) {
      $lat = $candidate->getGeometry()->getLocation()->toArray()['lat'];
      $lng = $candidate->getGeometry()->getLocation()->toArray()['lng'];
      $formattedAddress = $candidate->toArray()['formatted_address'];
      $code = array_reverse(explode(',',$formattedAddress));
      $postalCode = trim($code[1]);

      $coordinates[] = ['lat' => $lat, 'lng' => $lng, 'address' => $formattedAddress, 'postalCode' => $postalCode];
      
    }

    return new RestResourceResponse($coordinates);
  }

}
