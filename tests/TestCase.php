<?php

declare(strict_types=1);

namespace Tests;

use Orbel\Testing\TestCase as OrbelTestCase;

/**
 * Each test gets its own application and an empty storage folder, and sends requests to it in memory:
 * `$this->get('/v1/users/1')->assertOk()`.
 */
abstract class TestCase extends OrbelTestCase {}
