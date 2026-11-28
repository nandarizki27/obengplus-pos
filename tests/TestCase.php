<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Pengaman: hentikan test SEBELUM trait seperti RefreshDatabase berjalan
     * jika koneksi bukan SQLite in-memory, agar database aplikasi tidak tersentuh.
     */
    protected function refreshApplication()
    {
        parent::refreshApplication();

        $connection = config('database.default');
        $config = config("database.connections.{$connection}", []);

        if (
            ($config['driver'] ?? null) !== 'sqlite'
            || ($config['database'] ?? null) !== ':memory:'
            || ! empty($config['url'])
        ) {
            throw new RuntimeException(
                'Test dihentikan: koneksi database test harus SQLite in-memory '
                . "(ditemukan koneksi '{$connection}'). Periksa phpunit.xml."
            );
        }
    }
}
