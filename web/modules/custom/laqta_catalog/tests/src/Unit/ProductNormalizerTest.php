<?php

namespace Drupal\Tests\laqta_catalog\Unit;

use Drupal\laqta_catalog\Entity\Product;
use Drupal\laqta_catalog\Service\ProductNormalizer;
use Drupal\Tests\UnitTestCase;

/**
 * Tests product name normalization.
 *
 * @group laqta_catalog
 */
class ProductNormalizerTest extends UnitTestCase {

  /**
   * Tests punctuation and case normalization.
   */
  public function testNormalize(): void {
    $normalizer = new ProductNormalizer();
    $product = $this->createMock(Product::class);
    $product->method('getName')->willReturn('Coca-Cola  1L');
    $product->expects($this->once())
      ->method('setNormalizedName')
      ->with('coca cola 1l');

    $normalizer->normalize($product);
  }

  /**
   * Tests empty names produce an empty normalized value.
   */
  public function testNormalizeEmptyName(): void {
    $normalizer = new ProductNormalizer();
    $product = $this->createMock(Product::class);
    $product->method('getName')->willReturn('   ');
    $product->expects($this->once())
      ->method('setNormalizedName')
      ->with('');

    $normalizer->normalize($product);
  }

}
