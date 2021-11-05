<?php


namespace Drupal\atlas_blocks\Controller;

use Drupal\search_api\Entity\Index;
use Drupal\Component\Utility\Xss;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\Element\EntityAutocomplete;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * ControllerDescription
 */
Class FacilityAutocompleteController extends ControllerBase {

  /**
   * Constructor.
   *
   */
  public function __construct() {
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static();
  }

  /**
   * Handler for autocomplete request.
   */
  public function handleAutocomplete(Request $request) {
    $name = $request->query->get('q');
    $index = Index::load('acquia_search_index');
    $query = $index->query([
      'limit' => 10,
    ]);
    $query->keys(['ss_name' => $name]);
    $results = $query->execute();

    $matches = [];
    foreach ($results as $result) {
      $value = $result->getField('name')->getValues();
      $text = $value[0]->getText();
      $match = [
        'value' => $text,
        'label' => $text,
      ];
      $matches[] = $match;
    }

    return new JsonResponse($matches);
  }

}
