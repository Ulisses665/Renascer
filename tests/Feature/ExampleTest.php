<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_root_page_redirects_visitors_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_the_login_page_is_available(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Renascer', false)
            ->assertSee('Acesse sua conta')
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
