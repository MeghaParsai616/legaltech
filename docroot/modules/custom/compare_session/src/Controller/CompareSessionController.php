<?php

namespace Drupal\compare_session\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\Core\Ajax\AjaxResponse;


/**
 * Session Test Controllers
 */
Class CompareSessionController extends ControllerBase {

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('tempstore.private')
    );
  }

  /**
   * Facility ID and loc processing.
   *
   * @param  Symfony\Component\HttpFoundation\Request $facilityId
   */
  public function setCompare(Request $request) {

    $tempstore = \Drupal::service('tempstore.private')->get('compare_session');
    $facilities = (array)$tempstore->get('facilities');

    $json = json_decode($request->getContent());
    $fid = $json->{"fid"};
    $loc = $json->{"loc"};
    $action = $json->{"action"};

    if ($action === "add") {
      $facility_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
      $facility_entities = $facility_storage->loadByProperties(['id' => $fid]);
      if ($entity = reset($facility_entities)) {
        $facility_entity = $entity;
      }

      $facility_name = $facility_entity->get("name")->getString();

      $facility = array("fid" => $fid, "loc" => $loc, "name" => $facility_name);
      array_push($facilities, $facility);
    }

    if ($action === "remove") {
      foreach($facilities as $key => $fac) {
        if ($fac['fid'] === $fid) {
          unset($facilities[$key]);
        }
      }
    }

    $tempstore->set('facilities', $facilities);

    $response = new AjaxResponse();
    return $response;
  }

  public function sessionTest() {

    $tempstore = \Drupal::service('tempstore.private')->get('compare_session');
    $facilities = $tempstore->get('facilities');
    ksm($facilities);

    return [
      '#theme' => 'session_test_template',
      '#facilities' => $facilities,
    ];
    
  }

  public function setTrigger() {

    $tempstore = \Drupal::service('tempstore.private')->get('compare_session');
    $facilities = $tempstore->get('facilities');

    return [
      '#theme' => 'set_trigger_template',
      '#facilities' => $facilities,
    ];
    
  }
}
