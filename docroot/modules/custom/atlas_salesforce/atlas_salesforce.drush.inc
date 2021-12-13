<?php

/**
 * Implements hook_drush_comand().
 */
function atlas_salesforce_drush_command() {
  $commands['parent-organization-import'] = [
    'description' => 'Import `Parent Org` Taxonomy ',
    'aliases' => ['poi'],
    'arguments' => [],
    'options' => [],
    'examples' => [
      'drush poi' => 'Import Parent Org taxonomy.',
    ],
  ];
  $commands['parent-organization-link'] = [
    'description' => 'Link `Parent Org` Taxonomy ',
    'aliases' => ['pol'],
    'arguments' => [],
    'options' => [],
    'examples' => [
      'drush pol' => 'Link Parent Org terms to facilities.',
    ],
  ];

  return $commands;
}

/**
 * Import all parent account taxonomy terms.
 */
function drush_atlas_salesforce_parent_organization_import() {
  $vid = 'parent_org';

  // Check the necessary fields are present
  $parentOrgBundle = \Drupal::service('entity_field.manager')
    ->getFieldDefinitions('taxonomy_term', $vid);
  $fieldCheckNames = [
    'field_salesforce_id',
  ];
  $missingFields = array_diff($fieldCheckNames, array_keys($parentOrgBundle));
  if ($missingFields) {
    drush_print(dt(
      'The `Parent Organization` vocabulary is missing the necessary fields. The following fields must be present for this command to run:  @arg',
      ['@arg' => implode(', ', $missingFields)]
    ));
    return;
  }

  $counts = \Drupal::service('atlas2sf')->syncParentAccounts($vid);

  drush_print(dt(
    "Parent Org terms have been updated:\n\tCreated: @created\n\tUpdated: @updated\n\tSkipped: @skipped",
    ['@created' => $counts['created'], '@updated' => $counts['updated'], '@skipped' => $counts['skipped']]
  ));
}

/**
 * Link parent account terms to Facilities.
 */
function drush_atlas_salesforce_parent_organization_link() {
  $counts = \Drupal::service('atlas2sf')->linkParentAccounts();

  drush_print(dt(
    "Facility Parent Org terms have been linked:\n\tUpdated: @updated\n\tCreated: @created\n\tSkipped: @skipped",
    ['@updated' => $counts['updated'], '@created' => $counts['created'], '@skipped' => $counts['skipped']]
  ));
}
