<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    public function test_get_products_create_renders_the_create_view(): void
    {
        $response = $this->get('/products/create');

        $response->assertOk()
            ->assertViewIs('products.create')
            ->assertSee('type="url"', false);
    }

    public function test_get_products_returns_the_product_index_view(): void
    {
        $this->createProductsTable();

        $response = $this->get('/products');

        $response->assertOk()->assertViewIs('products.index');
    }

    public function test_stored_product_appears_on_the_homepage(): void
    {
        $this->createProductsTable();
        $imageUrl = 'https://images.example.test/sample.png';

        $response = $this->post('/products', [
            'name' => 'Sample Product',
            'desc' => 'A sample description',
            'price' => 199,
            'image' => $imageUrl,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Sample Product',
            'desc' => 'A sample description',
            'price' => 199,
            'image' => $imageUrl,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sample Product')
            ->assertSee('src="'.$imageUrl.'"', false);
    }

    public function test_non_http_image_urls_are_rejected(): void
    {
        $this->createProductsTable();

        $response = $this->post('/products', [
            'name' => 'Sample Product',
            'desc' => 'A sample description',
            'price' => 199,
            'image' => 'javascript:alert(1)',
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('products', ['name' => 'Sample Product']);
    }

    private function createProductsTable(): void
    {
        Schema::dropIfExists('products');
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->text('name');
            $table->integer('price');
            $table->text('desc');
            $table->text('image');
        });
    }
}
