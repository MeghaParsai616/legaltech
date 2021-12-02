<?php

use Drupal\atlas_salesforce\Service\SalesforceHelper;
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

  $parentOrgData = \Drupal::service('atlas2sf_helper')->getParentAccounts();

  $updated = 0;
  $created = 0;
  foreach ($parentOrgData as $term) {
    $parentOrgTerm = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties([
      'vid' => $vid,
      'field_salesforce_id' => $term['Id'],
    ]);

    if (!is_numeric($term->label())) {
      $parentOrgTerm->setName($term['Name']);
      $term->save();
      $updated++;
    }
    else {
      $term = Term::create([
        'vid' => $vid,
        'name' => $term['Name'],
        'field_salesforce_id' => [$term['Id']],
      ]);
      $term->save();
      $created++;
    }
  }
  drush_print(dt(
    "Parent Organization terms have been updated:\n\tUpdated: @updated\n\tCreated: @created",
    ['@updated' => $updated, '@created' => $created]
  ));
}
