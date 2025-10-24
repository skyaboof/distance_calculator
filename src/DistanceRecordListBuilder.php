<?php

declare(strict_types=1);

namespace Drupal\distance_calculator;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\DateTime\DateFormatterInterface;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Defines a class to build a listing of Distance Record entities.
 */
class DistanceRecordListBuilder extends EntityListBuilder {

  /**
   * The date formatter service.
   *
   * @var \Drupal\Core\DateTime\DateFormatterInterface
   */
  protected $dateFormatter;

  /**
   * Constructs a new DistanceRecordListBuilder object.
   *
   * @param \Drupal\Core\Entity\EntityTypeInterface $entity_type
   *   The entity type definition.
   * @param \Drupal\Core\Entity\EntityStorageInterface $storage
   *   The entity storage class.
   * @param \Drupal\Core\DateTime\DateFormatterInterface $date_formatter
   *   The date formatter service.
   */
  public function __construct(EntityTypeInterface $entity_type, EntityStorageInterface $storage, DateFormatterInterface $date_formatter) {
    parent::__construct($entity_type, $storage);
    $this->dateFormatter = $date_formatter;
  }

  /**
   * {@inheritdoc}
   */
  public static function createInstance(ContainerInterface $container, EntityTypeInterface $entity_type) {
    $storage = $container->get('entity_type.manager')->getStorage($entity_type->id());
    $date_formatter = $container->get('date.formatter');

    return new static(
      $entity_type,
      $storage,
      $date_formatter
    );
  }

  /**
   * {@inheritdoc}
   */
  public function buildHeader(): array {
    $header['from_address'] = $this->t('From Address');
    $header['to_address'] = $this->t('To Address');
    $header['distance'] = $this->t('Distance');
    $header['created'] = $this->t('Created');
    $header['operations'] = $this->t('Operations');
    return $header;
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity): array {
    $row['from_address'] = $entity->from_address->value;
    $row['to_address'] = $entity->to_address->value;
    $row['distance'] = $entity->distance->value;
    $row['created'] = $this->dateFormatter->format($entity->get('created')->value, 'medium');
    $row['operations'] = [
      'data' => [
        '#type' => 'operations',
        '#links' => [
          'edit' => [
            'title' => $this->t('Edit'),
            'url' => Url::fromRoute('entity.distance_record.edit_form', ['distance_record' => $entity->id()]),
          ],
          'delete' => [
            'title' => $this->t('Delete'),
            'url' => Url::fromRoute('entity.distance_record.delete_form', ['distance_record' => $entity->id()]),
          ],
        ],
      ],
    ];
    return $row;
  }

}