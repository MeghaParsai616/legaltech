<?php

namespace Drupal\atlas_blocks\Form;

use Drupal\Component\Utility\Html;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

/**
 * Form controller for the facility search by location form.
 */
class FacilitySearchForm extends FormBase {

  const DISTANCE_OPTIONS = [
    '-' => '-',
    '4.82' => '3',
    '8.04' => '5',
    '16.09' => '10',
    '40.23' => '25',
    '80.47' => '50',
    '160.934' => '100',
    '321.869' => '200',
  ];

  public function getFormId() {
    return 'facility_location_search_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $query_string = \Drupal::request()->query->all();
    $distance = $query_string['latlon']['distance']['from'] ?? '8.04';
    $location = $query_string['latlon']['value'] ?? '';
    $name = $query_string['name'] ?? '';
    $form['distance'] = [
      '#type' => 'select',
      '#options' => self::DISTANCE_OPTIONS,
      '#default_value' => $distance,
      '#prefix' => '<div class="distance"><span class="within">Within</span><span id="distanceastext">',
      '#suffix' => '</span><span>miles of<span></div>',
    ];
    $form['location'] = [
      '#type' => 'textfield',
      '#title' => '',
      '#placeholder' => $this->t('Address, ZIP, City, or State'),
      '#default_value' => $location,
    ];
    $form['or'] = [
      '#markup' => '<div>or</div>',
    ];
    $form['name'] = [
      '#type' => 'textfield',
      '#title' => '',
      '#placeholder' => $this->t('Facility Name'),
      '#default_value' => $name,
      '#autocomplete_route_name' => 'atlas_blocks.facility_name_autocomplete',
    ];
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Search'),
    ];
    // Disable cache.
    $form['#cache'] = ['max-age' => 0];

    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state) {
    $route_name = "view.facility_search_view.page_1";
    $query_string = $this->getQueryString($form, $form_state);
    $url = Url::fromRoute($route_name, [], [
      'query' => $query_string,
    ]);
    $form_state->setRedirectUrl($url);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $route_name = "view.facility_search_view.page_1";
    $query_string = $this->getQueryString($form, $form_state);
    $url = Url::fromRoute($route_name, [], [
      'query' => $query_string,
    ]);
    $form_state->setRedirectUrl($url);
  }

  public function getQueryString($form, $form_state) {
    $query_items = [];
    $values = $form_state->getValues();
    $distance = $values['distance'] ?? '-';
    $location = $values['location'] ?? '';
    $name = $values['name'] ?? '';
    $insurance = $values['insurance'] ?? '';
    $query = \Drupal::request()->query->all();

    unset($query['latlon']);
    if ($location) {
      $query_items['latlon'] = [
        'distance' => [
          'from' => $distance,
        ],
        'value' => $location
      ];
    }

    unset($query['name']);
    if ($name) {
      $query_items['name'] = ($name);
    }

    if ($insurance) {
      $query_items['f'] = [
        'pi:' . $insurance,
      ];
    }

    // Remove the Attested filter when the name filter is provided.
    if (isset($query_items['name']) && isset($query['f'])) {
      foreach ($query['f'] as $key => $item) {
        if ($item == 'at:1') {
          unset($query['f'][$key]);
        }
      }
    }

    // Add query items to the current request.
    return array_merge($query, $query_items);
  }

  public function clean($text) {
    $s = Html::escape($text);
    $s = str_replace("'", ' ', $s);
    $s = preg_replace('/[\/\-]/', ' ', $s);
    $s = preg_replace('/[^A-Za-z0-9\s]/', '', $s);
    return $s;
  }

  public function getCacheMaxAge() {
    return 0;
  }

}

