<?php

namespace Drupal\pes_flagging\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Pes Flagging Controllers
 */
Class PesFlaggingController extends ControllerBase {

  public function pesFlaggingReview($id) {

    $database = \Drupal::service('database');

    $pes_flag_assoc = $database->query("SELECT name, value FROM {webform_submission_data} WHERE webform_id = 'pes_flagging_form' and name <> 'flagging_reasons' and sid = 
      :sid", [
        ':sid' => $id,
      ])->fetchAllKeyed();

    $pes_flag_reasons = $database->query("SELECT name, value FROM {webform_submission_data} WHERE webform_id = 'pes_flagging_form' and name = 'flagging_reasons' and sid = 
      :sid", [
        ':sid' => $id,
      ])->fetchAll();

    $pid = $pes_flag_assoc["pes_id"];
    $flagged_review = $database->query("SELECT text_review_edited FROM pes WHERE id = $pid")->fetchField();

    return [
      '#theme' => 'pes_flagging_review_template',
      '#pes_flag_assoc' => $pes_flag_assoc,
      '#pes_flag_reasons' => $pes_flag_reasons,
      '#flagged_review' => $flagged_review,
    ];
  }
}
