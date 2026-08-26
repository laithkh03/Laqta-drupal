<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Access controller for offer entities.
 */
class OfferAccessControlHandler extends EntityAccessControlHandler {

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    /** @var \Drupal\laqta_catalog\OfferInterface $entity */
    if ($account->hasPermission('administer laqta catalog')) {
      return AccessResult::allowed()->cachePerPermissions();
    }

    switch ($operation) {
      case 'view':
        if ($account->hasPermission('manage laqta offers')) {
          return AccessResult::allowed()->cachePerPermissions();
        }
        if ($account->hasPermission('view laqta offers') && $entity->isPubliclyVisible()) {
          return AccessResult::allowed()->cachePerPermissions()->addCacheableDependency($entity);
        }
        return AccessResult::forbidden()->cachePerPermissions()->addCacheableDependency($entity);

      case 'update':
      case 'delete':
        if ($account->hasPermission('manage laqta offers')) {
          return AccessResult::allowed()->cachePerPermissions();
        }
        return AccessResult::forbidden()->cachePerPermissions();

      default:
        return AccessResult::neutral();
    }
  }

  /**
   * {@inheritdoc}
   */
  protected function checkCreateAccess(AccountInterface $account, array $context, $entity_bundle = NULL) {
    return AccessResult::allowedIfHasPermissions($account, [
      'administer laqta catalog',
      'manage laqta offers',
    ], 'OR');
  }

}
