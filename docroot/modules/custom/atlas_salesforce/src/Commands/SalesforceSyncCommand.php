<?php

namespace Drupal\atlas_salesforce\Commands;

use Drush\Commands\DrushCommands;
use Drush\Drush;

/**
 * @command atlas_salesforce:salesforce-sync
 */
class SalesforceSyncCommand extends DrushCommands {

  /**
   * Command description here.
   *
   * @usage atlas_salesforce-sync foo
   *   Usage description
   *
   * @command atlas_salesforce:salesforce-sync
   * @aliases sfsync
   */
  public function sync() {
    \Drupal::service('atlas2sf')->syncPull();
    \Drupal::service('atlas2sf')->syncPush();

    \Drupal::logger('atlas_salesforce')->notice('Salesforce data has been synced.');
    Drush::output()->writeln("Salesforce data has been synced.");
  }
}
