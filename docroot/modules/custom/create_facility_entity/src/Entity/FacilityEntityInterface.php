<?php

namespace Drupal\create_facility_entity\Entity;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\RevisionLogInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\Core\Entity\EntityPublishedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface for defining Facility entity entities.
 *
 * @ingroup create_facility_entity
 */
interface FacilityEntityInterface extends ContentEntityInterface, RevisionLogInterface, EntityChangedInterface, EntityPublishedInterface, EntityOwnerInterface {

  /**
   * Add get/set methods for your configuration properties here.
   */

  /**
   * Gets the Facility entity name.
   *
   * @return string
   *   Name of the Facility entity.
   */
  public function getName();

  /**
   * Sets the Facility entity name.
   *
   * @param string $name
   *   The Facility entity name.
   *
   * @return \Drupal\create_facility_entity\Entity\FacilityEntityInterface
   *   The called Facility entity entity.
   */
  public function setName($name);

  /**
   * Gets the Facility entity creation timestamp.
   *
   * @return int
   *   Creation timestamp of the Facility entity.
   */
  public function getCreatedTime();

  /**
   * Sets the Facility entity creation timestamp.
   *
   * @param int $timestamp
   *   The Facility entity creation timestamp.
   *
   * @return \Drupal\create_facility_entity\Entity\FacilityEntityInterface
   *   The called Facility entity entity.
   */
  public function setCreatedTime($timestamp);

  /**
   * Gets the Facility entity revision creation timestamp.
   *
   * @return int
   *   The UNIX timestamp of when this revision was created.
   */
  public function getRevisionCreationTime();

  /**
   * Sets the Facility entity revision creation timestamp.
   *
   * @param int $timestamp
   *   The UNIX timestamp of when this revision was created.
   *
   * @return \Drupal\create_facility_entity\Entity\FacilityEntityInterface
   *   The called Facility entity entity.
   */
  public function setRevisionCreationTime($timestamp);

  /**
   * Gets the Facility entity revision author.
   *
   * @return \Drupal\user\UserInterface
   *   The user entity for the revision author.
   */
  public function getRevisionUser();

  /**
   * Sets the Facility entity revision author.
   *
   * @param int $uid
   *   The user ID of the revision author.
   *
   * @return \Drupal\create_facility_entity\Entity\FacilityEntityInterface
   *   The called Facility entity entity.
   */
  public function setRevisionUserId($uid);

}
