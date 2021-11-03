<?php

namespace Drupal\atlas_endpoints\Service;

interface PesMassagerInterface {
  public function massage(array $data) : array;
}
