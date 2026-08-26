<?php

namespace Drupal\Tests\laqta_catalog\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\user\Entity\User;
use Drupal\laqta_catalog\Entity\Brand;
use Drupal\laqta_catalog\Entity\Offer;
use Drupal\laqta_catalog\Entity\Product;
use Drupal\laqta_retailer\Entity\Retailer;
use Drupal\taxonomy\Entity\Term;
use Drupal\user\Entity\Role;
use Drupal\user\RoleInterface;

/**
 * Kernel tests for catalog entities.
 *
 * @group laqta_catalog
 */
class CatalogEntityTest extends LaqtaKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'text',
    'filter',
    'taxonomy',
    'options',
    'link',
    'laqta_core',
    'laqta_retailer',
    'laqta_catalog',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('taxonomy_term');
    $this->installEntitySchema('laqta_retailer');
    $this->installEntitySchema('laqta_brand');
    $this->installEntitySchema('laqta_product');
    $this->installEntitySchema('laqta_offer');
    $this->installConfig(['field', 'filter', 'taxonomy', 'laqta_catalog']);
  }

  /**
   * Tests product creation and normalized name computation.
   */
  public function testProductCreation(): void {
    $category = Term::create([
      'vid' => 'product_categories',
      'name' => 'Test Category',
    ]);
    $category->save();

    $brand = Brand::create([
      'name' => 'Test Brand',
      'status' => 'active',
    ]);
    $brand->save();

    $product = Product::create([
      'name' => 'Test Product',
      'category' => ['target_id' => $category->id()],
      'brand' => ['target_id' => $brand->id()],
      'status' => 'active',
    ]);
    $product->save();

    $this->assertSame('test product', $product->getNormalizedName());
    $this->assertSame($category->id(), $product->getCategory()->id());
    $this->assertSame($brand->id(), $product->getBrand()->id());
  }

  /**
   * Tests required product name validation.
   */
  public function testProductRequiresName(): void {
    $category = Term::create([
      'vid' => 'product_categories',
      'name' => 'Another Category',
    ]);
    $category->save();

    $product = Product::create([
      'category' => ['target_id' => $category->id()],
      'status' => 'active',
    ]);

    $violations = $product->validate();
    $this->assertNotEmpty($violations);
    $this->assertSame('name', $violations[0]->getPropertyPath());
  }

  /**
   * Tests hierarchical taxonomy categories.
   */
  public function testCategoryHierarchy(): void {
    $parent = Term::create([
      'vid' => 'product_categories',
      'name' => 'Parent Category',
    ]);
    $parent->save();

    $child = Term::create([
      'vid' => 'product_categories',
      'name' => 'Child Category',
      'parent' => ['target_id' => $parent->id()],
    ]);
    $child->save();

    $parents = \Drupal::service('entity_type.manager')
      ->getStorage('taxonomy_term')
      ->loadParents($child->id());
    $this->assertCount(1, $parents);
    $this->assertSame($parent->id(), reset($parents)->id());
  }

  /**
   * Tests offer validation and relationships.
   */
  public function testOfferValidation(): void {
    $category = Term::create([
      'vid' => 'product_categories',
      'name' => 'Offer Category',
    ]);
    $category->save();

    $product = Product::create([
      'name' => 'Offer Product',
      'category' => ['target_id' => $category->id()],
      'status' => 'active',
    ]);
    $product->save();

    $retailer = Retailer::create([
      'name' => 'Offer Retailer',
      'status' => 'active',
      'approval_status' => 'approved',
    ]);
    $retailer->save();

    $invalid_offer = Offer::create([
      'product' => ['target_id' => $product->id()],
      'retailer' => ['target_id' => $retailer->id()],
      'new_price' => '0.00',
      'start_date' => \Drupal::time()->getRequestTime(),
      'source_type' => 'admin_entry',
      'status' => 'draft',
      'confidence_level' => 'high',
      'data_quality_status' => 'unverified',
    ]);
    $this->expectException(\Drupal\Core\Entity\EntityStorageException::class);
    $invalid_offer->save();
  }

  /**
   * Tests offer access for anonymous users.
   */
  public function testOfferAccess(): void {
    $category = Term::create([
      'vid' => 'product_categories',
      'name' => 'Access Category',
    ]);
    $category->save();

    $product = Product::create([
      'name' => 'Access Product',
      'category' => ['target_id' => $category->id()],
      'status' => 'active',
    ]);
    $product->save();

    $retailer = Retailer::create([
      'name' => 'Access Retailer',
      'status' => 'active',
      'approval_status' => 'approved',
    ]);
    $retailer->save();

    $published = Offer::create([
      'product' => ['target_id' => $product->id()],
      'retailer' => ['target_id' => $retailer->id()],
      'new_price' => '2.50',
      'start_date' => \Drupal::time()->getRequestTime(),
      'source_type' => 'admin_entry',
      'status' => 'published',
      'confidence_level' => 'high',
      'data_quality_status' => 'verified',
    ]);
    $published->save();

    $draft = Offer::create([
      'product' => ['target_id' => $product->id()],
      'retailer' => ['target_id' => $retailer->id()],
      'new_price' => '3.00',
      'start_date' => \Drupal::time()->getRequestTime(),
      'source_type' => 'admin_entry',
      'status' => 'draft',
      'confidence_level' => 'high',
      'data_quality_status' => 'unverified',
    ]);
    $draft->save();

    Role::create([
      'id' => RoleInterface::ANONYMOUS_ID,
      'label' => 'Anonymous',
    ])->grantPermission('view laqta offers')->save();

    $anonymous = User::getAnonymousUser();
    $access_handler = \Drupal::entityTypeManager()->getAccessControlHandler('laqta_offer');

    $this->assertTrue($access_handler->access($published, 'view', $anonymous));
    $this->assertFalse($access_handler->access($draft, 'view', $anonymous));
  }

  /**
   * Tests brand creation and duplicate prevention.
   */
  public function testBrandDuplicateName(): void {
    Brand::create([
      'name' => 'Unique Brand',
      'status' => 'active',
    ])->save();

    $duplicate = Brand::create([
      'name' => 'Unique Brand',
      'status' => 'active',
    ]);

    $this->expectException(\Drupal\Core\Entity\EntityStorageException::class);
    $duplicate->save();
  }

}
