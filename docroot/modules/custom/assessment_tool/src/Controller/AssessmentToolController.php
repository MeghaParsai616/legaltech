<?php

namespace Drupal\assessment_tool\Controller;

use DOMDocument;
use DOMElement;
use DOMText;
use DOMXPath;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\HtmlResponse;
use Drupal\Core\Site\Settings;
use Firebase\JWT\JWT;

/**
 * Controller for the assessment tool page.
 */
class AssessmentToolController extends ControllerBase {

  /**
   * Assessment tool.
   *
   * @return array
   */
  public function assessmentTool() {

    $key = "6tIKfw6MVrPKl5ob";
    $t_now = time();
    $t_exp = $t_now + 60 * 60;
    $jti = base64_encode(random_bytes(32));

    // Do NOT cache a page with this block on it.
    \Drupal::service('page_cache_kill_switch')->trigger();

    $renderer = \Drupal::service('renderer');
    $config = \Drupal::config('system.site');
    $build = [];
    $client = $this->keyRepository->getKey('appriss_client_id')->getKeyValue();
    $secret = $this->keyRepository->getKey('appriss_client_secret')->getKeyValue();

    $payload = [
      'iss' => $client,
      'iat' => \time() - 60,
      'exp' => $expiration,
      'jti' => $jti,
    ];

    $encoded = JWT::encode($payload, $secret, 'HS256');

    // Load the Appriss proprietary script.
    $assesment_library = Settings::get('appriss_assessment_library') ?: 'shpf_appriss/appriss.assessment.dev';
    $build['appriss_preview_block']['#attached'] = ['library' => [
      $assesment_library,
      'shpf_appriss/appriss.behavior'
    ]];

    // Set the template file.
    $build['appriss_preview_block']['#theme'] = 'shpf_appriss_preview_block';

    // Get the token into the template.
    $build['appriss_preview_block']['#block_api_token'] = $encoded;

    $build['appriss_preview_block']['#content'] = '';
  }

  /**
   * Sends the assessment form to Gtranslate for translation.
   *
   * @return void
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
   * Returns the posted html as an standalone page.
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
