<?php

namespace Drupal\create_pes_entity\Controller;

use Drupal\professional_views\UserInformation;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Controller\ControllerBase;

/**
 * Patient Experience Survey Controller.
 */
Class PatientExperienceSurveyController extends ControllerBase {
  /**
   * @var \Drupal\professional_views\UserInformation
   */
  protected $userInformation;

  /**
   * ProfessionalViewsController constructor.
   *
   * @param \Drupal\professional_views\PesAverages $pesAverages
   */
  public function __construct(UserInformation $userInformation, $block_manager) {
    $this->userInformation = $userInformation;
    $this->blockManager = $block_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('professional_views.get_user_information'),
      $container->get('plugin.manager.block'),
    );
  }

  /**
   * Professional views routes
   *
   * @return array
   */
  public function index() {
    \Drupal::service('page_cache_kill_switch')->trigger();
    $build['pes_block'] = $this->blockManager->createInstance('patient_experience_survey_block')->build();
    $build['#cache'] = ['max-age' => 0];
    return $build;
  }

}
