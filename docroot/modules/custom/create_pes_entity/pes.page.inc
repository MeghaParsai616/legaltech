<?php

/**
 * @file
 * Contains pes.page.inc.
 *
 * Page callback for PES entity entities.
 */

use Drupal\Core\Render\Element;

/**
 * Prepares variables for PES entity templates.
 *
 * Default template: pes.html.twig.
 *
 * @param array $variables
 *   An associative array containing:
 *   - elements: An associative array containing the user information and any
 *   - attributes: HTML attributes for the containing element.
 */
function template_preprocess_pes(array &$variables) {
  // Fetch PesEntity Entity Object.
  $pes = $variables['elements']['#pes'];

  // Helpful $content variable for templates.
  foreach (Element::children($variables['elements']) as $key) {
    $variables['content'][$key] = $variables['elements'][$key];
  }
}
