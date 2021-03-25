<?php

namespace Drupal\atlas_salesforce\Service;

use Drupal\Core\Entity\ContentEntityInterface;

interface SalesforceActionsInterface {

  public function push(ContentEntityInterface $entity, array $options);
  public function pull(ContentEntityInterface $entity, array $options);
  public function supportsAction(ContentEntityInterface $entity, $action);
}
