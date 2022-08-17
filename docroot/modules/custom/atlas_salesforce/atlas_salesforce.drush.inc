<?php

use Drush\Drush;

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
  $commands['salesforce-sync'] = [
    'description' => 'Sync Salesforce data ',
    'aliases' => ['sfs'],
    'arguments' => [],
    'options' => [],
    'examples' => [
      'drush sfs' => 'Sync Salesforce data.',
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
    Drush::output()->writeln(dt(
      'The `Parent Organization` vocabulary is missing the necessary fields. The following fields must be present for this command to run:  @arg',
      ['@arg' => implode(', ', $missingFields)]
    ));
    return;
  }

  $counts = \Drupal::service('atlas2sf')->syncParentAccounts($vid);

  Drush::output()->writeln(dt(
    "Parent Org terms have been updated:\n\tCreated: @created\n\tUpdated: @updated\n\tSkipped: @skipped",
    ['@created' => $counts['created'], '@updated' => $counts['updated'], '@skipped' => $counts['skipped']]
  ));
}

/**
 * Link parent account terms to Facilities.
 */
function drush_atlas_salesforce_parent_organization_link() {
  $counts = \Drupal::service('atlas2sf')->linkParentAccounts();

  Drush::output()->writeln(dt(
    "Facility Parent Org terms have been linked:\n\tUpdated: @updated\n\tCreated: @created\n\tSkipped: @skipped",
    ['@updated' => $counts['updated'], '@created' => $counts['created'], '@skipped' => $counts['skipped']]
  ));
}

/**
 * Link parent account terms to Facilities.
 */
function drush_atlas_salesforce_salesforce_sync() {
  atlas_salesforce_cron();

  Drush::output()->writeln("Salesforce data has been synced.");
}
