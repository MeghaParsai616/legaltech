<?php

namespace Drupal\atlas_poc\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\file\Entity\File;

/**
 * Provides a 'POCBlock' block.
 *
 * @Block(
 *  id = "pocblock",
 *  admin_label = @Translation("POC Block"),
 * )
 */
class POCBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
    ] + parent::defaultConfiguration();
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $form['content'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Content'),
      '#default_value' => $this->configuration['content'] ?? $this->t('This is my placeholder content'),
      '#weight' => '0',
    ];
    $form['url'] = [
      '#type' => 'url',
      '#title' => $this->t('URL'),
      '#default_value' => $this->configuration['url'] ?? 'http://www.google.com',
      '#weight' => '0',
    ];
    $form['file_upload'] = [
      '#type' => 'managed_file',
      '#title' => $this->t('File Upload'),
      '#default_value' => $this->configuration['file_upload'],
      '#weight' => '0',
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    $this->configuration['content'] = $form_state->getValue('content');
    $this->configuration['url'] = $form_state->getValue('url');
    $this->configuration['file_upload'] = $form_state->getValue('file_upload');
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->getConfiguration();
    
    $build = [];
    $build['#theme'] = 'atlas_poc_block';
    $build['#content']['content'] = $config['content'];
    $build['#content']['url'] = $config['url'];
    
    $uploadFile = $config['file_upload'];
    if (!empty($uploadFile[0])) {
        if ($file = File::load($uploadFile[0])) {
          $build['#content']['file_upload'] = $file->getFileUri();
        }
    }

    return $build;
  }
}