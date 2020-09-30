<?php

namespace Drupal\pes_download\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Data Download Controllers
 */
Class PesDownloadController extends ControllerBase {

  /**
   * data download functions from custom tables
   *
   * 
   */
  public function pesDownload($state, $records) { 
    $response = new Response();
    $response->headers->set('Content-Type', 'text/csv');
    $response->headers->set('Expires', 0);
    $response->headers->set('Content-Disposition', 'attachment; filename="atlas_pes_data.csv"');

    $handle = fopen('php://output', 'w');
    $headers = ["case_id","fid","pes_state","q1","q2","q3","q5","q6","q7","q8","q9","q10"];
    fputcsv($handle, $headers);

    $database = \Drupal::database();
    $result = $database->select('data_pes', 'p')
       ->fields("p",$headers)
       ->orderBy('case_id', 'ASC')
       ->range(0, $records)
       ->condition('pes_state', strtoupper($state))
       ->execute();

    $peses = $result->fetchAll();

    foreach($peses as $pes) {
      $pes_data = [
        'case_id' => $pes->case_id,
        'fid' => $pes->fid,
        'pes_state' => $pes->pes_state,
        'q1' => $pes->q1,
        'q2' => $pes->q2,
        'q3' => $pes->q3,
        'q5' => $pes->q5,
        'q6' => $pes->q6,
        'q7' => $pes->q7,
        'q8' => $pes->q8,
        'q9' => $pes->q9,
        'q10' => $pes->q10,
      ];
      fputcsv($handle, array_values($pes_data));
    }

    $csv_data = stream_get_contents($handle);

    //close the stream
    fclose($handle);

    $response->setContent($csv_data);

    return $response;
    /*
    return [
      '#theme' => 'csv_test_template',
    ];
     */
  }

}
