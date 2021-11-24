<?php

use Drupal\atlas_salesforce\Service\SalesforceHelper;

/**
 * Implements hook_drush_comand().
 */
function atlas_salesforce_drush_command() {
  $commands['parent-organization-refactor'] = [
    'description' => 'Refactor `Parent Organization` Taxonomy ',
    'aliases' => ['por'],
    'arguments' => [],
    'options' => [],
    'examples' => [
      'drush por' => 'Run updates to refactor taxonomy.',
    ],
  ];

  return $commands;
}

function drush_atlas_salesforce_parent_organization_refactor() {
  // Check the necessary fields are present
  $parentOrgBundle = \Drupal::service('entity_field.manager')
    ->getFieldDefinitions('taxonomy_term', 'parent_organization');

  $fieldCheckNames = [
    'field_salesforce_id',
    'field_parent_organization_code',
    'field_parent_organization_name',
  ];
  $missingFields = array_diff($fieldCheckNames, array_keys($parentOrgBundle));
  if ($missingFields) {
    drush_print(dt(
      'The `Parent Organization` vocabulary is missing the necessary fields. The following fields must be present for this command to run:  @arg',
      ['@arg' => implode(', ', $missingFields)]
    ));
    return;
  }

  $parentOrgTerms= \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties([
    'vid' => 'parent_organization'
  ]);

  //print_r($parentOrgTerms[2621]->label());
  $count = 0;
  $ignored = 0;
  foreach ($parentOrgTerms as $term) {
    // If the label is not a numerical id, this has likely already been done.
    if (!is_numeric($term->label())) {
      $ignored++;
      continue;
    }
    $label = $term->label();
    $name = $term->field_parent_organization_name->value;
    $term->set('field_parent_organization_code', $label);
    $term->setName($name);
    $term->setWeight(0);
    $sfHelper = new SalesforceHelper();
    $sfID = $sfHelper->getIdByParentOrg($label);
    $term->set('field_salesforce_id', $sfID);
    $term->save();
    $count++;
  }
  drush_print(dt(
    "Parent Organization terms have been updated:\n\tChanged: @changed\n\tIgnored: @ignored",
    ['@changed' => $count, '@ignored' => $ignored]
  ));
}
