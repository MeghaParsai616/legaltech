<?php

namespace Drupal\assessment_tool\Controller;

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

    return [
      '#theme' => 'assessment_template',
      '#attached' => [
        'library' => [
          'assessment_tool/assessment-tool',
          'assessment_tool/openbeds-assessment-tool',
        ],
        'drupalSettings' => [
          'jwt' => $this->t($jwt),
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
    $response = new HtmlResponse($content, 200, [
      'Content-Type' => 'text/html; charset=UTF-8',
    ]);
    return $response;
  }

}
