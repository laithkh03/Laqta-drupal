<?php

namespace Drupal\Tests\laqta_retailer\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\user\Entity\User;
use Drupal\laqta_retailer\Entity\Retailer;
use Drupal\user\Entity\Role;
use Drupal\user\RoleInterface;

/**
 * Kernel tests for retailer entities.
 *
 * @group laqta_retailer
 */
class RetailerEntityTest extends LaqtaRetailerKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'options',
    'laqta_core',
    'laqta_retailer',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('laqta_retailer');
  }

  /**
   * Tests retailer creation.
   */
  public function testRetailerCreation(): void {
    $retailer = Retailer::create([
      'name' => 'Test Retailer',
      'status' => 'active',
      'approval_status' => 'approved',
    ]);
    $retailer->save();

    $this->assertTrue($retailer->isApproved());
    $this->assertSame('Test Retailer', $retailer->getName());
  }

  /**
   * Tests retailer view access for anonymous users.
   */
  public function testRetailerAccess(): void {
    $retailer = Retailer::create([
      'name' => 'Public Retailer',
      'status' => 'active',
      'approval_status' => 'approved',
    ]);
    $retailer->save();

    Role::create([
      'id' => RoleInterface::ANONYMOUS_ID,
      'label' => 'Anonymous',
    ])->grantPermission('view laqta retailers')->save();

    $anonymous = User::getAnonymousUser();
    $access_handler = \Drupal::entityTypeManager()->getAccessControlHandler('laqta_retailer');
    $this->assertTrue($access_handler->access($retailer, 'view', $anonymous));
  }

}
