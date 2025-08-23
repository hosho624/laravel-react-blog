<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Ensure APP_URL is set for tests, especially for signed URLs
        config(['app.url' => 'http://localhost']);
    }
}
