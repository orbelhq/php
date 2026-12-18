<?php

declare(strict_types=1);

namespace Tests;

use Orbel\Foundation\Application;
use Orbel\Foundation\AppLoader;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    private ?Application $app = null;

    /** @var list<string> */
    private array $files = [];

    protected function app(): Application
    {
        if ($this->app === null) {
            $this->app = (new AppLoader(dirname(__DIR__)))->load();
        }

        return $this->app;
    }

    protected function temporaryFile(): string
    {
        return $this->files[] = sys_get_temp_dir() . '/orbel-test-' . bin2hex(random_bytes(6)) . '.json';
    }

    protected function tearDown(): void
    {
        foreach ($this->files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}
