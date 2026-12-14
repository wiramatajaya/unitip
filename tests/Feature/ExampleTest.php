<?php

namespace Tests\Feature;

use Database\Seeders\TarifSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_depan_tampil(): void
    {
        $this->withoutVite();
        $this->seed(TarifSeeder::class);

        $this->get('/')->assertOk()->assertSee('UniTip');
    }
}
