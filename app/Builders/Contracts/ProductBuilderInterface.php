<?php

namespace App\Builders\Contracts;

use App\Models\Product;

interface ProductBuilderInterface
{
    /**
     * Step 1 – Set the core product details.
     */
    public function setDetails(
        string $name,
        string $description,
        float  $price,
        string $sku
    ): static;

    /**
     * Step 2 – Add a product variant (can be called multiple times).
     */
    public function addVariant(
        string $name,
        float  $price,
        int    $stock
    ): static;

    /**
     * Step 3 – Add an allowed shipping method (can be called multiple times).
     */
    public function addShippingMethod(
        string $name,
        float  $cost
    ): static;

    /**
     * Step 4 – Assemble and return the finished Product.
     *
     * @throws \RuntimeException if required details have not been set
     */
    public function build(): Product;
}
