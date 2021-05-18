<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\atlas_blocks\Form\FacilitySearchFormHome;
use Drupal\Core\Block\BlockBase;

/**
 * Provides a 'Facility Location Search' block.
 *
 * @Block(
 *  id = "facility_location_search_block_home",
 *  admin_label = @Translation("Facility Location Search block Home"),
 * )
 */
class FacilitySearchBlockHome extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    return [
      \Drupal::formBuilder()->getForm(FacilitySearchFormHome::class),
      '#cache' => [
        'context' => 'url'
      ],
    ];
  }

}
