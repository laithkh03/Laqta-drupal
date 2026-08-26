<?php

namespace Drupal\laqta_retailer;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

/**
 * Defines a list builder for retailers.
 */
class RetailerListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['name'] = $this->t('Name');
    $header['status'] = $this->t('Status');
    $header['approval_status'] = $this->t('Approval');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\laqta_retailer\RetailerInterface $entity */
    $row['name'] = $entity->toLink();
    $row['status'] = $entity->get('status')->value;
    $row['approval_status'] = $entity->get('approval_status')->value;
    return $row + parent::buildRow($entity);
  }

}
