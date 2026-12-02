<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_portfolio_page_renders_separated_editorial_categories(): void
    {
        $response = $this->get(route('portofolio'));

        $response->assertOk();
        $response->assertSee('Chapter 01 · Wedding');
        $response->assertSee('Chapter 02 · Pre-Wedding');
        $response->assertSee('Chapter 03 · Engagement &amp; Siraman', false);
        $response->assertSee('Chapter 04 · Graduation');
    }
}
