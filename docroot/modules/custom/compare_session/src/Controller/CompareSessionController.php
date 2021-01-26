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
    if(isset($json->{"alias"})){
      $alias = $json->{"alias"};
    }else{
      $alias = '';
    }
    if(isset($json->{"loc"})){
      $loc = $json->{"loc"};
    }else{
      $loc = 'fac';
    }
    if(isset($json->{"action"})){
      $action = $json->{"action"};
    }
    if(isset($json->{"active"})){
      $active = $json->{"active"};
    }else{
      $active = 'no';
    }

    if ($action === "add") {
      //check to see if it's a multiple loc one
      if(strpos($loc, '&') !== false){
        //we have multiple locs; get 'em
        $locs = explode('&', $loc);
        if(strpos($active, '&') !== false){
          //we also have different active statuses
          $actives = explode('&', $active);
        }
        $facility_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
        $facility_entities = $facility_storage->loadByProperties(['id' => $fid]);
        if ($entity = reset($facility_entities)) {
          $facility_entity = $entity;
          $facility_name = $facility_entity->get("name")->getString();
          for ($i = 0; $i < count($locs); $i++) {
            if(isset($actives)){
              $facility = array("fid" => $fid, "loc" => $locs[$i], "name" => $facility_name, "active" => $actives[$i]);
            }else{
              $facility = array("fid" => $fid, "loc" => $locs[$i], "name" => $facility_name, "active" => $active);
            }
            array_push($facilities, $facility);
          }
        }
      }else{
        //there is only one loc
        $is_unique = true;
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

            $facility = array("fid" => $fid, "loc" => $loc, "name" => $facility_name, "active" => $active, "alias" => $alias);
            array_push($facilities, $facility);
          }
        }
      }//end check for multiple locs
    }//end if action is add

    if($action === "update"){
      foreach($facilities as $key => $fac) {
        if ($fac['fid'] === $fid && $fac['loc'] === $loc) {
          $facilities[$key]['active'] = $active;
        }
      }
      $facilities = array_values($facilities);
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
