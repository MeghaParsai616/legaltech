<?php

namespace Drupal\atlas_salesforce\Commands;

use Drush\Commands\DrushCommands;
use Drush\Drush;

/**
 * @command atlas_salesforce:parent-organization-import
 */
class ParentOrganizationLinkCommand extends DrushCommands {
  public function link() {
    $counts = \Drupal::service('atlas2sf')->linkParentAccounts();

    Drush::output()->writeln(dt(
      "Facility Parent Org terms have been linked:\n\tUpdated: @updated\n\tCreated: @created\n\tSkipped: @skipped",
      ['@updated' => $counts['updated'], '@created' => $counts['created'], '@skipped' => $counts['skipped']]
    ));
  }
}
