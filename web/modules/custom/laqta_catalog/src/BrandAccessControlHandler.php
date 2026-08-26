<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Access controller for brand entities.
 */
class BrandAccessControlHandler extends EntityAccessControlHandler {

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    /** @var \Drupal\laqta_catalog\BrandInterface $entity */
    if ($account->hasPermission('administer laqta catalog')) {
      return AccessResult::allowed()->cachePerPermissions();
    }

    switch ($operation) {
      case 'view':
        if ($account->hasPermission('view laqta catalog') && $entity->getStatus() === 'active') {
          return AccessResult::allowed()->cachePerPermissions()->addCacheableDependency($entity);
        }
        return AccessResult::forbidden()->cachePerPermissions()->addCacheableDependency($entity);

      case 'update':
      case 'delete':
        if ($account->hasPermission('manage laqta brands')) {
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
      'manage laqta brands',
    ], 'OR');
  }

}
