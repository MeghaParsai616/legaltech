<?php

namespace Drupal\create_facility_entity\Entity;

use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\Core\Entity\EditorialContentEntityBase;
use Drupal\Core\Entity\RevisionableInterface;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityPublishedTrait;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\user\UserInterface;

/**
 * Defines the Facility entity entity.
 *
 * @ingroup create_facility_entity
 *
 * @ContentEntityType(
 *   id = "facility_entity",
 *   label = @Translation("Facility entity"),
 *   handlers = {
 *     "storage" = "Drupal\create_facility_entity\FacilityEntityStorage",
 *     "view_builder" = "Drupal\Core\Entity\EntityViewBuilder",
 *     "list_builder" = "Drupal\create_facility_entity\FacilityEntityListBuilder",
 *     "views_data" = "Drupal\create_facility_entity\Entity\FacilityEntityViewsData",
 *
 *     "form" = {
 *       "default" = "Drupal\create_facility_entity\Form\FacilityEntityForm",
 *       "add" = "Drupal\create_facility_entity\Form\FacilityEntityForm",
 *       "edit" = "Drupal\create_facility_entity\Form\FacilityEntityForm",
 *       "delete" = "Drupal\create_facility_entity\Form\FacilityEntityDeleteForm",
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\create_facility_entity\FacilityEntityHtmlRouteProvider",
 *     },
 *     "access" = "Drupal\create_facility_entity\FacilityEntityAccessControlHandler",
 *   },
 *   base_table = "facility_entity",
 *   revision_table = "facility_entity_revision",
 *   revision_data_table = "facility_entity_field_revision",
 *   translatable = FALSE,
 *   admin_permission = "administer facility entity entities",
 *   entity_keys = {
 *     "id" = "id",
 *     "revision" = "vid",
 *     "label" = "name",
 *     "uuid" = "uuid",
 *     "uid" = "user_id",
 *     "langcode" = "langcode",
 *     "published" = "status",
 *   },
 *   revision_metadata_keys = {
 *     "revision_user" = "revision_user",
 *     "revision_created" = "revision_created",
 *     "revision_log_message" = "revision_log_message",
 *   },
 *   links = {
 *     "canonical" = "/facility/{facility_entity}",
 *     "add-form" = "/admin/structure/facility_entity/add",
 *     "edit-form" = "/admin/structure/facility_entity/{facility_entity}/edit",
 *     "delete-form" = "/admin/structure/facility_entity/{facility_entity}/delete",
 *     "version-history" = "/admin/structure/facility_entity/{facility_entity}/revisions",
 *     "revision" = "/admin/structure/facility_entity/{facility_entity}/revisions/{facility_entity_revision}/view",
 *     "revision_revert" = "/admin/structure/facility_entity/{facility_entity}/revisions/{facility_entity_revision}/revert",
 *     "revision_delete" = "/admin/structure/facility_entity/{facility_entity}/revisions/{facility_entity_revision}/delete",
 *     "collection" = "/admin/structure/facility_entity",
 *   },
 *   field_ui_base_route = "facility_entity.settings"
 * )
 */
class FacilityEntity extends EditorialContentEntityBase implements FacilityEntityInterface {

  use EntityChangedTrait;
  use EntityPublishedTrait;

  /**
   * {@inheritdoc}
   */
  public static function preCreate(EntityStorageInterface $storage_controller, array &$values) {
    parent::preCreate($storage_controller, $values);
    $values += [
      'user_id' => \Drupal::currentUser()->id(),
    ];
  }

  /**
   * {@inheritdoc}
   */
  protected function urlRouteParameters($rel) {
    $uri_route_parameters = parent::urlRouteParameters($rel);

    if ($rel === 'revision_revert' && $this instanceof RevisionableInterface) {
      $uri_route_parameters[$this->getEntityTypeId() . '_revision'] = $this->getRevisionId();
    }
    elseif ($rel === 'revision_delete' && $this instanceof RevisionableInterface) {
      $uri_route_parameters[$this->getEntityTypeId() . '_revision'] = $this->getRevisionId();
    }

    return $uri_route_parameters;
  }

  /**
   * {@inheritdoc}
   */
  public function preSave(EntityStorageInterface $storage) {
    parent::preSave($storage);

    // If no revision author has been set explicitly,
    // make the facility_entity owner the revision author.
    if (!$this->getRevisionUser()) {
      $this->setRevisionUserId($this->getOwnerId());
    }
  }

  /**
   * {@inheritdoc}
   */
  public function getName() {
    return $this->get('name')->value;
  }

  /**
   * {@inheritdoc}
   */
  public function setName($name) {
    $this->set('name', $name);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getCreatedTime() {
    return $this->get('created')->value;
  }

  /**
   * {@inheritdoc}
   */
  public function setCreatedTime($timestamp) {
    $this->set('created', $timestamp);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getOwner() {
    return $this->get('user_id')->entity;
  }

  /**
   * {@inheritdoc}
   */
  public function getOwnerId() {
    return $this->get('user_id')->target_id;
  }

  /**
   * {@inheritdoc}
   */
  public function setOwnerId($uid) {
    $this->set('user_id', $uid);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function setOwner(UserInterface $account) {
    $this->set('user_id', $account->id());
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type) {
    $fields = parent::baseFieldDefinitions($entity_type);

    // Add the published field.
    $fields += static::publishedBaseFieldDefinitions($entity_type);

    $fields['user_id'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Authored by'))
      ->setDescription(t('The user ID of author of the Facility entity entity.'))
      ->setRevisionable(TRUE)
      ->setSetting('target_type', 'user')
      ->setSetting('handler', 'default')
      ->setDisplayOptions('view', [
        'label' => 'hidden',
        'type' => 'author',
        'weight' => 0,
      ])
      ->setDisplayOptions('form', [
        'type' => 'entity_reference_autocomplete',
        'weight' => 5,
        'settings' => [
          'match_operator' => 'CONTAINS',
          'size' => '60',
          'autocomplete_type' => 'tags',
          'placeholder' => '',
        ],
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['name'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Name'))
      ->setDescription(t('The name of the Facility entity entity.'))
      ->setRevisionable(TRUE)
      ->setSettings([
        'max_length' => 120,
        'text_processing' => 0,
      ])
      ->setDefaultValue('')
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'string',
        'weight' => -4,
      ])
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => -4,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE)
      ->setRequired(TRUE);

    $fields['status']->setDescription(t('A boolean indicating whether the Facility entity is published.'))
      ->setDisplayOptions('form', [
        'type' => 'boolean_checkbox',
        'weight' => -3,
      ]);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Created'))
      ->setDescription(t('The time that the entity was created.'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'))
      ->setDescription(t('The time that the entity was last edited.'));

    // code for facility_address field

    $fields['facility_address'] = BaseFieldDefinition::create('address')
    ->setLabel(t('Facility Address'))
    ->setDescription(t('Address of the treatment facility'))
    ->setRevisionable(TRUE)
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'address_default',
      'weight' => 1,
    ))
    ->setDisplayOptions('form', array(
      'type' => 'address_default',
      'weight' => 1,
    ))
    ->setSettings(array(
      'fields' => array(
        'givenName' => FALSE,
        'additionalName' => FALSE,
        'familyName' => FALSE,
        'organization' => FALSE,
        'addressLine1' => 'addressLine1',
        'addressLine2' => 'addressLine2',
        'locality' => 'locality',
        'dependentLocality' => 'dependentLocality',
        'administrativeArea' => 'administrativeArea',
        'postalCode' => 'postalCode',
        'sortingCode' => 'sortingCode'
      ),
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for facility_state field

    $fields['facility_state'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('State'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'state' => 'state'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(1);

    // code for attested field

    $fields['attested'] = BaseFieldDefinition::create('boolean')
    ->setLabel(t('Attested'))
    ->setDescription(t('Responses attested by facility'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'boolean',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for facility_phone field

    $fields['facility_phone'] = BaseFieldDefinition::create('telephone')
    ->setLabel(t('Facility phone number'))
    ->setDescription(t('Facility phone number'))
    ->setRevisionable(TRUE)
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'basic_string',
      'weight' => 2,
    ])
    ->setDisplayOptions('form', array(
      'type' => 'telephone_default',
      'weight' => 1,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setRequired(FALSE);

    // code for facility_hours_op field

    $fields['facility_hours_op'] = BaseFieldDefinition::create('string_long')
    ->setLabel(t('Facility Hours Outpatient'))
    ->setDescription(t('Facility Hours Outpatient'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'string',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for facility_hours_ip field

    $fields['facility_hours_ip'] = BaseFieldDefinition::create('string_long')
    ->setLabel(t('Facility Hours Inpatient/Residential'))
    ->setDescription(t('Facility Hours Inpatient/Residential'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'string',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for facility_mission field

    $fields['facility_mission'] = BaseFieldDefinition::create('string_long')
    ->setLabel(t('Mission'))
    ->setDescription(t('Mission statement'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'string',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for case_id field

    $fields['case_id'] = BaseFieldDefinition::create('integer')
    ->setLabel(t('Case ID'))
    ->setDescription(t('Case ID'))
    ->setRevisionable(TRUE)
    ->setDefaultValue(0)
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'integer',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'integer',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    $fields['salesforce_id'] = BaseFieldDefinition::create('string')
    ->setLabel(t('Salesforce ID'))
    ->setDescription(t('Salesforce ID'))
    ->setRevisionable(TRUE)
    ->setDefaultValue(0)
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'string',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    $fields['case_id_pes'] = BaseFieldDefinition::create('integer')
    ->setLabel(t('PES Case ID'))
    ->setDescription(t('PES Case ID'))
    ->setRevisionable(TRUE)
    ->setDefaultValue(0)
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'integer',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'integer',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for survey_date field
    $fields['survey_date'] = BaseFieldDefinition::create('datetime')
    ->setLabel(t('Survey Date'))
    ->setDescription(t('Date survey concluded'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'datetime_type' => 'date'
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'datetime_default',
      'settings' => [
        'format_type' => 'short',
      ],
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'datetime',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);


    // code for facility_email field

    $fields['facility_email'] = BaseFieldDefinition::create('email')
    ->setLabel(t('Facility Email'))
    ->setDescription(t('Email address for the facility'))
    ->setRevisionable(TRUE)
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'basic_string',
      'weight' => 2,
    ])
    ->setDisplayOptions('form', array(
      'type' => 'email_default',
      'weight' => 1,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setRequired(FALSE);

    // code for facility_webpage field

    $fields['facility_webpage'] = BaseFieldDefinition::create('uri')
    ->setLabel(t('Webpage'))
    ->setDescription(t('Webpage URL'))
    ->setRevisionable(TRUE)
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'uri_link',
      'weight' => 2,
    ])
    ->setDisplayOptions('form', array(
      'type' => 'uri',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setRequired(FALSE);

    // code for facility_parent_organization field

    $fields['facility_parent_organization'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Parent Organization'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'parent_organization' => 'parent_organization'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(1);

    // code for new facility_parent_org field

    $fields['facility_parent_org'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Parent Org (new)'))
      ->setSetting('target_type', 'taxonomy_term')
      ->setSetting('handler', 'default:taxonomy_term')
      ->setSetting('handler_settings',
        array(
          'target_bundles' => array(
            'parent_org' => 'parent_org'
          )))
      ->setDisplayOptions('view', array(
        'label' => 'hidden',
        'type' => 'entity_reference_label',
        'weight' => 2,
      ))
      ->setDisplayOptions('form', array(
        'label' => 'above',
        'type' => 'entity_reference_autocomplete',
        'weight' => 2,
      ))
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE)
      ->setRequired(FALSE)
      ->setCardinality(1);

    // code for accreditation_fac field

    $fields['accreditation_fac'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Accreditation Fac'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'accreditation_fac' => 'accreditation_fac'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for accreditation_ip field

    $fields['accreditation_ip'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Accreditation IP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'accreditation_ip' => 'accreditation_ip'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for accreditation_res field

    $fields['accreditation_res'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Accreditation Res'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'accreditation_res' => 'accreditation_res'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for accreditation_op field

    $fields['accreditation_op'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Accreditation OP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'accreditation_op' => 'accreditation_op'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for substance_focus field

    $fields['substance_focus'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Substance Focus'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'substance_focus' => 'substance_focus'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for tobacco_policy field

    $fields['tobacco_policy'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Tobacco Policy'))
    ->setDescription(t('Tobacco Policy'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Not permitted',  2 => 'Permitted in designated area(s)',  3 => 'Permitted without restriction',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for treatment_type field

    $fields['treatment_type'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Treatment Type'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'treatment_type' => 'treatment_type'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for age_specific_programming field

    $fields['age_specific_programming'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Age-Specific Programming'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'age_specific_programming' => 'age_specific_programming'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for special_groups_served field

    $fields['special_groups_served'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Special Groups Served'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'special_groups_served' => 'special_groups_served'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for lgbtq_welcoming field

    $fields['lgbtq_welcoming'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('LGBTQ Welcoming'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'lgbtq_welcoming' => 'lgbtq_welcoming'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for other_languages_spoken field

    $fields['other_languages_spoken'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Other Languages Spoken'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'other_languages_spoken' => 'other_languages_spoken'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for payment_options_full field

    $fields['payment_options_full'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Payment Options Full'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'payment_options_full' => 'payment_options_full'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for private_insurance_accepted field

    $fields['private_insurance_accepted'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Private Insurance Accepted'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'private_insurance_accepted' => 'private_insurance_accepted'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for offers_sliding_fee_scale field

    $fields['offers_sliding_fee_scale'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers Sliding Fee Scale'))
    ->setDescription(t('Offers Sliding Fee Scale'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_same_day_appointments field

    $fields['offers_same_day_appointments'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers same-day or walk-in appointments'))
    ->setDescription(t('Offers same-day or walk-in appointments'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for helps_if_no_beds field

    $fields['helps_if_no_beds'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Helps patients in other ways if residential beds are not available'))
    ->setDescription(t('Helps patients in other ways if residential beds are not available'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for no_beds_interim_services field

    $fields['no_beds_interim_services'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('No beds interim services'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'no_beds_interim_services' => 'no_beds_interim_services'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for examines_six_factors_intake field

    $fields['examines_six_factors_intake'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Examines all of the 6 critical factors during the intake process to develop the patient’s treatment plan'))
    ->setDescription(t('Examines all of the 6 critical factors during the intake process to develop the patient’s treatment plan'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for intake_asam_measures field

    $fields['intake_asam_measures'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Intake ASAM measures'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'intake_asam_measures' => 'intake_asam_measures'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for meds_for_oud field

    $fields['meds_for_oud'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Meds for OUD'))
    ->setDescription(t('Meds for OUD'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for methadone field

    $fields['methadone'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Methadone'))
    ->setDescription(t('Methadone'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for buprenorphine_w_naloxone field

    $fields['buprenorphine_w_naloxone'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Buprenorphine w naloxone'))
    ->setDescription(t('Buprenorphine w naloxone'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for buprenorphine_w_out_naloxone field

    $fields['buprenorphine_w_out_naloxone'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Buprenorphine w/out naloxone'))
    ->setDescription(t('Buprenorphine w/out naloxone'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for buprenorphine_injection field

    $fields['buprenorphine_injection'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Buprenorphine injection'))
    ->setDescription(t('Buprenorphine injection'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for buprenorphine_implant field

    $fields['buprenorphine_implant'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Buprenorphine implant'))
    ->setDescription(t('Buprenorphine implant'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for buprenorphine_any_form field

    $fields['buprenorphine_any_form'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Buprenorphine any form'))
    ->setDescription(t('Buprenorphine any form'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for oral_naltrexone_oud field

    $fields['oral_naltrexone_oud'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Oral Naltrexone for OUD'))
    ->setDescription(t('Oral Naltrexone for OUD'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for injectable_naltrexone_oud field

    $fields['injectable_naltrexone_oud'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Injectable Naltrexone for OUD'))
    ->setDescription(t('Injectable Naltrexone for OUD'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for naltrexone_any_form field

    $fields['naltrexone_any_form'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Naltrexone any form'))
    ->setDescription(t('Naltrexone any form'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for naloxone_available_onsite field

    $fields['naloxone_available_onsite'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Naloxone available onsite'))
    ->setDescription(t('Naloxone available onsite'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for naloxone_training_offered field

    $fields['naloxone_training_offered'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Naloxone training offered'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'naloxone_training_offered' => 'naloxone_training_offered'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for meds_for_aud field

    $fields['meds_for_aud'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Meds for AUD'))
    ->setDescription(t('Meds for AUD'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for acamprosate field

    $fields['acamprosate'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Acamprosate'))
    ->setDescription(t('Acamprosate'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for oral_naltrexone_aud field

    $fields['oral_naltrexone_aud'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Oral Naltrexone for AUD'))
    ->setDescription(t('Oral Naltrexone for AUD'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for injectable_naltrexone_aud field

    $fields['injectable_naltrexone_aud'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Injectable Naltrexone for AUD'))
    ->setDescription(t('Injectable Naltrexone for AUD'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for disulfiram field

    $fields['disulfiram'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Disulfiram'))
    ->setDescription(t('Disulfiram'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'Not Offered',  1 => 'Onsite',  2 => 'Different Location',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_behavioral_therapy field

    $fields['offers_behavioral_therapy'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers behavioral therapy that has been shown to help people with addiction'))
    ->setDescription(t('Offers behavioral therapy that has been shown to help people with addiction'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for behavioral_therapies_fac field

    $fields['behavioral_therapies_fac'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Behavioral therapies_fac'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'behavioral_therapies_fac' => 'behavioral_therapies_fac'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for behavioral_therapies_ip field

    $fields['behavioral_therapies_ip'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Behavioral therapies_IP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'behavioral_therapies_ip' => 'behavioral_therapies_ip'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for behavioral_therapies_res field

    $fields['behavioral_therapies_res'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Behavioral therapies_RES'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'behavioral_therapies_res' => 'behavioral_therapies_res'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for behavioral_therapies_op field

    $fields['behavioral_therapies_op'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Behavioral therapies_OP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'behavioral_therapies_op' => 'behavioral_therapies_op'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for track_asam_measures_fac field

    $fields['track_asam_measures_fac'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Track ASAM measures_fac'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'track_asam_measures_fac' => 'track_asam_measures_fac'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for track_asam_measures_ip field

    $fields['track_asam_measures_ip'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Track ASAM measures_IP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'track_asam_measures_ip' => 'track_asam_measures_ip'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for track_asam_measures_res field

    $fields['track_asam_measures_res'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Track ASAM measures_RES'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'track_asam_measures_res' => 'track_asam_measures_res'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for track_asam_measures_op field

    $fields['track_asam_measures_op'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Track ASAM measures_OP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'track_asam_measures_op' => 'track_asam_measures_op'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for mh_staffing_fac field

    $fields['mh_staffing_fac'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('MH staffing_fac'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'mh_staffing_fac' => 'mh_staffing_fac'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for mh_staffing_ip field

    $fields['mh_staffing_ip'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('MH staffing_IP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'mh_staffing_ip' => 'mh_staffing_ip'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for mh_staffing_res field

    $fields['mh_staffing_res'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('MH staffing_RES'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'mh_staffing_res' => 'mh_staffing_res'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for mh_staffing_op field

    $fields['mh_staffing_op'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('MH staffing_OP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'mh_staffing_op' => 'mh_staffing_op'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for behavioral_therapy_at_loc field

    $fields['behavioral_therapy_at_loc'] = BaseFieldDefinition::create('boolean')
    ->setLabel(t('Answered behavioral therapy questions at LoC level'))
    ->setDescription(t('Answered behavioral therapy questions at LoC level'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'boolean',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for individual_counseling_fac field

    $fields['individual_counseling_fac'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers individual counseling_fac'))
    ->setDescription(t('Offers individual counseling_fac'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for individual_counseling_ip field

    $fields['individual_counseling_ip'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers individual counseling_IP'))
    ->setDescription(t('Offers individual counseling_IP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for individual_counseling_res field

    $fields['individual_counseling_res'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers individual counseling_RES'))
    ->setDescription(t('Offers individual counseling_RES'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for individual_counseling_op field

    $fields['individual_counseling_op'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers individual counseling_OP'))
    ->setDescription(t('Offers individual counseling_OP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for tracking_questions_at_loc field

    $fields['tracking_questions_at_loc'] = BaseFieldDefinition::create('boolean')
    ->setLabel(t('Answered tracking questions at LoC level'))
    ->setDescription(t('Answered tracking questions at LoC level'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'boolean',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for tracks_six_factors_fac field

    $fields['tracks_six_factors_fac'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Tracks patient progress over time on all 6 critical factors_fac'))
    ->setDescription(t('Tracks patient progress over time on all 6 critical factors_fac'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for lab_tests_track_progress_fac field

    $fields['lab_tests_track_progress_fac'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Uses lab tests to track patient progress_fac'))
    ->setDescription(t('Uses lab tests to track patient progress_fac'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for tracks_six_factors_ip field

    $fields['tracks_six_factors_ip'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Tracks patient progress over time on all 6 critical factors_IP'))
    ->setDescription(t('Tracks patient progress over time on all 6 critical factors_IP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for lab_tests_track_progress_ip field

    $fields['lab_tests_track_progress_ip'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Uses lab tests to track patient progress_IP'))
    ->setDescription(t('Uses lab tests to track patient progress_IP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for tracks_six_factors_res field

    $fields['tracks_six_factors_res'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Tracks patient progress over time on all 6 critical factors_RES'))
    ->setDescription(t('Tracks patient progress over time on all 6 critical factors_RES'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for lab_tests_track_progress_res field

    $fields['lab_tests_track_progress_res'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Uses lab tests to track patient progress_RES'))
    ->setDescription(t('Uses lab tests to track patient progress_RES'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for tracks_six_factors_op field

    $fields['tracks_six_factors_op'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Tracks patient progress over time on all 6 critical factors_OP'))
    ->setDescription(t('Tracks patient progress over time on all 6 critical factors_OP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for lab_tests_track_progress_op field

    $fields['lab_tests_track_progress_op'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Uses lab tests to track patient progress_OP'))
    ->setDescription(t('Uses lab tests to track patient progress_OP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for uses_ehr field

    $fields['uses_ehr'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Uses an Electronic Health Record (EHR)'))
    ->setDescription(t('Uses an Electronic Health Record (EHR)'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for mental_health_questions_at_loc field

    $fields['mental_health_questions_at_loc'] = BaseFieldDefinition::create('boolean')
    ->setLabel(t('Answered mental health questions at LoC level'))
    ->setDescription(t('Answered mental health questions at LoC level'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'boolean',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_mh_care_fac field

    $fields['offers_mh_care_fac'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers MH care_fac'))
    ->setDescription(t('Offers MH care_fac'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for meds_offered_for_mh_fac field

    $fields['meds_offered_for_mh_fac'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Meds offered for MH_fac'))
    ->setDescription(t('Meds offered for MH_fac'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_mh_care_ip field

    $fields['offers_mh_care_ip'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers MH care_IP'))
    ->setDescription(t('Offers MH care_IP'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for meds_offered_for_mh_ip field

    $fields['meds_offered_for_mh_ip'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Meds offered for MH_IP'))
    ->setDescription(t('Meds offered for MH_IP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_mh_care_res field

    $fields['offers_mh_care_res'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers MH care_RES'))
    ->setDescription(t('Offers MH care_RES'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for meds_offered_for_mh_res field

    $fields['meds_offered_for_mh_res'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Meds offered for MH_RES'))
    ->setDescription(t('Meds offered for MH_RES'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_mh_care_op field

    $fields['offers_mh_care_op'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers MH care_OP'))
    ->setDescription(t('Offers MH care_OP'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for meds_offered_for_mh_op field

    $fields['meds_offered_for_mh_op'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Meds offered for MH_OP'))
    ->setDescription(t('Meds offered for MH_OP'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for ph_questions_at_loc field

    $fields['ph_questions_at_loc'] = BaseFieldDefinition::create('boolean')
    ->setLabel(t('Answered primary health questions at LoC level'))
    ->setDescription(t('Answered primary health questions at LoC level'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue('')
    ->setDisplayOptions('view', [
      'label' => 'hidden',
      'type' => 'boolean',
      'weight' => 1,
    ])
    ->setDisplayOptions('form', [
      'type' => 'string_textfield',
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_ph_care_fac field

    $fields['offers_ph_care_fac'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers PH care_fac'))
    ->setDescription(t('Offers PH care_fac'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_ph_care_ip field

    $fields['offers_ph_care_ip'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers PH care_IP'))
    ->setDescription(t('Offers PH care_IP'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_ph_care_res field

    $fields['offers_ph_care_res'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers PH care_RES'))
    ->setDescription(t('Offers PH care_RES'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for offers_ph_care_op field

    $fields['offers_ph_care_op'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers PH care_OP'))
    ->setDescription(t('Offers PH care_OP'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => 'Onsite',  2 => 'Different Location',  3 => 'Will Connect Patient with Care',  4 => 'Not Offered',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for recovery_support_services field

    $fields['recovery_support_services'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Offers recovery support services'))
    ->setDescription(t('Offers recovery support services'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => 'No',  1 => 'Yes',  -7 => 'Data Not Available',
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'list_default',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'options_select',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);

    // code for ph_staffing_fac field

    $fields['ph_staffing_fac'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('PH staffing_fac'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'ph_staffing_fac' => 'ph_staffing_fac'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for offers_testing_fac field

    $fields['offers_testing_fac'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Offers testing_fac'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'offers_testing_fac' => 'offers_testing_fac'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for ph_staffing_ip field

    $fields['ph_staffing_ip'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('PH staffing_IP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'ph_staffing_ip' => 'ph_staffing_ip'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for offers_testing_ip field

    $fields['offers_testing_ip'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Offers testing_IP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'offers_testing_ip' => 'offers_testing_ip'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for ph_staffing_res field

    $fields['ph_staffing_res'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('PH staffing_RES'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'ph_staffing_res' => 'ph_staffing_res'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for offers_testing_res field

    $fields['offers_testing_res'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Offers testing_RES'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'offers_testing_res' => 'offers_testing_res'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for ph_staffing_op field

    $fields['ph_staffing_op'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('PH staffing_OP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'ph_staffing_op' => 'ph_staffing_op'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for offers_testing_op field

    $fields['offers_testing_op'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Offers testing_OP'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'offers_testing_op' => 'offers_testing_op'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for support_services field

    $fields['support_services'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Support services'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'support_services' => 'support_services'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for payment_options field

    $fields['payment_options'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Payment Options'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'payment_options' => 'payment_options'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for facility_features field

    $fields['facility_features'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Facility Features'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'facility_features' => 'facility_features'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for coordinated_care_for_mental_and field

    $fields['coordinated_care_for_mental_and'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Coordinated Care for Mental and Physical Health'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'coordinated_care_for_mental_and' => 'coordinated_care_for_mental_and'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for medications_for_opioid_use_disor field

    $fields['medications_for_opioid_use_disor'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Medications for Opioid Use Disorder'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'medications_for_opioid_use_disor' => 'medications_for_opioid_use_disor'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);

    // code for medications_for_alcohol_use_diso field

    $fields['medications_for_alcohol_use_diso'] = BaseFieldDefinition::create('entity_reference')
    ->setLabel(t('Medications for Alcohol Use Disorder'))
    ->setSetting('target_type', 'taxonomy_term')
    ->setSetting('handler', 'default:taxonomy_term')
    ->setSetting('handler_settings',
        array(
      'target_bundles' => array(
       'medications_for_alcohol_use_diso' => 'medications_for_alcohol_use_diso'
      )))
    ->setDisplayOptions('view', array(
      'label' => 'hidden',
      'type' => 'entity_reference_label',
      'weight' => 2,
    ))
    ->setDisplayOptions('form', array(
      'label' => 'above',
      'type' => 'entity_reference_autocomplete',
      'weight' => 2,
    ))
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE)
    ->setCardinality(FieldStorageDefinitionInterface::CARDINALITY_UNLIMITED);


    return $fields;
  }

}
