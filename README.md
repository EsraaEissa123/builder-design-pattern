# Builder Design Pattern — Product Creation

A Laravel project implementing the **Builder Design Pattern** to construct a `Product` object through 4 explicit, ordered steps.

---

## What is the Builder Design Pattern?

The Builder pattern is a **creational design pattern** that separates the *construction* of a complex object from its *representation*.

Instead of one giant constructor with many parameters:

```php
// ❌ بدون Builder — constructor معقد وصعب القراءة
$product = new Product('Sneakers', 'Cool shoes', 99.99, 'SKU-001', [
    new ProductVariant('Red', 99.99, 50),
    new ProductVariant('Blue', 104.99, 30),
], [
    new ShippingMethod('Standard', 5.00),
]);
```

You get a clean, readable fluent chain:

```php
// ✅ بالـ Builder — واضح، مرتب، وسهل الإضافة
$product = Product::builder()
    ->setDetails('Sneakers', 'Cool shoes', 99.99, 'SKU-001')
    ->addVariant('Red / Size 42', 99.99, 50)
    ->addVariant('Blue / Size 43', 104.99, 30)
    ->addShippingMethod('Standard Delivery', 5.00)
    ->build();
```

---

## The 4 Steps

| Step | Method | Description |
|------|--------|-------------|
| 1 | `setDetails()` | Product name, description, price, SKU |
| 2 | `addVariant()` | Add one or more variants (colour/size/stock) — can be called multiple times |
| 3 | `addShippingMethod()` | Add allowed shipping options — can be called multiple times |
| 4 | `build()` | Assemble and return the finished `Product` object |

---

## Project Structure

```
app/
├── Builders/
│   ├── Contracts/
│   │   └── ProductBuilderInterface.php   ← Step-by-step contract (interface)
│   └── ProductBuilder.php                ← Concrete builder (implementation)
├── DTOs/
│   ├── ProductVariant.php                ← Data object for one variant
│   └── ShippingMethod.php               ← Data object for one shipping method
├── Http/Controllers/
│   └── ProductController.php            ← Demo endpoint controller
└── Models/
    └── Product.php                       ← Product entity + static builder() factory

routes/web.php                            ← GET /products/create
tests/Unit/ProductBuilderTest.php         ← 12 unit tests
```

---

## How Each File Works

### `ProductBuilderInterface.php`
Defines the **contract** — any builder must implement these 4 methods:

```php
interface ProductBuilderInterface
{
    public function setDetails(string $name, string $description, float $price, string $sku): static;
    public function addVariant(string $name, float $price, int $stock): static;
    public function addShippingMethod(string $name, float $cost): static;
    public function build(): Product;
}
```

Each method returns `static` → enables **fluent chaining** (writing `->method()->method()`).

---

### `ProductBuilder.php`
The **concrete builder** — stores data step by step then assembles the product:

```php
class ProductBuilder implements ProductBuilderInterface
{
    // Internal storage for each step
    private ?string $name = null;
    private array $variants = [];
    private array $shippingMethods = [];

    public function setDetails(...): static
    {
        $this->name = $name;   // saves in memory
        return $this;          // returns itself for chaining
    }

    public function addVariant(...): static
    {
        $this->variants[] = new ProductVariant($name, $price, $stock);
        return $this;
    }

    public function build(): Product
    {
        // Guard: step 1 is required
        if ($this->name === null) {
            throw new RuntimeException('Call setDetails() first.');
        }

        // Assemble and return the final Product
        return new Product(
            name: $this->name,
            variants: $this->variants,
            shippingMethods: $this->shippingMethods,
            // ...
        );
    }
}
```

---

### `Product.php`
A **plain PHP class** (not an Eloquent model — no database table):

```php
class Product implements JsonSerializable
{
    public function __construct(
        public readonly string $name,
        public readonly float  $price,
        public readonly array  $variants,
        public readonly array  $shippingMethods,
        // ...
    ) {}

    // Static factory → shortcut to get a builder
    public static function builder(): ProductBuilder
    {
        return new ProductBuilder();
    }
}
```

> **Why no DB?**
> The Builder Pattern is about *constructing objects cleanly* — not about persistence.
> The `Product` object lives in **RAM only**. To save it to a database you would
> extend it as an Eloquent Model and call `$product->save()`.

---

### `ProductVariant.php` & `ShippingMethod.php`
Simple **DTO (Data Transfer Object)** classes — readonly containers for data:

```php
class ProductVariant
{
    public function __construct(
        public readonly string $name,
        public readonly float  $price,
        public readonly int    $stock,
    ) {}
}
```

---

### `ProductController.php`
The demo controller that wires everything together:

```php
public function create(): JsonResponse
{
    $product = Product::builder()
        // Step 1
        ->setDetails('Classic Sneakers', 'All-day comfort.', 99.99, 'SKU-SNEAKER-001')
        // Step 2
        ->addVariant('Red / Size 42',   99.99,  50)
        ->addVariant('Blue / Size 43', 104.99,  30)
        ->addVariant('Black / Size 41', 94.99,  20)
        // Step 3
        ->addShippingMethod('Standard Delivery',  5.00)
        ->addShippingMethod('Express Delivery',  12.00)
        ->addShippingMethod('Store Pickup',       0.00)
        // Step 4
        ->build();

    return response()->json([
        'message' => 'Product created successfully using the Builder pattern.',
        'product' => $product,
    ]);
}
```

---

## Request Flow

```
Browser                 Laravel Router          ProductController
───────                 ──────────────          ─────────────────
GET /products/create ──► matches route ────────► create()
                                                      │
                                               Product::builder()
                                                      │
                                               ->setDetails(...)   ← Step 1
                                                      │
                                               ->addVariant(...)   ← Step 2 (×3)
                                                      │
                                               ->addShippingMethod ← Step 3 (×3)
                                                      │
                                               ->build()           ← Step 4
                                                      │
◄──────────────── JSON response ───────────── response()->json()
```

---

## Running the Project

**1. Install dependencies**
```bash
composer install
```

**2. Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

**3. Run automated tests**
```bash
php artisan test --filter ProductBuilderTest
```

**4. Run the demo endpoint**
```bash
php artisan serve
# Visit: http://127.0.0.1:8000/products/create
```

---

## Automated Tests

12 unit tests covering every step:

```
✓ it stores product details correctly
✓ set details returns the builder for chaining
✓ it adds variants to the product
✓ add variant returns the builder for chaining
✓ product has no variants when none are added
✓ it adds shipping methods to the product
✓ add shipping method returns the builder for chaining
✓ product has no shipping methods when none are added
✓ build returns a product instance
✓ build throws when details have not been set
✓ it builds a fully configured product in one fluent chain
✓ product builder is returned by static factory

Tests: 12 passed (29 assertions)
```

---

## Expected API Response

```json
{
    "message": "Product created successfully using the Builder pattern.",
    "product": {
        "name": "Classic Sneakers",
        "description": "A comfortable all-day sneaker available in multiple colours.",
        "price": 99.99,
        "sku": "SKU-SNEAKER-001",
        "variants": [
            { "name": "Red / Size 42",   "price": 99.99,  "stock": 50 },
            { "name": "Blue / Size 43",  "price": 104.99, "stock": 30 },
            { "name": "Black / Size 41", "price": 94.99,  "stock": 20 }
        ],
        "shipping_methods": [
            { "name": "Standard Delivery", "cost": 5  },
            { "name": "Express Delivery",  "cost": 12 },
            { "name": "Store Pickup",      "cost": 0  }
        ]
    }
}
```

---
