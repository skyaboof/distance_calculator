<?php

declare(strict_types=1);

namespace Drupal\distance_calculator\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configuration form for Distance Calculator settings.
 */
final class DistanceCalculatorSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['distance_calculator.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'distance_calculator_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('distance_calculator.settings');

    $form['google_maps_api_key'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Google Maps API Key'),
      '#default_value' => $config->get('google_maps_api_key'),
      '#description' => $this->t('Enter your Google Maps API key for address autocomplete and distance calculations.'),
      '#required' => TRUE,
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('distance_calculator.settings')
      ->set('google_maps_api_key', $form_state->getValue('google_maps_api_key'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
