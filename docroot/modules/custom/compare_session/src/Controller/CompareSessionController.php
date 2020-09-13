<?php

namespace Drupal\compare_session\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\Core\Ajax\AjaxResponse;


/**
 * Session Test Controllers
 */
Class CompareSessionController extends ControllerBase {

  /**
   * Facility ID and loc processing.
   *
   * @param  Symfony\Component\HttpFoundation\Request $facilityId
   */
  public function setCompare(Request $request) {

    $session = \Drupal::request()->getSession();
    $facilities = (array)$session->get('facilities');

    $json = json_decode($request->getContent());
    if(isset($json->{"fid"})){
      $fid = $json->{"fid"};
    }else{
      $fid = 0;
    }
    if(isset($json->{"loc"})){
      $loc = $json->{"loc"};
    }else{
      $loc = 'fac';
    }
    if(isset($json->{"action"})){
      $action = $json->{"action"};
    }

    $is_unique = true;
    if ($action === "add") {
      foreach($facilities as $fac) {
        if($fac['fid'] === $fid && $fac['loc'] === $loc) {
          $is_unique = false;
          break;
        } else {
          $is_unique = true;
        }
      }

      if($is_unique) {
        $facility_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
        $facility_entities = $facility_storage->loadByProperties(['id' => $fid]);
        if ($entity = reset($facility_entities)) {
          $facility_entity = $entity;
          $facility_name = $facility_entity->get("name")->getString();

          $facility = array("fid" => $fid, "loc" => $loc, "name" => $facility_name);
          array_push($facilities, $facility);
        }
      }
    }

    if($action === "clear"){
      $facilities = [];
    }
    // $facilities = [];

    if ($action === "remove") {
      foreach($facilities as $key => $fac) {
        if ($fac['fid'] === $fid && $fac['loc'] === $loc) {
          unset($facilities[$key]);
        }
      }
      $facilities = array_values($facilities);
    }

    $session->set('facilities', $facilities);

    // $response = new AjaxResponse();
    $json_return = json_encode($facilities);
    return new JsonResponse(
      $json_return
    );
  }

  public function sessionTest() {

    $session = \Drupal::request()->getSession();
    $facilities = $session->get('facilities');

    ksm($facilities);

    return [
      '#theme' => 'session_test_template',
      '#facilities' => $facilities,
    ];
    
  }

  public function setTrigger() {

    $session = \Drupal::request()->getSession();
    $facilities = $session->get('facilities');

    return [
      '#theme' => 'set_trigger_template',
      '#facilities' => $facilities,
    ];
    
  }
}
