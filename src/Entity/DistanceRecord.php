<?php
declare(strict_types=1);

namespace Drupal\distance_calculator\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;

/**
 * Defines the Distance Record entity.
 *
 * @ContentEntityType(
 *   id = "distance_record",
 *   label = @Translation("Distance Record"),
 *   base_table = "distance_record",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "from_address"
 *   },
 *   handlers = {
 *     "list_builder" = "Drupal\distance_calculator\DistanceRecordListBuilder",
 *     "form" = {
 *       "default" = "Drupal\Core\Entity\ContentEntityForm",
 *       "add" = "Drupal\Core\Entity\ContentEntityForm",
 *       "edit" = "Drupal\Core\Entity\ContentEntityForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm"
 *     },
 *     "access" = "Drupal\Core\Entity\EntityAccessControlHandler",
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider"
 *     }
 *   },
 *   admin_permission = "administer distance records",
 *   links = {
 *     "canonical" = "/admin/structure/distance_records/{distance_record}",
 *     "add-form" = "/admin/structure/distance_records/add",
 *     "edit-form" = "/admin/structure/distance_records/{distance_record}/edit",
 *     "delete-form" = "/admin/structure/distance_records/{distance_record}/delete",
 *     "collection" = "/admin/structure/distance_records"
 *   }
 * )
 */
final class DistanceRecord extends ContentEntityBase {

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['from_address'] = BaseFieldDefinition::create('string')
      ->setLabel(t('From Address'))
      ->setRequired(TRUE)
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
      ->setDisplayOptions('list', [
        'type' => 'string',
        'label' => 'above',
        'weight' => 0,
      ]);

    $fields['to_address'] = BaseFieldDefinition::create('string')
      ->setLabel(t('To Address'))
      ->setRequired(TRUE)
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'string',
        'weight' => -3,
      ])
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => -3,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE)
      ->setDisplayOptions('list', [
        'type' => 'string',
        'label' => 'above',
        'weight' => 1,
      ]);

    $fields['distance'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Distance'))
      ->setDescription(t('Calculated driving distance.'))
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'string',
        'weight' => -2,
      ])
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => -2,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE)
      ->setDisplayOptions('list', [
        'type' => 'string',
        'label' => 'above',
        'weight' => 2,
      ]);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Created'))
      ->setDescription(t('The time the record was created.'))
      ->setDisplayOptions('view', [
        'label' => 'above',
        'type' => 'timestamp',
        'weight' => -1,
      ])
      ->setDisplayConfigurable('view', TRUE)
      ->setDisplayOptions('list', [
        'type' => 'timestamp',
        'label' => 'above',
        'weight' => 3,
      ]);

    return $fields;
  }

}