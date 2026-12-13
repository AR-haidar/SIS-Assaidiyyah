<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        $config = $app['config'];
        $db = $config->get('database.connections.pgsql', []);

        if (! $app->environment('testing') || $app->configurationIsCached()
            || $config->get('database.default') !== 'pgsql'
            || ($db['driver'] ?? null) !== 'pgsql'
            || ($db['host'] ?? null) !== '127.0.0.1'
            || (string) ($db['port'] ?? '') !== '5432'
            || ($db['database'] ?? null) !== 'sis_assaidiyyah_test'
            || ($db['username'] ?? null) !== 'sis_assaidiyyah_test'
            || ! in_array($db['url'] ?? null, [null, ''], true)
            || isset($db['read']) || isset($db['write'])) {
            throw new \RuntimeException('Unsafe database configuration; refusing to start test.');
        }

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }
}
