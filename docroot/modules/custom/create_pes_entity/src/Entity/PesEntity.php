<?php

namespace Drupal\create_pes_entity\Entity;

use Drupal\Core\Cache\Cache;
use Drupal\Core\Entity\EditorialContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityPublishedTrait;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\RevisionableInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\user\UserInterface;

/**
 * Defines the PES entity entity.
 *
 * @ingroup create_pes_entity
 *
 * @ContentEntityType(
 *   id = "pes",
 *   label = @Translation("PES entity"),
 *   handlers = {
 *     "storage" = "Drupal\create_pes_entity\PesEntityStorage",
 *     "view_builder" = "Drupal\Core\Entity\EntityViewBuilder",
 *     "list_builder" = "Drupal\create_pes_entity\PesEntityListBuilder",
 *     "views_data" = "Drupal\create_pes_entity\Entity\PesEntityViewsData",
 *
 *     "form" = {
 *       "default" = "Drupal\create_pes_entity\Form\PesEntityForm",
 *       "add" = "Drupal\create_pes_entity\Form\PesEntityForm",
 *       "edit" = "Drupal\create_pes_entity\Form\PesEntityForm",
 *       "delete" = "Drupal\create_pes_entity\Form\PesEntityDeleteForm",
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\create_pes_entity\PesEntityHtmlRouteProvider",
 *     },
 *     "access" = "Drupal\create_pes_entity\PesEntityAccessControlHandler",
 *   },
 *   base_table = "pes",
 *   revision_table = "pes_revision",
 *   revision_data_table = "pes_field_revision",
 *   translatable = FALSE,
 *   admin_permission = "administer pes entity entities",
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
 *     "canonical" = "/pes/{pes}",
 *     "add-form" = "/admin/structure/pes/add",
 *     "edit-form" = "/admin/structure/pes/{pes}/edit",
 *     "delete-form" = "/admin/structure/pes/{pes}/delete",
 *     "version-history" = "/admin/structure/pes/{pes}/revisions",
 *     "revision" = "/admin/structure/pes/{pes}/revisions/{pes_revision}/view",
 *     "revision_revert" = "/admin/structure/pes/{pes}/revisions/{pes_revision}/revert",
 *     "revision_delete" = "/admin/structure/pes/{pes}/revisions/{pes_revision}/delete",
 *     "collection" = "/admin/structure/pes",
 *   },
 *   field_ui_base_route = "pes.settings"
 * )
 */
class PesEntity extends EditorialContentEntityBase implements PesEntityInterface {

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
    // make the pes owner the revision author.
    if (!$this->getRevisionUser()) {
      $this->setRevisionUserId($this->getOwnerId());
    }

    // Clear linked facility caches.
    $facility_storage = $this->entityTypeManager()->getStorage('facility_entity');
    $facility_sfid = $this->facility_salesforce_id->value;
    $entities = $facility_storage->loadByProperties(['salesforce_id' => $facility_sfid]);
    $facility = reset($entities);
    if ($facility instanceof EntityInterface) {
      Cache::invalidateTags($facility->getCacheTags());
      Cache::invalidateTags(['professional-view']);
    }
    $tags = ['pes_list'];
    Cache::invalidateTags($tags);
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
      ->setDescription(t('The user ID of author of the PES entity entity.'))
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
      ->setDescription(t('The name of the PES entity entity.'))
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

    $fields['status']->setDescription(t('A boolean indicating whether the PES entity is published.'))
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

    // code for facility_id field
    // TODO:  Remove this field.
    $fields['facility_id'] = BaseFieldDefinition::create('integer')
    ->setLabel(t('Facility ID'))
    ->setDescription(t('Facility ID'))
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

    // code for facility_salesforce_id field
    $fields['facility_salesforce_id'] = BaseFieldDefinition::create('string')
    ->setLabel(t('Facility Salesforce ID'))
    ->setDescription(t('Facility Salesforce ID'))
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

    // code for date_submitted field
    $fields['date_submitted'] = BaseFieldDefinition::create('datetime')
    ->setLabel(t('Date Submitted'))
    ->setDescription(t('Date Submitted'))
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


    // code for respondent_type field

    $fields['respondent_type'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Patient or Family Member'))
    ->setDescription(t('Patient or Family Member'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Patient",  2 => "Family or friend",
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

    // code for extent_helped field

    $fields['extent_helped'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Extent helped'))
    ->setDescription(t('Extent helped'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Helped not at all",  2 => "Helped a little",  3 => "Helped somewhat",  4 => "Helped a lot",  77 => "Don't know",  -7 => "Did not respond",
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

    // code for facility_rating field

    $fields['facility_rating'] = BaseFieldDefinition::create('integer')
    ->setLabel(t('Facility rating'))
    ->setDescription(t('Facility rating'))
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

    // code for ability_to_deal field

    $fields['ability_to_deal'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Ability to deal with problems'))
    ->setDescription(t('Ability to deal with problems'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Much worse able to deal with problems",  2 => "A little worse able to deal with problems",  3 => "About the same able to deal with problems",  4 => "A little better able to deal with problems",  5 => "Much better able to deal with problems",  77 => "Don't know",  -7 => "Did not respond",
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

    // code for talked_including_family field

    $fields['talked_including_family'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Talked about including family/friends'))
    ->setDescription(t('Talked about including family/friends'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Yes",  2 => "No",  77 => "Don't know",  -7 => "Did not respond",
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

    // code for treatment_right_away field

    $fields['treatment_right_away'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Ability to get treatment right away'))
    ->setDescription(t('Ability to get treatment right away'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Never able to get treatment right away",  2 => "Sometimes able to get treatment right away",  3 => "Usually able to get treatment right away",  4 => "Always able to get treatment right away",  77 => "Don't know",  -7 => "Did not respond",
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

    // code for staff_showed_respect field

    $fields['staff_showed_respect'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Staff showed respect'))
    ->setDescription(t('Staff showed respect'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Staff never showed respect",  2 => "Staff sometimes showed respect",  3 => "Staff usually showed respect",  4 => "Staff always showed respect",  77 => "Don't know",  -7 => "Did not respond",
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

    // code for info_on_services field

    $fields['info_on_services'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Info on different services'))
    ->setDescription(t('Info on different services'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Info provided",  2 => "Info not provided",  77 => "Don't know",  -7 => "Did not respond",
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

    // code for length_of_treatment field

    $fields['length_of_treatment'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('Length of treatment'))
    ->setDescription(t('Length of treatment'))
    ->setSettings(array(
      'allowed_values' => array(
        1 => "Less than 1 week",  2 => "1-2 weeks",  3 => "3-4 weeks",  4 => "1-2 months",  5 => "More than 2 months",  77 => "Don't know",  -7 => "Did not respond",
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

    // code for text_review_raw field

    $fields['text_review_raw'] = BaseFieldDefinition::create('string_long')
    ->setLabel(t('Text review raw'))
    ->setDescription(t('Text review raw'))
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

    // code for text_review_edited field

    $fields['text_review_edited'] = BaseFieldDefinition::create('string_long')
    ->setLabel(t('Text review edited'))
    ->setDescription(t('Text review edited'))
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

    // code for nlp_or_human_review field

    $fields['nlp_or_human_review'] = BaseFieldDefinition::create('list_integer')
    ->setLabel(t('NLP or Human Review'))
    ->setDescription(t('NLP or Human Review'))
    ->setSettings(array(
      'allowed_values' => array(
        0 => "Not processed and reviewed",  1 => "Processed and reviewed",  -7 => "Not applicable/no response",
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

    // code for pes_state field

    $fields['pes_state'] = BaseFieldDefinition::create('entity_reference')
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
      'type' => 'string',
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

    // code for publish_review field

    $fields['publish_review'] = BaseFieldDefinition::create('boolean')
    ->setLabel(t('Publish narrative review'))
    ->setDescription(t('Publish narrative review of facility'))
    ->setRevisionable(TRUE)
    ->setSettings([
      'text_processing' => 0,
    ])
    ->setDefaultValue(0)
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

    // code for session_id field

    $fields['session_id'] = BaseFieldDefinition::create('string')
    ->setLabel(t('Session ID'))
    ->setDescription(t('Session id for the pes survey respondent'))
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
      'size' => 60,
      'weight' => 1,
    ])
    ->setDisplayConfigurable('form', TRUE)
    ->setDisplayConfigurable('view', TRUE)
    ->setRequired(FALSE);


    return $fields;
  }

}
