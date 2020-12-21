<?php

namespace Drupal\create_pes_entity\Service;

/**
 * Natural Language Processor API Client.
 */
class NlpClient {

  const DEBUG = TRUE;

  /**
   * Query the Natural Language Processor server.
   *
   * Passing in the raw text and getting back a wonderfully
   * filtered text result.
   */
  public function parse($raw_text, $attempts = 1) {
    dump($raw_text);
    // Replace all multiple white-spaces, tabs and new-lines.
    $text = preg_replace("/\s+/", " ", $raw_text);
    // Escape quotes
    $text = str_replace("'", "\"", $text);
    $text = str_replace("\"", "\"", $text);
    dump($text);

    // Please note, allow_url_fopen must be set to On in php.ini.
    $returnValue = NULL;

    $url = "https://nlp-api-shatterproof.azurewebsites.net/parse-batch";
    $data = '[{"id": 0,"text": "' . addslashes($text) . '"}]';

    for ($attempt = 0; $attempt < $attempts; $attempt++) {
      $curl = curl_init($url);
      curl_setopt($curl, CURLOPT_HEADER, FALSE);
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
      curl_setopt($curl, CURLOPT_HTTPHEADER, ["Content-type: application/json", "Accept: application/json"]);
      curl_setopt($curl, CURLOPT_POST, TRUE);
      curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
      $json_response = curl_exec($curl);
      $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
      curl_close($curl);

      if ($status === 200) {
        $jsonData = json_decode($json_response, TRUE);
        if (isset($jsonData[0]['parsed_text'])) {
          $returnValue = trim($jsonData[0]['parsed_text']);
          break;
        }
      }

    }

    if (self::DEBUG) {
      $message = "Original text: " . $raw_text . "\nProcessed text: " . $returnValue . "\nStatus: ". $status;
      \Drupal::logger('NLP client')->info($message);
    }

    return $returnValue;
  }

}
