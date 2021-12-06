<?php

use Drupal\taxonomy\Entity\Term;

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

  return $commands;
}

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

  $counts = \Drupal::service('atlas2sf')->syncParents($vid);

  drush_print(dt(
    "Parent Organization terms have been updated:\n\tUpdated: @updated\n\tCreated: @created",
    ['@updated' => $counts['updated'], '@created' => $counts['created']]
  ));
}
