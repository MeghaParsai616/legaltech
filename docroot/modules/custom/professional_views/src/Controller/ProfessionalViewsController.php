<?php

namespace Drupal\professional_views\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\professional_views\PesAverages;
use Drupal\professional_views\Facility;
use Drupal\professional_views\FacilityPes;
use Drupal\professional_views\StatePes;
use Drupal\professional_views\UserInformation;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\Controller\ControllerBase;

/**
 * Test Controllers
 */
Class ProfessionalViewsController extends ControllerBase {
  /**
   * @var \Drupal\professional_views\Facility
   * @var \Drupal\professional_views\FacilityPes
   * @var \Drupal\professional_views\StatePes
   * @var \Drupal\professional_views\PesAverages
   * @var \Drupal\professional_views\UserInformation
   */
  private $getFacility;
  private $getFacilityPes;
  private $getStatePes;
  private $pesAverages;
  private $userInformation;

  /**
   * ProfessionalViewsController constructor.
   *
   * @param \Drupal\professional_views\PesAverages $pesAverages
   */
  public function __construct(Facility $getFacility, FacilityPes $getFacilityPes, StatePes $getStatePes, PesAverages $pesAverages, UserInformation $userInformation) {
    $this->getFacility = $getFacility;
    $this->getFacilityPes = $getFacilityPes;
    $this->getStatePes = $getStatePes;
    $this->pesAverages = $pesAverages;
    $this->userInformation = $userInformation;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    $getFacility = $container->get('professional_views.get_facility');
    $getFacilityPes = $container->get('professional_views.get_facility_pes');
    $getStatePes = $container->get('professional_views.get_state_pes');
    $pesAverages = $container->get('professional_views.pes_averages');
    $userInformation = $container->get('professional_views.get_user_information');

    return new static($getFacility, $getFacilityPes, $getStatePes, $pesAverages, $userInformation);
  }

  /**
   * Professional views routes
   *
   * @return array
   */
  public function professionalFacility($type, $id) {
    // set fields for facility pes averages
    $pes_fields = [
      'staff_showed_respect' => 4,
      'treatment_right_away' => 4,
      'ability_to_deal' => 5,
      'extent_helped' => 4,
      'info_on_services' => 2,
      'talked_including_family' => 2
    ];
    if (!in_array($type, ['facility', 'payer', 'partner'])) {
      throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException();
    } else {
      $user = $this->userInformation->getUserInformation();
      /* Count some stuff */
      //attested facilities:
      $facs_storage = \Drupal::entityTypeManager()->getStorage('facility_entity');
      $attestedFacCount = $facs_storage->getQuery()
        ->condition('status', '1')
        ->condition('attested', '1')
        ->count()->execute();

      if ($type === 'facility') {
        if (!is_numeric($id)) {
          throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException();
        } else {
          $facility_entity = $this->getFacility->getFacilityEntity($id);

          $caseid = $facility_entity->get("case_id")->getString();
          $survey_date = $facility_entity->survey_date->date->format('m/d/Y');
          $map_display_options = EntityViewDisplay::collectRenderDisplay($facility_entity, 'default')->getComponent('field_facility_geofield');
          $map = $facility_entity->field_facility_geofield->view($map_display_options);
          $facility_state_tid = $facility_entity->get("facility_state")->getString();
          $term = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($facility_state_tid);
          $facility_state_name = $term->label();

          /* Last Updated Date of Facility */
          $facility_saved = date('m/d/Y', $facility_entity->changed->value);

          $stateAttestedFacCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $facility_state_tid)
            ->count()->execute();
          $medicaidCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $facility_state_tid)
            ->condition('payment_options', '2208')
            ->count()->execute();
          $payerDistribution[$facility_state_name]['medicaid'] = round(($medicaidCount/$stateAttestedFacCount)*100);
          $medicareCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $facility_state_tid)
            ->condition('payment_options', '2209')
            ->count()->execute();
          $payerDistribution[$facility_state_name]['medicare'] = round(($medicareCount/$stateAttestedFacCount)*100);
          $privateCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $facility_state_tid)
            ->condition('payment_options', '2210')
            ->count()->execute();
          $payerDistribution[$facility_state_name]['private'] = round(($privateCount/$stateAttestedFacCount)*100);
          $cashCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $facility_state_tid)
            ->condition('payment_options', '2206')
            ->count()->execute();
          $payerDistribution[$facility_state_name]['cash'] = round(($cashCount/$stateAttestedFacCount)*100);

          $pes_storage = \Drupal::entityTypeManager()->getStorage('pes');
          $facility_pes = $this->getFacilityPes->getFacilityPes($caseid);
          $state_pes = $this->getStatePes->getStatePes($facility_state_tid);
          $state_pes_info['state_pes_count'] = count($state_pes);

          $facsWithPES[$facility_state_name] = round(($state_pes_info['state_pes_count']/$stateAttestedFacCount)*100);

          if(!empty($facility_pes)){
            $latestDate = reset($facility_pes)->date_submitted->value;
            $facility_pes_info['date_submitted'] = date('m/d/Y', strtotime($latestDate));
          }else{
            $facility_pes_info['date_submitted'] = '01/31/2020';
          }

          $pes_facility_averages = $this->pesAverages->calculatePesAverages($pes_fields, $facility_pes);
          $pes_facility_rating = $this->pesAverages->calculatePesRating($facility_pes);
          $pes_state_averages[$facility_state_name] = $this->pesAverages->calculatePesAverages($pes_fields, $state_pes);
          $pes_state_rating[$facility_state_name] = $this->pesAverages->calculatePesRating($state_pes);


          $insuranceDistribution = NULL;
          $careDistribution = NULL;
        }
      } elseif ($type === 'payer') {
        foreach($user['payer_info']['private_insurance_states'] as $state => $tid) {
          $state_pes = $this->getStatePes->getStatePes($tid);
          $state_pes_info['state_pes_count'][$state] = count($state_pes);
          $pes_state_averages[$state] = $this->pesAverages->calculatePesAverages($pes_fields, $state_pes);
          $pes_state_rating[$state] = $this->pesAverages->calculatePesRating($state_pes);

          //payer distribution:
          $stateAttestedFacCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->count()->execute();
          $medicaidCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('payment_options', '2208')
            ->count()->execute();
          $payerDistribution[$state]['medicaid'] = round(($medicaidCount/$stateAttestedFacCount)*100);
          $medicareCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('payment_options', '2209')
            ->count()->execute();
          $payerDistribution[$state]['medicare'] = round(($medicareCount/$stateAttestedFacCount)*100);
          $privateCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('payment_options', '2210')
            ->count()->execute();
          $payerDistribution[$state]['private'] = round(($privateCount/$stateAttestedFacCount)*100);
          $cashCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('payment_options', '2206')
            ->count()->execute();
          $payerDistribution[$state]['cash'] = round(($cashCount/$stateAttestedFacCount)*100);

          //care distribution:
          $op_arr = ['1922','1923'];
          $outpatientCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('treatment_type', $op_arr, 'IN')
            ->count()->execute();
          $careDistribution[$state]['outpatient'] = round(($outpatientCount/$stateAttestedFacCount)*100);
          $inpatientCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('treatment_type', '1924')
            ->count()->execute();
          $careDistribution[$state]['inpatient'] = round(($inpatientCount/$stateAttestedFacCount)*100);
          $otpCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('treatment_type', '1926')
            ->count()->execute();
          $careDistribution[$state]['otp'] = round(($otpCount/$stateAttestedFacCount)*100);
          $residentialCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('treatment_type', '1925')
            ->count()->execute();
          $careDistribution[$state]['residential'] = round(($residentialCount/$stateAttestedFacCount)*100);

          $stateAllFacCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('facility_state', $tid)
            ->count()->execute();

          $relatedPESQuery = \Drupal::database()->query('SELECT facility_id from pes where
            status = :value1 AND pes_state = :value2', array(
              ':value1' => '1',
              ':value2' => $tid,
            )
          );
          $relatedPES = $relatedPESQuery->fetchAll();
          $pesCount = array();
          foreach ($relatedPES as $value) {
            array_push($pesCount, $value->facility_id);
          }
          $pesCount = count(array_unique($pesCount));
          $facsWithPES[$state] = round(($pesCount/$stateAllFacCount)*100);

          //the following should be for each state....
          $latestDate = reset($state_pes)->date_submitted->value;
          $state_pes_info['date_submitted'][$state] = date('m/d/Y', strtotime($latestDate));
        }

        /* Get Insurance Plan Distribution */
        $facPayerCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('private_insurance_accepted', $id)
          ->count()->execute();
        $insuranceDistribution = round(($facPayerCount/$attestedFacCount)*100);

        $facility_entity = NULL;
        $facility_pes = NULL;
        $survey_date = NULL;
        $map = NULL;
        $pes_facility_averages = NULL;
        $pes_facility_rating = NULL;
        $facility_pes_info = NULL;

      } elseif ($type === 'partner') {
        $state = key($user['partner_info']['partner_state']);
        $tid = $user['partner_info']['partner_state'][$state];
        $state_pes = $this->getStatePes->getStatePes($tid);
        $statePesCount = count($state_pes);
        $state_pes_info['state_pes_count'][$state] = $statePesCount;
        $pes_state_averages[$state] = $this->pesAverages->calculatePesAverages($pes_fields, $state_pes);
        $pes_state_rating[$state] = $this->pesAverages->calculatePesRating($state_pes);
        $latestDate = reset($state_pes)->date_submitted->value;
        $state_pes_info['date_submitted'] = date('m/d/Y', strtotime($latestDate));

        $stateAttestedFacCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->count()->execute();
        $medicaidCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('attested', '1')
            ->condition('facility_state', $tid)
            ->condition('payment_options', '2208')
            ->count()->execute();
        $payerDistribution[$state]['medicaid'] = round(($medicaidCount/$stateAttestedFacCount)*100);
        $medicareCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('facility_state', $tid)
          ->condition('payment_options', '2209')
          ->count()->execute();
        $payerDistribution[$state]['medicare'] = round(($medicareCount/$stateAttestedFacCount)*100);
        $privateCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('facility_state', $tid)
          ->condition('payment_options', '2210')
          ->count()->execute();
        $payerDistribution[$state]['private'] = round(($privateCount/$stateAttestedFacCount)*100);
        $cashCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('facility_state', $tid)
          ->condition('payment_options', '2206')
          ->count()->execute();
        $payerDistribution[$state]['cash'] = round(($cashCount/$stateAttestedFacCount)*100);

        //care distribution:
        $op_arr = ['1922','1923'];
        $outpatientCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('facility_state', $tid)
          ->condition('treatment_type', $op_arr, 'IN')
          ->count()->execute();
        $careDistribution[$state]['outpatient'] = round(($outpatientCount/$stateAttestedFacCount)*100);
        $inpatientCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('facility_state', $tid)
          ->condition('treatment_type', '1924')
          ->count()->execute();
        $careDistribution[$state]['inpatient'] = round(($inpatientCount/$stateAttestedFacCount)*100);
        $otpCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('facility_state', $tid)
          ->condition('treatment_type', '1926')
          ->count()->execute();
        $careDistribution[$state]['otp'] = round(($otpCount/$stateAttestedFacCount)*100);
        $residentialCount = $facs_storage->getQuery()
          ->condition('status', '1')
          ->condition('attested', '1')
          ->condition('facility_state', $tid)
          ->condition('treatment_type', '1925')
          ->count()->execute();
        $careDistribution[$state]['residential'] = round(($residentialCount/$stateAttestedFacCount)*100);

        $stateAllFacCount = $facs_storage->getQuery()
            ->condition('status', '1')
            ->condition('facility_state', $tid)
            ->count()->execute();

        $relatedPESQuery = \Drupal::database()->query('SELECT facility_id from pes where
          status = :value1 AND pes_state = :value2', array(
            ':value1' => '1',
            ':value2' => $tid,
          )
        );
        $relatedPES = $relatedPESQuery->fetchAll();
        $pesCount = array();
        foreach ($relatedPES as $value) {
          array_push($pesCount, $value->facility_id);
        }
        $pesCount = count(array_unique($pesCount));
        $facsWithPES[$state] = round(($pesCount/$stateAllFacCount)*100);

        $facility_entity = NULL;
        $facility_pes = NULL;
        $survey_date = NULL;
        $map = NULL;
        $pes_facility_averages = NULL;
        $pes_facility_rating = NULL;
        $facility_pes_info = NULL;
        $insuranceDistribution = NULL;
      }
    }

    return [
      '#theme' => 'professional_facility_template',
      '#user' => $user,
      '#user_type' => $type,
      '#facility' => $facility_entity,
      '#survey_date' => $survey_date,
      '#map' => $map,
      '#pes' => $facility_pes,
      '#pes_facility_averages' => $pes_facility_averages,
      '#pes_facility_rating' => $pes_facility_rating,
      '#pes_state_averages' => $pes_state_averages,
      '#pes_state_rating' => $pes_state_rating,
      '#pes_state_info' => $state_pes_info,
      '#facility_pes_info' => $facility_pes_info,
      '#insurance_distribution' => $insuranceDistribution,
      '#payer_distribution' => $payerDistribution,
      '#care_distribution' => $careDistribution,
      '#facility_pes_count' => $facsWithPES,
      '#cache' => [
        'keys' => ['professional-view'],
        'contexts' => [
          'url',
        ],
        'max-age' => Cache::PERMANENT,
        'tags' => ['professional-view'],
      ],
    ];
  }

  public function professionalPayer() {
    $user_information = $this->userInformation->getUserInformation();
    $current_user = \Drupal\user\Entity\User::load(\Drupal::currentUser()->id());
    $roles = (array)$current_user->getRoles();

    $test_var = $user_information['payer_manager']['private_insurance_name'] ?? '';

    return [
      '#theme' => 'professional_payer_template',
      '#current_user' => $current_user,
      '#roles' => $roles,
      '#user_information' => $user_information,
      '#test_var' => $test_var,
    ];
  }

   /**
   * Checks access for a specific request.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   *   Run access checks for this account.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function accessView($type, $id, AccountInterface $account) {
    $user = $this->userInformation->getUserInformation();

    if (in_array('administrator', $user['roles'])) {
      return AccessResult::allowed();
    }

    if ($type === 'facility') {
      return (in_array($id, $user['facility_manager']) || in_array($id, $user['facility_designee'])) ? AccessResult::allowed() : AccessResult::forbidden();
    } elseif ($type === 'payer') {
      return $id == $user['payer_info']['private_insurance_tid'] ? AccessResult::allowed() : AccessResult::forbidden();
    } elseif ($type === 'partner') {
      return $id == $user['partner_info']['partner_tid'] ? AccessResult::allowed() : AccessResult::forbidden();
    } else {
      return AccessResult::forbidden();
    }

  }

}
