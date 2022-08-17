<?php

namespace Drupal\atlas_salesforce\Commands;

use Drush\Commands\DrushCommands;
use Drush\Drush;

/**
 * @command atlas_salesforce:parent-organization-import
 */
class ParentOrganizationImportCommand extends DrushCommands {
  public function import() {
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
}
