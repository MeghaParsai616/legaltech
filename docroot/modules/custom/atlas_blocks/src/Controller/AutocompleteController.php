<?php


namespace Drupal\atlas_blocks\Controller;

use Drupal\search_api\Entity\Index;
use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Handles Autocomplete functions.
 */
Class AutocompleteController extends ControllerBase {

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
  public function facilityName(Request $request) {
    $name = $request->query->get('q');
    $index = Index::load('acquia_search_index');
    $query = $index->query([
      'limit' => 10,
    ]);
    $query->keys(['ss_name' => $name]);
    $query->addCondition('status', 1);
    $results = $query->execute();

    $memo = [];
    $matches = [];
    foreach ($results as $result) {
      $value = $result->getField('name')->getValues();
      $text = $value[0]->getText();
      // Prevent duplicates.
      $key = md5(serialize($text));
      if (!isset($memo[$key])) {
        $memo[$key] = $text;
        $match = [
          'value' => $text,
          'label' => $text,
        ];
        $matches[] = $match;
      }
    }

    return new JsonResponse($matches);
  }

}
