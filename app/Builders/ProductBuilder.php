<?php

namespace App\Builders;

use App\Builders\Contracts\ProductBuilderInterface;
use App\DTOs\ProductVariant;
use App\DTOs\ShippingMethod;
use App\Models\Product;
use RuntimeException;

class ProductBuilder implements ProductBuilderInterface
{
    // ── Step 1: Product Details ──────────────────────────────────────────────
    private ?string $name        = null;
    private ?string $description = null;
    private ?float  $price       = null;
    private ?string $sku         = null;

    // ── Step 2: Product Variants ─────────────────────────────────────────────
    /** @var ProductVariant[] */
    private array $variants = [];

    // ── Step 3: Allowed Shipping Methods ─────────────────────────────────────
    /** @var ShippingMethod[] */
    private array $shippingMethods = [];

    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Step 1 – Set the core product details.
     */
    public function setDetails(
        string $name,
        string $description,
        float  $price,
        string $sku
    ): static {
        $this->name        = $name;
        $this->description = $description;
        $this->price       = $price;
        $this->sku         = $sku;

        return $this;
    }

    /**
     * Step 2 – Add a product variant.
     * Can be called multiple times to attach many variants.
     */
    public function addVariant(
        string $name,
        float  $price,
        int    $stock
    ): static {
        $this->variants[] = new ProductVariant($name, $price, $stock);

        return $this;
    }

    /**
     * Step 3 – Add an allowed shipping method.
     * Can be called multiple times to attach many methods.
     */
    public function addShippingMethod(
        string $name,
        float  $cost
    ): static {
        $this->shippingMethods[] = new ShippingMethod($name, $cost);

        return $this;
    }

    /**
     * Step 4 – Assemble and return the finished Product.
     *
     * @throws RuntimeException when required details are missing.
     */
    public function build(): Product
    {
        if ($this->name === null || $this->price === null || $this->sku === null) {
            throw new RuntimeException(
                'Cannot build a Product without calling setDetails() first.'
            );
        }

        return new Product(
            name:            $this->name,
            description:     $this->description ?? '',
            price:           $this->price,
            sku:             $this->sku,
            variants:        $this->variants,
            shippingMethods: $this->shippingMethods,
        );
    }
}
