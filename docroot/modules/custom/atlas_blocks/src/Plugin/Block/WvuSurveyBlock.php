<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Block\BlockPluginInterface;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a 'WVU Survey' block.
 *
 * @Block(
 *  id = "wvu_survey_block",
 *  admin_label = @Translation("WVU Survey Block"),
 * )
 */
class WvuSurveyBlock extends BlockBase implements BlockPluginInterface {

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $form = parent::blockForm($form, $form_state);

    $config = $this->getConfiguration();

    $form['display'] = [
      '#type' => 'select',
      '#options' => [
        'modal' => 'Modal',
        'cta' => 'Static CTA',
      ],
      '#title' => $this->t('Display'),
      '#description' => $this->t(''),
      '#default_value' => isset( $config['display']) ? $config['display'] : 'modal',
    ];

    $form['blurb'] = [
      '#type' => 'text_format',
      '#title' => $this->t('Blurb'),
      '#default_value' => isset( $config['blurb']) ? $config['blurb']['value'] : "",
      '#format' =>  isset( $config['blurb']) ? $config['blurb']['format'] : "full_html",
    ];

    $form['time_on_page'] = [
      '#type' => 'number',
      '#title' => $this->t('Time on Page'),
      '#description' => $this->t('Time for the Survey to Show up'),
      '#default_value' => isset( $config['time_on_page']) ? $config['time_on_page'] : 30,
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    $this->configuration['blurb'] = $form_state->getValue('blurb');
    $this->configuration['time_on_page'] = $form_state->getValue('time_on_page');
    $this->configuration['display'] = $form_state->getValue('display');
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();

    $build = [];
    $build['time_on_page'] = [
      '#markup' => $config['time_on_page'] ?? 30,
    ];
    $build['display'] = [
      '#markup' => $config['display'] ?? 'modal',
    ];
    $build['blurb'] = [
      '#type' => 'processed_text',
      '#text' => $config['blurb']['value'],
      '#format' => 'full_html',
    ];
    $build['webform'] = [
      '#type' => 'webform',
      '#webform' => 'wvu_survey',
    ];
    $build['#attached'] = [
      'library' => [
        'atlas_blocks/wvu-survey',
      ],
    ];

    return $build;
  }

}
