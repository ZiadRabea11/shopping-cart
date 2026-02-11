<?php

class Cart
{
    private string $sessionKey = 'cart';

    public function __construct()
    {
        if (!isset($_SESSION[$this->sessionKey])) {
            $_SESSION[$this->sessionKey] = [];
        }
    }

    public function add(int $productId, int $qty = 1, float $price = 0): void
    {
        if (isset($_SESSION[$this->sessionKey][$productId])) {
            $_SESSION[$this->sessionKey][$productId]['qty'] += $qty;
        } else {
            $_SESSION[$this->sessionKey][$productId] = [
                'qty' => $qty,
                'price' => $price
            ];
        }
    }

    public function update(int $productId, int $qty): void
    {
        if (isset($_SESSION[$this->sessionKey][$productId])) {
            if ($qty <= 0) {
                unset($_SESSION[$this->sessionKey][$productId]);
            } else {
                $_SESSION[$this->sessionKey][$productId]['qty'] = $qty;
            }
        }
    }

    public function remove(int $productId): void
    {
        unset($_SESSION[$this->sessionKey][$productId]);
    }

    public function getItems(): array
    {
        return $_SESSION[$this->sessionKey];
    }

    public function clear(): void
    {
        $_SESSION[$this->sessionKey] = [];
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->getItems() as $item) {
            $total += $item['qty'] * $item['price'];
        }
        return $total;
    }
}
