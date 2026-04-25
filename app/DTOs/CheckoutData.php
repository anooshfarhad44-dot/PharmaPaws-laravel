<?php

namespace App\DTOs;

class CheckoutData
{
    public function __construct(
        public readonly string $customerName,
        public readonly string $customerEmail,
        public readonly ?string $customerPhone,
        public readonly string $shippingAddress,
        public readonly string $shippingCity,
        public readonly ?string $shippingState,
        public readonly string $shippingPostalCode,
        public readonly string $shippingCountry,
        public readonly ?string $notes = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            customerName: $data['customer_name'],
            customerEmail: $data['customer_email'],
            customerPhone: $data['customer_phone'] ?? null,
            shippingAddress: $data['shipping_address'],
            shippingCity: $data['shipping_city'],
            shippingState: $data['shipping_state'] ?? null,
            shippingPostalCode: $data['shipping_postal_code'],
            shippingCountry: $data['shipping_country'] ?? 'US',
            notes: $data['notes'] ?? null,
        );
    }

    public function toOrderArray(): array
    {
        return [
            'customer_name' => $this->customerName,
            'customer_email' => $this->customerEmail,
            'customer_phone' => $this->customerPhone,
            'shipping_address' => $this->shippingAddress,
            'shipping_city' => $this->shippingCity,
            'shipping_state' => $this->shippingState,
            'shipping_postal_code' => $this->shippingPostalCode,
            'shipping_country' => $this->shippingCountry,
            'notes' => $this->notes,
        ];
    }
}
