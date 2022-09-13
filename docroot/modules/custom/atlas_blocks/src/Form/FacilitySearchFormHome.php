<?php

namespace Drupal\atlas_blocks\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Render\Markup;
use Drupal\Core\Url;

/**
 * Form controller for the facility search by location form.
 */
class FacilitySearchFormHome extends FacilitySearchForm {

  public function getFormId() {
    return 'facility_location_search_form_home';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $form = parent::buildForm($form, $form_state);
    // Reorder the initial form.
    $home_form['location'] = $form['location'];
    $home_form['distance'] = $form['distance'];
    $home_form['distance']['#suffix'] = '</span><span class="miles">miles<span></div>';
    // Get the insurance options.
    $insurance_accepted = \Drupal::service('entity_type.manager')
      ->getStorage('taxonomy_term')
      ->loadTree('private_insurance_accepted');
    $insurance_options = [];
    foreach ($insurance_accepted as $insurance) {
      $insurance_options[$insurance->tid] = $insurance->name;
    }
    // Insurance field note.
    $tooltip_message = 'Call your health plan to make sure the facility you select is currently in
      network and understand your coverage options. Information on this website is reported by the
      facility and does not guarantee coverage.';
    $infodot = '<a class="infodot" data-toggle="tooltip" data-html="true" title data-original-title="'
      . $tooltip_message
      . '"><i class="fa fa-info-circle" aria-hidden="true"></i></a>';
    // Insurance fields.
    $home_form['insurance'] = [
      '#type' => 'select',
      '#options' => $insurance_options,
      '#empty_option' => $this->t('Insurance (Optional)'),
      '#prefix' => '<div class="insurance">',
      '#suffix' => Markup::create('<div class="text-left">A note on insurance '.  $infodot . '</div></div><span class="or">or</span>'),
    ];

    // Add the remaining fields.
    $home_form['container'] = array(
      '#type' => 'container',
      '#attributes' => array(
        'class' => array(
          'facility-location-search-form-home-nowrap-container',
        ),
      ),
    );

    $home_form['container']['name'] = $form['name'];
    $home_form['container']['submit'] = $form['submit'];
    return $home_form;
  }

  public function getQueryString($form, $form_state) {
    $query =  parent::getQueryString($form, $form_state);

    // Enable the Quality Data Provided (Attested) filter by default,
    // Except when the facility name filter is provided.
    if (!isset($query['name'])) {
      $query['f'][] = 'at:1';
    }

    $insurance = $form_state->getValue('insurance');
    \Drupal::logger('boogie')->alert($insurance);

    if ( $insurance) {
      $query_items['f'][] = [
        'pi:' . $insurance,
      ];
    }

    return $query;
  }

}
