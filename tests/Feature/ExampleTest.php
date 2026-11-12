<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Renascer', false)
            ->assertSee('data-theme-toggle', false);
    }

    public function test_the_world_menu_page_lists_dishes_from_multiple_countries(): void
    {
        $response = $this->get('/cardapios');

        $response->assertOk()
            ->assertSee('Renascer', false)
            ->assertSee('Spaghetti alla Carbonara')
            ->assertSee('Pizza Margherita')
            ->assertSee('Tacos al Pastor')
            ->assertSee('Butter Chicken')
            ->assertSee('R$ 34,90')
            ->assertSee('images/carbonara.jpg', false)
            ->assertSee('data-theme-toggle', false);
    }
}
