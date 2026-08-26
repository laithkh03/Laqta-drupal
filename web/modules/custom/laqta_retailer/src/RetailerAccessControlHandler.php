<?php

namespace Drupal\laqta_retailer;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Entity\EntityAccessControlHandler;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Access controller for retailer entities.
 */
class RetailerAccessControlHandler extends EntityAccessControlHandler {

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(EntityInterface $entity, $operation, AccountInterface $account) {
    /** @var \Drupal\laqta_retailer\RetailerInterface $entity */
    if ($account->hasPermission('administer laqta retailers')) {
      return AccessResult::allowed()->cachePerPermissions();
    }

    switch ($operation) {
      case 'view':
        if ($account->hasPermission('view laqta retailers') && $entity->getStatus() === 'active') {
          return AccessResult::allowed()->cachePerPermissions()->addCacheableDependency($entity);
        }
        return AccessResult::forbidden()->cachePerPermissions()->addCacheableDependency($entity);

      case 'update':
      case 'delete':
        if ($account->hasPermission('manage laqta retailers')) {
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
      'administer laqta retailers',
      'manage laqta retailers',
    ], 'OR');
  }

}
