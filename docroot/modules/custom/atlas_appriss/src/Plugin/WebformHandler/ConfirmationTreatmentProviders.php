<?php

namespace Drupal\atlas_appriss\Plugin\WebformHandler;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Url;
use Drupal\atlas_appriss\Service\zipcodeHelper;
use Drupal\webform\Plugin\WebformHandlerBase;
use Drupal\webform\WebformSubmissionConditionsValidatorInterface;
use Drupal\webform\WebformSubmissionInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Shows different treatment providers based on the selected State.
 *
 * @WebformHandler(
 *   id = "treatment_providers_confirmation",
 *   label = @Translation("Treatment Providers Confirmation"),
 *   category = @Translation("Treatment Providers Confirmation"),
 *   description = @Translation(""),
 *   cardinality = \Drupal\webform\Plugin\WebformHandlerInterface::CARDINALITY_UNLIMITED
 * )
 */
class ConfirmationTreatmentProviders extends WebformHandlerBase implements ContainerFactoryPluginInterface {

  /**
   * Zip Code.
   *
   * @var string
   */
  private $zipcode = '';

  /**
   * State name.
   *
   * @var string
   */
  private $state = '';

  /**
   * Treatment Type, Additional Services and other filters.
   *
   * @var string
   */
  private $extraFilters = '';

  /**
   * The input that is used as default values after the form has been submitted.
   *
   * @var array
   */
  protected $formUserInput;

  /**
   * Webform submission.
   *
   * @var \Drupal\webform\WebformSubmissionInterface
   */
  protected $submission;

  /**
   * Zip Code Helper.
   *
   * @var \Drupal\atlas_appriss\Service\zipcodeHelper
   */
  protected $zipcodeHelper;

  /**
   * {@inheritDoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    $instance = parent::create($container, $configuration, $plugin_id, $plugin_definition);
    $instance->logger = $container->get('logger.factory')->get('webform_myemma');
    $instance->emmaConfig = $container->get('config.factory')->get('webform_myemma.settings');
    $instance->tokenManager = $container->get('webform.token_manager');
    return $instance;
  }

  /**
   * {@inheritdoc}
   */
  public function confirmForm(array &$form, FormStateInterface $form_state, WebformSubmissionInterface $webform_submission) {
    $this->formUserInput = $form_state->getUserInput();
    $this->submission = $webform_submission;
  }

  /**
   * {@inheritdoc}
   */
  public function alterForm(array &$form, FormStateInterface $form_state, WebformSubmissionInterface $webform_submission) {
    if (!$this->formUserInput) {
      return;
    }

    // Set submitted values to use them as default ones (the form is rebuilt
    // while being submitted).
    $form_state->setUserInput($this->formUserInput);

    $values = $this->submission->getData();
    $this->zipcode = $values['search_by_zip_code'] ?? '';
    $this->state = $values['search_by_state'] ?? '';
    $this->extraFilters = $values['search_by_extra_filters'] ?? '';

    // Lookup for a matching state.
    if (!empty($this->zipcode) && empty($this->state)) {
      $this->state = $this->zipcodeHelper->getState($this->zipcode);
    }

    $providers = [];
    if (!empty($values)) {
      $providers = $this->getTreatmentProviders();
    }
    if (!empty($providers)) {
      $providers_to_use = [];
      foreach ($providers as $provider) {
        $use[] = $provider['use'];
      }
      $providers_to_use = implode(' or ', $use);
    }
    $form['result'] = [
      '#theme' => 'atlas_treatment_providers',
      '#providers' => $providers,
      '#title_suffix' => $providers_to_use,
      '#weight' => 100,
    ];
  }

  /**
   * Gets the collection of treatment providers based on the given state.
   */
  public function getTreatmentProviders() {
    // Providers by state.
    $states['atlas'] = [
      'delaware',
      'louisiana',
      'massachusetts',
      'new york',
      'north carolina',
      'west virginia',
    ];
    $states['treatment_connection'] = [
      'delaware',
      'alaska',
      'indiana',
      'new mexico',
    ];
    $providers = [];
    if (in_array(strtolower($this->state), $states['atlas'])) {
      $providers[] = $this->getTreatmentProvider('atlas');
    }
    if (in_array(strtolower($this->state), $states['treatment_connection'])) {
      $providers[] = $this->getTreatmentProvider('treatment_connection');
    }
    // If State does not match with the ones in the list of providers by state.
    if (empty($providers)) {
      $providers[] = $this->getTreatmentProvider('find_treatment');
    }

    return $providers;
  }

  /**
   * Gets the provider data required by the template.
   */
  private function getTreatmentProvider($provider) {
    switch ($provider) {
      case 'atlas':
        $options = [
          'query' => [
            'latlon' => [
              'distance' => [
                'from' => 80.47,
              ],
            ],
            'utm_source' => 'shatterproof.org',
            'utm_medium' => 'referral',
            'utm_campaign' => 'sp_treatement_needs',
            'utm_content' => 'need help addiction treatment needs assessment',
            'f' => explode(',', $this->extraFilters),
          ],
        ];

        if (!empty($this->extraFilters)) {
          $options['query']['f'] = explode(',', $this->extraFilters);
        }

        $options['query']['latlon']['value'] = $this->zipcode ?: $this->state;
        $url = Url::fromUri('https://treatmentatlas.org/facility-search', $options);

        $provider_data = [
          'id' => 'atlas',
          'use' => 'ATLAS',
          'title' => 'ATLAS',
          'description' => 'Identify high-quality treatment with Shatterproof’s groundbreaking platform.',
          'link' => [
            'title' => 'Go to ATLAS',
            'url' => $url->toString(),
          ],
        ];
        break;

      case 'treatment_connection':
        $url = $this->zipcode
          ? 'https://www.treatmentconnection.com/search-treatment-facilities?zipcode=' . $this->zipcode
          : 'https://www.treatmentconnection.com/search-treatment-facilities';
        $provider_data = [
          'id' => 'treatment_connection',
          'use' => 'TreatmentConnection',
          'title' => 'Treatment Connection',
          'description' => 'Find help now with state-vetted treatment providers.',
          'link' => [
            'title' => 'Go to TreatmentConnection',
            'url' => $url,
          ],
        ];
        break;

      default:
        $url = 'https://findtreatment.gov/results';
        $provider_data = [
          'id' => 'find_treatment',
          'use' => 'FindTreatment.gov',
          'title' => '',
          'description' => '',
          'link' => [
            'title' => 'Go to FindTreatment.gov',
            'url' => $url,
          ],
        ];
        break;
    }
    return $provider_data;
  }

}
