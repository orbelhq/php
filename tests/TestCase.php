<?php

declare(strict_types=1);

namespace Tests;

use Orbel\Data\Storage;
use Orbel\Foundation\Application;
use Orbel\Foundation\AppLoader;
use PHPUnit\Framework\TestCase as BaseTestCase;

/**
 * Each test gets its own application and an empty storage folder.
 */
abstract class TestCase extends BaseTestCase
{
    private ?Application $app = null;

    private ?string $storage = null;

    protected function app(): Application
    {
        if ($this->app === null) {
            $this->storage = sys_get_temp_dir() . '/orbel-test-' . bin2hex(random_bytes(6));
            $this->app = (new AppLoader(dirname(__DIR__)))->load();
            $this->app->container()->instance(Storage::class, new Storage($this->storage));
        }

        return $this->app;
    }

    protected function tearDown(): void
    {
        if ($this->storage === null) {
            return;
        }

        $files = glob($this->storage . '/data/*.json');

        foreach ($files === false ? [] : $files as $file) {
            unlink($file);
        }

        foreach ([$this->storage . '/data', $this->storage] as $directory) {
            if (is_dir($directory)) {
                rmdir($directory);
            }
        }
    }
}
