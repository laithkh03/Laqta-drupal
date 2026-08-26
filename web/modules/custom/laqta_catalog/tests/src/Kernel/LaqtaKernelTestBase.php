<?php

namespace Drupal\Tests\laqta_catalog\Kernel;

use Drupal\KernelTests\KernelTestBase;

/**
 * Base class for Laqta catalog kernel tests.
 *
 * Runs in-process to avoid PHPUnit subprocess configuration issues in Docker.
 */
abstract class LaqtaKernelTestBase extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected $runTestInSeparateProcess = TRUE;

}
