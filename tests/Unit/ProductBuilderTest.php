<?php

namespace Tests\Unit;

use App\Builders\ProductBuilder;
use App\Models\Product;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ProductBuilderTest extends TestCase
{
    // ─────────────────────────────────────────────────────────────────────────
    // Step 1 – setDetails
    // ─────────────────────────────────────────────────────────────────────────

    #[Test]
    public function it_stores_product_details_correctly(): void
    {
        $product = Product::builder()
            ->setDetails('Sneakers', 'Cool shoes', 99.99, 'SKU-001')
            ->build();

        $this->assertSame('Sneakers', $product->name);
        $this->assertSame('Cool shoes', $product->description);
        $this->assertSame(99.99, $product->price);
        $this->assertSame('SKU-001', $product->sku);
    }

    #[Test]
    public function set_details_returns_the_builder_for_chaining(): void
    {
        $builder = Product::builder();
        $result  = $builder->setDetails('X', 'desc', 1.0, 'SKU-X');

        $this->assertSame($builder, $result);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Step 2 – addVariant
    // ─────────────────────────────────────────────────────────────────────────

    #[Test]
    public function it_adds_variants_to_the_product(): void
    {
        $product = Product::builder()
            ->setDetails('Sneakers', 'Cool shoes', 99.99, 'SKU-001')
            ->addVariant('Red / Size 42', 99.99, 50)
            ->addVariant('Blue / Size 43', 104.99, 30)
            ->build();

        $this->assertCount(2, $product->variants);
        $this->assertSame('Red / Size 42', $product->variants[0]->name);
        $this->assertSame(50, $product->variants[0]->stock);
        $this->assertSame('Blue / Size 43', $product->variants[1]->name);
        $this->assertSame(104.99, $product->variants[1]->price);
    }

    #[Test]
    public function add_variant_returns_the_builder_for_chaining(): void
    {
        $builder = Product::builder()->setDetails('X', '', 1.0, 'SKU-X');
        $result  = $builder->addVariant('Red S', 1.0, 5);

        $this->assertSame($builder, $result);
    }

    #[Test]
    public function product_has_no_variants_when_none_are_added(): void
    {
        $product = Product::builder()
            ->setDetails('Sneakers', '', 99.99, 'SKU-001')
            ->build();

        $this->assertEmpty($product->variants);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Step 3 – addShippingMethod
    // ─────────────────────────────────────────────────────────────────────────

    #[Test]
    public function it_adds_shipping_methods_to_the_product(): void
    {
        $product = Product::builder()
            ->setDetails('Sneakers', '', 99.99, 'SKU-001')
            ->addShippingMethod('Standard', 5.00)
            ->addShippingMethod('Express', 12.00)
            ->build();

        $this->assertCount(2, $product->shippingMethods);
        $this->assertSame('Standard', $product->shippingMethods[0]->name);
        $this->assertSame(5.00, $product->shippingMethods[0]->cost);
        $this->assertSame('Express', $product->shippingMethods[1]->name);
        $this->assertSame(12.00, $product->shippingMethods[1]->cost);
    }

    #[Test]
    public function add_shipping_method_returns_the_builder_for_chaining(): void
    {
        $builder = Product::builder()->setDetails('X', '', 1.0, 'SKU-X');
        $result  = $builder->addShippingMethod('Standard', 5.0);

        $this->assertSame($builder, $result);
    }

    #[Test]
    public function product_has_no_shipping_methods_when_none_are_added(): void
    {
        $product = Product::builder()
            ->setDetails('Sneakers', '', 99.99, 'SKU-001')
            ->build();

        $this->assertEmpty($product->shippingMethods);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Step 4 – build
    // ─────────────────────────────────────────────────────────────────────────

    #[Test]
    public function build_returns_a_product_instance(): void
    {
        $product = Product::builder()
            ->setDetails('Sneakers', '', 99.99, 'SKU-001')
            ->build();

        $this->assertInstanceOf(Product::class, $product);
    }

    #[Test]
    public function build_throws_when_details_have_not_been_set(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Cannot build a Product without calling setDetails() first.');

        Product::builder()->build();
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Full fluent chain (integration-style unit test)
    // ─────────────────────────────────────────────────────────────────────────

    #[Test]
    public function it_builds_a_fully_configured_product_in_one_fluent_chain(): void
    {
        $product = Product::builder()
            ->setDetails('Classic Sneakers', 'All-day comfort.', 99.99, 'SKU-SNKR-001')
            ->addVariant('Red / Size 42',   99.99,  50)
            ->addVariant('Blue / Size 43', 104.99,  30)
            ->addShippingMethod('Standard Delivery',  5.00)
            ->addShippingMethod('Express Delivery',  12.00)
            ->addShippingMethod('Store Pickup',       0.00)
            ->build();

        $this->assertSame('Classic Sneakers', $product->name);
        $this->assertCount(2, $product->variants);
        $this->assertCount(3, $product->shippingMethods);

        // Verify JSON serialisation
        $json = json_encode($product);
        $data = json_decode($json, true);
        $this->assertSame('SKU-SNKR-001', $data['sku']);
        $this->assertCount(2, $data['variants']);
        $this->assertCount(3, $data['shipping_methods']);
    }

    #[Test]
    public function product_builder_is_returned_by_static_factory(): void
    {
        $this->assertInstanceOf(ProductBuilder::class, Product::builder());
    }
}
