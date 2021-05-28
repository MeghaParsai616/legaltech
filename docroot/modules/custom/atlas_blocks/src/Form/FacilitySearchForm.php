<?php

namespace Drupal\atlas_blocks\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

/**
 * Form controller for the facility search by location form.
 */
class FacilitySearchForm extends FormBase {

  public function getFormId() {
    return 'facility_location_search_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $query_string = \Drupal::request()->query->all();
    $distance = $query_string['latlon']['from'] ?? '8.04';
    $location = $query_string['latlon']['value'] ?? '';
    $distance_options = [
      '-' => '-',
      '4.82' => '3',
      '8.04' => '5',
      '16.09' => '10',
      '40.23' => '25',
      '80.47' => '50',
      '160.934' => '100',
      '321.869' => '200',
    ];
    $form['distance'] = [
      '#type' => 'select',
      '#options' => $distance_options,
      '#default_value' => $distance,
      '#prefix' => '<div class="distance"><span>Within</span><span id="distanceastext">',
      '#suffix' => '</span><span>miles of<span></div>',
    ];
    $form['location'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Location'),
      '#placeholder' => $this->t('Address, ZIP, City, or State'),
      '#default_value' => $location,
    ];
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Search'),
    ];
    // Disable cache.
    $form['#cache'] = ['max-age' => 0];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $values = $form_state->getValues();
    $distance = $values['distance'] ?? '-';
    $location = $values['location'] ?? '';
    $route_name = \Drupal::routeMatch()->getRouteName();
    $query_string = array_merge(\Drupal::request()->query->all(), [
      'latlon' => [
        'distance' => [
          'from' => $distance,
        ],
        'value' => $location
      ],
    ]);
    $url = Url::fromRoute($route_name, [], [
      'query' => $query_string,
    ]);
    $form_state->setRedirectUrl($url);
  }

  public function getCacheMaxAge() {
    return 0;
  }

}
