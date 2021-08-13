<?php

/**
 * Implements hook_drush_comand().
 */
function atlas_salesforce_drush_command() {
  $commands['parent-organization-refactor'] = [
    'description' => 'Refactor `Parent Organization` Taxonomy ',
    'aliases' => ['por'],
    'arguments' => [
      'source' => 'Delete by source',
      'alias' => 'Delete by alias',
    ],
    'options' => [
      'name' => 'Name of source or alias',
    ],
    'examples' => [
      'drush dna source /node/1' => 'Delete an alias by source path',
      'drush dna alias /path-alias-name' => 'Delete an alias by alias path name',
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

//  print_r($parentOrgTerms[2621]->label());
  $count = 0;
  $ignored = 0;
  foreach ($parentOrgTerms as $term) {
    // If the label is not a numerical id, this has likely already been done.
    if (!is_numeric($term->label())) {
      $ignored++;
      continue;
    }
    $term->field_parent_organization_code = $term->label();
    $term->name =$term-> field_parent_organization_code;
    //TODO update salesforce id.

   $term->save();
    $count++;
  }
  drush_print(dt(
    "Parent Organization terms have been updated:\n\tChanged: @changed\n\tIgnored: @ignored",
    ['@changed' => $count, '@ignored' => $ignored]
  ));
}
