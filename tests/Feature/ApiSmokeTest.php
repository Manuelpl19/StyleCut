<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_and_products_are_served_after_seeding(): void
    {
        $this->seed();

        $this->getJson('/api/services')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/products')->assertOk()->assertJsonCount(2);
    }

    public function test_seeding_twice_does_not_duplicate(): void
    {
        $this->seed();
        $this->seed();

        $this->getJson('/api/services')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/products')->assertOk()->assertJsonCount(2);
    }

    public function test_appointments_empty_returns_empty_array(): void
    {
        $this->getJson('/api/appointments')->assertOk()->assertExactJson([]);
    }
}
