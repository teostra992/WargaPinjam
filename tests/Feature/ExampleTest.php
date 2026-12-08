<?php

namespace Tests\Feature;

use Database\Seeders\BarangSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use DatabaseMigrations;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(BarangSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
