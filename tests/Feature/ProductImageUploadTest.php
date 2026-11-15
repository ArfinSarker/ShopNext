<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageUploadTest extends TestCase
{
    public function test_seller_can_create_product_with_uploaded_images(): void
    {
        Storage::fake('public');

        $seller = User::factory()->create([
            'role' => 'seller',
            'status' => 'active',
            'is_approved' => true,
            'store_name' => 'Apex Test Electronics',
        ]);

        $file1 = UploadedFile::fake()->create('earbuds-front.jpg', 100, 'image/jpeg');
        $file2 = UploadedFile::fake()->create('earbuds-case.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($seller)->post(route('seller.products.store'), [
            'name' => 'Pro Wireless Earbuds Gen 2',
            'category' => 'Audio & Headphones',
            'price' => 4500.00,
            'original_price' => 5000.00,
            'cost_price' => 3000.00,
            'stock' => 25,
            'unit' => 'piece',
            'status' => 'active',
            'image_files' => [$file1, $file2],
        ]);

        $product = Product::where('name', 'Pro Wireless Earbuds Gen 2')->first();
        $this->assertNotNull($product);

        $response->assertRedirect(route('products.show', $product));

        // Assert images column is array and has 2 items
        $this->assertIsArray($product->images);
        $this->assertCount(2, $product->images);
        $this->assertStringStartsWith('/storage/products/', $product->images[0]);
        $this->assertStringStartsWith('/storage/products/', $product->images[1]);
        $this->assertEquals($product->images[0], $product->image_url);

        // Verify storage has the files
        $storedPath1 = str_replace('/storage/', '', $product->images[0]);
        $storedPath2 = str_replace('/storage/', '', $product->images[1]);
        Storage::disk('public')->assertExists($storedPath1);
        Storage::disk('public')->assertExists($storedPath2);

        // Verify Product details view contains the slider and zoom lightbox
        $showResponse = $this->get(route('products.show', $product));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('imageZoomModal');
        $showResponse->assertSee('productImageSliderContainer');
        $showResponse->assertSee('sliderCurrentNum');

        // Cleanup
        $product->delete();
        $seller->delete();
    }

    public function test_seller_can_create_product_with_image_urls(): void
    {
        $seller = User::factory()->create([
            'role' => 'seller',
            'status' => 'active',
            'is_approved' => true,
            'store_name' => 'Apex Test Store',
        ]);

        $url1 = 'https://images.unsplash.com/photo-1546868871-7041f2a55e12';
        $url2 = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e';

        $response = $this->actingAs($seller)->post(route('seller.products.store'), [
            'name' => 'Smart Fitness Watch X1',
            'category' => 'Wearable Tech',
            'price' => 3200.00,
            'stock' => 15,
            'unit' => 'piece',
            'status' => 'active',
            'image_url' => $url1,
            'gallery_urls' => $url2,
        ]);

        $product = Product::where('name', 'Smart Fitness Watch X1')->first();
        $this->assertNotNull($product);

        $response->assertRedirect(route('products.show', $product));
        $this->assertIsArray($product->images);
        $this->assertCount(2, $product->images);
        $this->assertEquals($url1, $product->images[0]);
        $this->assertEquals($url2, $product->images[1]);

        // Cleanup
        $product->delete();
        $seller->delete();
    }
}
