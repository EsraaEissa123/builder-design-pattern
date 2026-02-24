<?php

namespace App\DTOs;

class ProductVariant
{
    public function __construct(
        public readonly string $name,
        public readonly float  $price,
        public readonly int    $stock,
    ) {}

    public function toArray(): array
    {
        return [
            'name'  => $this->name,
            'price' => $this->price,
            'stock' => $this->stock,
        ];
    }
}
