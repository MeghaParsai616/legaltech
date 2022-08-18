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
    $config = \Drupal::config('atlas_salesforce.settings');
    $enabled =  $config->get('cron')['enabled'];
    if (!$enabled) {
      return;
    }

    $sync_config =  $config->get('sync');
    switch ($sync_config['type']) {
      case 'pull':
        if ($sync_config['pull']['enabled']) {
          \Drupal::service('atlas2sf')->syncPull();
        }
        break;

      case 'push':
        if ($sync_config['push']['enabled']) {
          \Drupal::service('atlas2sf')->syncPush();
        }
        break;
    }

    \Drupal::logger('atlas_salesforce')->notice('Salesforce data has been synced.');
    Drush::output()->writeln("Salesforce data has been synced.");
  }
}
