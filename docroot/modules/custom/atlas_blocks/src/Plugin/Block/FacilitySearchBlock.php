<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\atlas_blocks\Form\FacilitySearchForm;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Block\BlockPluginInterface;

/**
 * Provides a 'Facility Location Search' block.
 *
 * @Block(
 *  id = "facility_location_search_block",
 *  admin_label = @Translation("Facility Location Search block"),
 * )
 */
class FacilitySearchBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    return [
      \Drupal::formBuilder()->getForm(FacilitySearchForm::class),
      '#cache' => [
        'context' => 'url'
      ],
    ];
  }

}
