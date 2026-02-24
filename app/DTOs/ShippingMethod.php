<?php

namespace App\DTOs;

class ShippingMethod
{
    public function __construct(
        public readonly string $name,
        public readonly float  $cost,
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'cost' => $this->cost,
        ];
    }
}
