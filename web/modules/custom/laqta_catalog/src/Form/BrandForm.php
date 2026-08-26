<?php

namespace Drupal\laqta_catalog\Form;

use Drupal\Core\Entity\ContentEntityForm;
use Drupal\Core\Form\FormStateInterface;

/**
 * Form handler for brand entities.
 */
class BrandForm extends ContentEntityForm {

  /**
   * {@inheritdoc}
   */
  public function save(array $form, FormStateInterface $form_state) {
    $result = parent::save($form, $form_state);
    $entity = $this->getEntity();
    $message_args = ['%label' => $entity->label()];
    if ($result === SAVED_NEW) {
      $this->messenger()->addStatus($this->t('Created brand %label.', $message_args));
    }
    else {
      $this->messenger()->addStatus($this->t('Updated brand %label.', $message_args));
    }
    $form_state->setRedirectUrl($entity->toUrl('collection'));
    return $result;
  }

}
