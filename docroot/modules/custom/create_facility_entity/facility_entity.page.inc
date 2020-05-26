<?php

/**
 * @file
 * Contains facility_entity.page.inc.
 *
 * Page callback for Facility entity entities.
 */

use Drupal\Core\Render\Element;

/**
 * Prepares variables for Facility entity templates.
 *
 * Default template: facility_entity.html.twig.
 *
 * @param array $variables
 *   An associative array containing:
 *   - elements: An associative array containing the user information and any
 *   - attributes: HTML attributes for the containing element.
 */
function template_preprocess_facility_entity(array &$variables) {
  // Fetch FacilityEntity Entity Object.
  $facility_entity = $variables['elements']['#facility_entity'];

  // Helpful $content variable for templates.
  foreach (Element::children($variables['elements']) as $key) {
    $variables['content'][$key] = $variables['elements'][$key];
  }
}
