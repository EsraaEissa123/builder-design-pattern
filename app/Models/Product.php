<?php

namespace App\Models;

use App\Builders\ProductBuilder;
use App\DTOs\ProductVariant;
use App\DTOs\ShippingMethod;
use JsonSerializable;

class Product implements JsonSerializable
{
    /**
     * @param  ProductVariant[]  $variants
     * @param  ShippingMethod[]  $shippingMethods
     */
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly float  $price,
        public readonly string $sku,
        public readonly array  $variants        = [],
        public readonly array  $shippingMethods = [],
    ) {}

    /**
     * Static factory — creates a fresh ProductBuilder for this product.
     *
     * Usage:
     *   $product = Product::builder()
     *       ->setDetails(...)
     *       ->addVariant(...)
     *       ->addShippingMethod(...)
     *       ->build();
     */
    public static function builder(): ProductBuilder
    {
        return new ProductBuilder();
    }

    /**
     * Serialize to array (used by JsonSerializable / response()->json()).
     */
    public function jsonSerialize(): array
    {
        return [
            'name'             => $this->name,
            'description'      => $this->description,
            'price'            => $this->price,
            'sku'              => $this->sku,
            'variants'         => array_map(fn(ProductVariant $v) => $v->toArray(), $this->variants),
            'shipping_methods' => array_map(fn(ShippingMethod $s) => $s->toArray(), $this->shippingMethods),
        ];
    }
}
