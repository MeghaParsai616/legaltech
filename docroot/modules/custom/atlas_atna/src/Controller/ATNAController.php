<?php

namespace Drupal\atlas_atna\Controller;

use DOMDocument;
use DOMElement;
use DOMText;
use DOMXPath;
use Drupal\Core\Cache\UncacheableDependencyTrait;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\HtmlResponse;
use Firebase\JWT\JWT;

/**
 * Controller for the assessment tool page.
 */
class ATNAController extends ControllerBase {

  use UncacheableDependencyTrait;

  /**
   * Assessment tool.
   *
   * @return array
   */
  public function assessmentTool() {
    $config = $this->config('atlas_atna.settings');

//    $client = $this->keyRepository->getKey('appriss_client_id')->getKeyValue();
//    $secret = $this->keyRepository->getKey('appriss_client_secret')->getKeyValue();
    $client = 'atlas';
    $secret = "6tIKfw6MVrPKl5ob";
    $t_now = time();
    $t_exp = $t_now + 60 * 60;
//    $jti = base64_encode(random_bytes(32));
//
//    $payload = [
//      "iss" => "atlas",
//      "iat" => $t_now,
//      "exp" => $t_exp,
//      "jti" => "id123456",
//    ];
//
//    // $jwt = JWT::encode($payload, base64_decode(strtr($key, '-_', '+/')), 'HS256');
//    $jwt = JWT::encode($payload, $key);
//
    $jti = rtrim(base64_encode(random_bytes(8)));
    $payload = [
      'iss' => $client,
      'iat' => $t_now,
      'exp' => $t_exp,
      'jti' => $jti,
    ];

    $jwt = JWT::encode($payload, $secret, 'HS256');

    $gtranslate_pro_envs = ['prod', 'test'];
    $gtranslate_pro = isset($_ENV['AH_SITE_ENVIRONMENT']) &&
      in_array($_ENV['AH_SITE_ENVIRONMENT'], $gtranslate_pro_envs);

    return [
      '#theme' => 'atlas_atna_page',
      '#title' => $config->get('title'),
      '#header' => [
        '#type' => 'processed_text',
        '#text' => $config->get('header.value'),
        '#format' => $config->get('header.format'),
      ],
      '#footer' => [
        '#type' => 'processed_text',
        '#text' => $config->get('footer.value'),
        '#format' => $config->get('footer.format'),
      ],
      '#questions' => [
        '#type' => 'processed_text',
        '#text' => $config->get('questions.value'),
        '#format' => $config->get('questions.format'),
      ],
      '#provider' => [
        '#type' => 'processed_text',
        '#text' => $config->get('provider.value'),
        '#format' => $config->get('provider.format'),
      ],
      '#levels' => [
        '#type' => 'processed_text',
        '#text' => $config->get('levels.value'),
        '#format' => $config->get('levels.format'),
      ],
      '#block_api_token' => $jwt,
      '#attached' => [
        'library' => [
          'atlas_atna/atna.behavior',
          'atlas_atna/atna.assessment.prod',
        ],
        'drupalSettings' => [
          'jwt' => $this->t($jwt),
          'gtranslate_pro' => $gtranslate_pro,
        ],
      ],
    ];
  }

  /**
   * Sends the assessment form to Gtranslate for translation.
   */
  public function translateForm() {
    return $this->translateHtml();
  }

  /**
   * Sends the assessment response to Gtranslate for translation.
   */
  public function translateResult() {
    return $this->translateHtml();
  }

  /**
   * Returns the posted html as a standalone page.
   */
  protected function translateHtml() {
    $content = \Drupal::request()->request->get('html');
    $content = $this->rewritePronounsAsSentence($content);
    return new HtmlResponse($content, 200, [
      'Content-Type' => 'text/html; charset=UTF-8',
    ]);
  }

  /**
   * Rewrite sentences containing embedded pronoun spans as individual
   * sentences. Ex: Yesterday <span class="first-person> I </span><span
   * class="third-person> they </span> went to the store. Becomes:
   *      <span class="first-person> Yesterday I went to the store.</span>
   *      <span class="third-person> Yesterday they went to the store </span>
   *
   * @param $html
   * @return false|string
   */
  function rewritePronounsAsSentence($html) {
    $dom = new DOMDocument();
    $dom->recover = true;
    $dom->strictErrorChecking = false;
    if ($dom->loadHTML($html)) {
      $firstPersonClass="first-person";
      $thirdPersonClass="third-person";
      $xpath = new DomXPath($dom);

      // Find parents of elements with `first-person` class
      $parents = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' $firstPersonClass ')]/parent::*");

      // Refactor parents into individual first-person and third-person
      // sentences for translation purposes
      /** @var DOMElement $p */
      foreach ($parents as $p) {
        $firstPersonNode = $dom->createElement('span');
        $firstPersonNode->setAttribute('class', $firstPersonClass);
        $thirdPersonNode = $dom->createElement('span');
        $thirdPersonNode->setAttribute('class', $thirdPersonClass);
        //Check if child is text or a first/third element
        foreach ($p->childNodes as $child) {
          if ($child instanceof DOMText) {
            // Add text to both strings
            $firstPersonNode->appendChild($dom->createTextNode($child->textContent));
            $thirdPersonNode->appendChild($dom->createTextNode($child->textContent));
          }
          elseif ($child instanceof DOMElement) {
            $childClass = $child->getAttribute('class');
            if ($childClass == $firstPersonClass) {
              // Add the first person pronoun
              $firstPersonNode->appendChild($dom->createTextNode($child->textContent));
            }
            elseif ($childClass == $thirdPersonClass) {
              // Add the third person pronoun
              $thirdPersonString .= $child->textContent;
              $thirdPersonNode->appendChild($dom->createTextNode($child->textContent));
            }
            else{
              // In case the api html structure is modified to include
              // other elements, let's just add them untouched.
              $firstPersonNode->appendChild($child);
              $thirdPersonNode->appendChild($child);
            }
          }
        }

        while ($p->hasChildNodes()) {
          $p->removeChild($p->firstChild);
        }

        // Replace the inner html of the parent with our newly crafted spans
        $p->appendChild($firstPersonNode);
        $p->appendChild($thirdPersonNode);
      }
    }

    return $dom->saveHTML();
  }

  /**
   * Helper function to replace inner html of an element in the dom
   *
   * @param $element
   * @param $html
   */
  protected function setInnerHTML($element, $html){
    $fragment = $element->ownerDocument->createDocumentFragment();
    $fragment->appendXML($html);
    $clone = $element->cloneNode(); // Get element copy without children
    $clone->appendChild($fragment);
    $element->parentNode->replaceChild($clone, $element);
  }
}
