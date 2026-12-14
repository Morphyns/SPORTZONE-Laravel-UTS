<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_is_accessible(): void
    {
        $this->get('/')->assertOk()->assertSee('SPORTZONE');
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/produk/999')->assertNotFound();
    }
}
