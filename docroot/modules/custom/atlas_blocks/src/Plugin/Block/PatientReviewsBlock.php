<?php

namespace Drupal\atlas_blocks\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Block\BlockPluginInterface;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\views\Views;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'Patient Reviews' block.
 *
 * @Block(
 *  id = "patient_reviews_block",
 *  admin_label = @Translation("Patient Reviews Block"),
 * )
 */
class PatientReviewsBlock extends BlockBase implements BlockPluginInterface, ContainerFactoryPluginInterface {

  /**
   * @param array $configuration
   * @param string $plugin_id
   * @param mixed $plugin_definition
   * @param \Drupal\Core\Session\AccountInterface $account
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, EntityTypeManagerInterface $entity_type_manager) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->termStorage = $entity_type_manager->getStorage('taxonomy_term');
  }

  /**
   * @param \Symfony\Component\DependencyInjection\ContainerInterface $container
   * @param array $configuration
   * @param string $plugin_id
   * @param mixed $plugin_definition
   *
   * @return static
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_type.manager')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $facility = NULL;
    $facilityHelper = \Drupal::service('facility.helper');
    $currentRoute = \Drupal::routeMatch();
    $dateSubmitted = '';
    if ($currentRoute->getRouteName() == 'custom.routes.professional-facility') {
      // Professional view.
      $view_type = $currentRoute->getParameter('type');
      if ($view_type == 'facility') {
        $facility_id = $currentRoute->getParameter('id');
        $facility = $facilityHelper->load($facility_id);
      }
    }
    if ($currentRoute->getRouteName() == 'entity.facility_entity.canonical') {
      // Entity view.
      $facility = $currentRoute->getParameters()->get('facility_entity');
    }

    if (empty($facility)) {
      return [];
    }

    $patientExperienceData = [];
    $patientFeedbackData = [];
    $salesforceId = $facility->salesforce_id->value ?? '';
    $pesFacilityHelper = \Drupal::service('pes.facility.helper')->use($facility);
    $countPes = $pesFacilityHelper->count();
    if ($countPes > 0) {
      // Patient Experience.
      $patientFeedbackData['pes_count'] = $countPes;
      $args = [$salesforceId];
      $view = Views::getView('pes');
      if (is_object($view)) {
        $view->setArguments($args);
        $view->setDisplay('block_1');
        $view->preExecute();
        $view->execute();
        $content = $view->buildRenderable('block_1', $args);
      }
      $patientFeedbackData['related_pes'] = $content;

      // Last updated date.
      $lastPesId = $pesFacilityHelper->getLast();
      $lastPes = $pesFacilityHelper->load($lastPesId);
      $latestDate = $lastPes->get('date_submitted')->value;
      $dateSubmitted = date('m/d/Y', strtotime($latestDate));
      // Get state PES info
      $stateId = $facility->facility_state->first()->target_id;
      $pesStateHelper = \Drupal::service('pes.state.helper')->use($stateId);
      $stateCount = $pesStateHelper->count();
      // TODO: get the real state abbrev
      $stateTerm = $this->termStorage->load($stateId);
      $stateAbbrev = $stateTerm ? $stateTerm->getName() : '';
      // Gather variables for facility patient experience.
      $patientExperienceData['showed_respect'] = $pesFacilityHelper->getAverages('staff_showed_respect');
      $patientExperienceData['immediate_treatment'] = $pesFacilityHelper->getAverages('treatment_right_away');
      $patientExperienceData['ability_to_deal'] = $pesFacilityHelper->getAverages('ability_to_deal');
      $patientExperienceData['extent_helped'] = $pesFacilityHelper->getAverages('extent_helped');
      $patientExperienceData['info_on_services'] = $pesFacilityHelper->getAverages('info_on_services');
      $patientExperienceData['talked_including_family'] = $pesFacilityHelper->getAverages('talked_including_family');
      $patientExperienceData['rating_cats'] = $pesFacilityHelper->getRating();

      // Gather variables for state patient experience
      $patientExperienceData['state_showed_respect'] = $pesStateHelper->getAverages('staff_showed_respect');
      $patientExperienceData['state_immediate_treatment'] = $pesStateHelper->getAverages('treatment_right_away');
      $patientExperienceData['state_ability_to_deal'] = $pesStateHelper->getAverages('ability_to_deal');
      $patientExperienceData['state_extent_helped'] = $pesStateHelper->getAverages('extent_helped');
      $patientExperienceData['state_info_on_services'] = $pesStateHelper->getAverages('info_on_services');
      $patientExperienceData['state_talked_including_family'] = $pesStateHelper->getAverages('talked_including_family');
      $patientExperienceData['state_rating_cats'] = $pesStateHelper->getRating();

      $patientExperienceData['pes_count'] = $countPes;
      $patientExperienceData['state_abbrev'] = $stateAbbrev;
      $patientExperienceData['state_pes_count'] = $stateCount;
    }
    $patientExperience = [
      '#theme' => 'patient_experience',
      '#data' => $patientExperienceData,
    ];
    $patientFeedback = [
      '#theme' => 'patient_feedback',
      '#data' => $patientFeedbackData,
    ];
    $patientReviewsData = [
      'patient_experience' => $patientExperience,
      'patient_feedback' => $patientFeedback,
      'salesforce_id' => $salesforceId,
      'date_submitted' => $dateSubmitted,
      'pes_count' => $countPes,
    ];
    $build['patient_reviews'] = [
      '#theme' => 'patient_reviews',
      '#data' => $patientReviewsData,
      '#cache' => array(
        'tags' => ['pes_list', 'facility_entity_list'],
        'contexts' => ['url'],
      ),
    ];

    return $build;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheTags() {
    return Cache::mergeTags(
      parent::getCacheTags(), [
        'pes_list',
        'facility_entity_list',
      ]
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts()  {
    return Cache::mergeContexts(parent::getCacheContexts(), [
      'url'
    ]);
  }
}
