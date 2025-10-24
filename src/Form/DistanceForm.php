<?php

declare(strict_types=1);

namespace Drupal\distance_calculator\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Form for calculating distance between two addresses.
 */
final class DistanceForm extends FormBase {

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a new DistanceForm.
   *
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager.
   */
  public function __construct(EntityTypeManagerInterface $entity_type_manager) {
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_type.manager')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'distance_calculator_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['from_address'] = [
      '#type' => 'textfield',
      '#title' => $this->t('From'),
      '#attributes' => ['id' => 'from_address', 'autocomplete' => 'off'],
      '#required' => TRUE,
    ];

    $form['to_address'] = [
      '#type' => 'textfield',
      '#title' => $this->t('To'),
      '#attributes' => ['id' => 'to_address', 'autocomplete' => 'off'],
      '#required' => TRUE,
    ];

    $form['distance'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Distance'),
      '#attributes' => [
        'id' => 'distance',
        'readonly' => 'readonly',
      ],
    ];

    $form['actions'] = [
      '#type' => 'actions',
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    // Attach the JS library that handles autocomplete and distance calculation.
    $form['#attached']['library'][] = 'distance_calculator/distance_calculator';

    // Add Google Maps API key from config to drupalSettings (no saveUrl or csrfToken needed anymore).
    $api_key = \Drupal::config('distance_calculator.settings')->get('google_maps_api_key');

    $form['#attached']['drupalSettings']['distanceCalculator'] = [
      'apiKey' => $api_key,
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $from = $form_state->getValue('from_address');
    $to = $form_state->getValue('to_address');
    $distance = $form_state->getValue('distance');

    if (empty($distance)) {
      $this->messenger()->addError($this->t('Distance could not be calculated. Please try again.'));
      return;
    }

    $record_storage = $this->entityTypeManager->getStorage('distance_record');
    $record = $record_storage->create([
      'from_address' => $from,
      'to_address' => $to,
      'distance' => $distance,
    ]);
    $record->save();

    $this->messenger()->addMessage($this->t('Distance record saved successfully.'));
  }

}