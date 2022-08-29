<?php

namespace Drupal\atlas_atna\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Defines a form that configures forms module settings.
 */
class ATNAConfigurationForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'atlas_atna_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return [
      'atlas_atna.settings',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('atlas_atna.settings');
    $form['title'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Page title'),
      '#default_value' => $config->get('title'),
    ];
    $form['header'] = [
      '#type' => 'text_format',
      '#title' => $this->t('Header content'),
      '#description' => $this->t('This content will appear above the form and results'),
      '#default_value' => $config->get('header.value'),
      '#format' => $config->get('header.format'),
    ];
    $form['footer'] = [
      '#type' => 'text_format',
      '#title' => $this->t('Footer content'),
      '#description' => $this->t('This content will appear below the form and results'),
      '#default_value' => $config->get('footer.value'),
      '#format' => $config->get('footer.format'),
    ];
    $form['questions'] = [
      '#type' => 'text_format',
      '#title' => $this->t('"Questions to Ask" content'),
      '#description' => $this->t('This content will be output in the results PDF'),
      '#default_value' => $config->get('questions.value'),
      '#format' => $config->get('questions.format'),
    ];
    $form['provider'] = [
      '#type' => 'text_format',
      '#title' => $this->t('"Finding the right Provider" content'),
      '#description' => $this->t('This content will be output in the results PDF'),
      '#default_value' => $config->get('provider.value'),
      '#format' => $config->get('provider.format'),
    ];
    $form['levels'] = [
      '#type' => 'text_format',
      '#title' => $this->t('"Levels of Care" content'),
      '#description' => $this->t('This content will be output in the results PDF'),
      '#default_value' => $config->get('levels.value'),
      '#format' => $config->get('levels.format'),
    ];
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('atlas_atna.settings')
      ->set('title', $form_state->getValue('title'))
      ->set('header', $form_state->getValue('header'))
      ->set('footer', $form_state->getValue('footer'))
      ->set('questions', $form_state->getValue('questions'))
      ->set('provider', $form_state->getValue('provider'))
      ->set('levels', $form_state->getValue('levels'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
