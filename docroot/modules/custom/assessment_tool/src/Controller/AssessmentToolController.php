<?php

namespace Drupal\assessment_tool\Controller;

use DOMDocument;
use DOMElement;
use DOMText;
use DOMXPath;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\HtmlResponse;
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

    $payload = [
      "iss" => "atlas",
      "iat" => $t_now,
      "exp" => $t_exp,
      "jti" => "id123456",
    ];

    // $jwt = JWT::encode($payload, base64_decode(strtr($key, '-_', '+/')), 'HS256');
    $jwt = JWT::encode($payload, $key);
    $gtranslate_pro_envs = ['prod', 'test'];
    $gtranslate_pro = isset($_ENV['AH_SITE_ENVIRONMENT']) &&
      in_array($_ENV['AH_SITE_ENVIRONMENT'], $gtranslate_pro_envs);


    return [
      '#theme' => 'assessment_template',
      '#attached' => [
        'library' => [
          'assessment_tool/assessment-tool',
          'assessment_tool/openbeds-assessment-tool',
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
//    $content = $this->rewritePronounsAsSentence($content);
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
    if ($dom->loadHTML($html)) {
      $firstPersonClass="first-person";
      $thirdPersonClass="third-person";
      $xpath = new DomXPath($dom);

      // Find elements with `first-person` class
      $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' $firstPersonClass ')]");
      // Get the parent, which is the full sentence.
      $parents = [];
      /** @var DOMElement $n */
      foreach ($nodes as $n) {
        $question_id = $n->parentNode->getAttribute('for');
        if (!array_key_exists($question_id, $parents)) {
          $parents[$question_id] = $n->parentNode;
        }
      }

      // Refactor parents into individual first-person and third-person
      // sentences for translation purposes
      foreach ($parents as $p) {
        $firstPersonString = '';
        $thirdPersonString = '';
        //Check if child is text or a first/third element
        foreach ($p->childNodes as $child) {
          if ($child instanceof DOMText) {
            // Add text to both strings
            $firstPersonString .= $child->textContent;
            $thirdPersonString .= $child->textContent;
          }
          elseif ($child instanceof DOMElement) {
            $childClass = $child->getAttribute('class');
            if ($childClass == $firstPersonClass) {
              // Add the first person pronoun
              $firstPersonString .= $child->textContent;
            }
            elseif ($childClass == $thirdPersonClass) {
              // Add the third person pronoun
              $thirdPersonString .= $child->textContent;
            }
            else{
              // In case the api html structure is modified to include
              // other elements, let's just add them untouched.
              $firstPersonString .= $child->textContent;
              $thirdPersonString .= $child->textContent;
            }
          }
        }

        // Wrap the strings in appropriate classes
        $firstPersonNode = $dom->createElement('span');
        $firstPersonNode->setAttribute('class', $firstPersonClass);
        $firstPersonNode->appendChild($dom->createTextNode($firstPersonString));
        $thirdPersonNode = $dom->createElement('span');
        $thirdPersonNode->setAttribute('class', $thirdPersonClass);
        $thirdPersonNode->appendChild($dom->createTextNode($thirdPersonString));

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
