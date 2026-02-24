<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * Demonstrate the 4-step Builder pattern for product creation.
     *
     * Step 1 → setDetails()        – core product info
     * Step 2 → addVariant()        – one call per variant
     * Step 3 → addShippingMethod() – one call per shipping option
     * Step 4 → build()             – assemble the final Product
     */
    public function create(): JsonResponse
    {
        $product = Product::builder()
            // ── Step 1: Product Details ───────────────────────────────────
            ->setDetails(
                name:        'Classic Sneakers',
                description: 'A comfortable all-day sneaker available in multiple colours.',
                price:       99.99,
                sku:         'SKU-SNEAKER-001',
            )
            // ── Step 2: Product Variants ──────────────────────────────────
            ->addVariant(name: 'Red / Size 42',  price: 99.99,  stock: 50)
            ->addVariant(name: 'Blue / Size 43', price: 104.99, stock: 30)
            ->addVariant(name: 'Black / Size 41', price: 94.99, stock: 20)
            // ── Step 3: Allowed Shipping Methods ──────────────────────────
            ->addShippingMethod(name: 'Standard Delivery', cost: 5.00)
            ->addShippingMethod(name: 'Express Delivery',  cost: 12.00)
            ->addShippingMethod(name: 'Store Pickup',      cost: 0.00)
            // ── Step 4: Build ─────────────────────────────────────────────
            ->build();

        return response()->json([
            'message' => 'Product created successfully using the Builder pattern.',
            'product' => $product,
        ]);
    }
}
