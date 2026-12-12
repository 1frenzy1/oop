<?php

declare(strict_types=1);

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {
        if ($this->price < 0) {
            throw new InvalidArgumentException("Цена товара не может быть отрицательной");
        }
    }

    abstract public function getDeliveryCost(): float;

    abstract public function getCategory(): string;

    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}

class Book extends Product
{
    public function getCategory(): string
    {
        return "Книги";
    }

    public function getDeliveryCost(): float
    {
        return $this->price >= 1000.0 ? 0.0 : 300.0;
    }
}

class Appliance extends Product
{
    public function getCategory(): string
    {
        return "Бытовая техника";
    }

    public function getDeliveryCost(): float
    {
        $fivePercent = $this->price * 0.05;
        return max(500.0, $fivePercent);
    }
}

class DigitalProduct extends Product
{
    public function getCategory(): string
    {
        return "Цифровой товар";
    }

    public function getDeliveryCost(): float
    {
        return 0.0;
    }
}

/**
 * @param Product[] $products
 */
function printCart(array $products): void
{
    $totalCart = 0.0;

    foreach ($products as $index => $product) {
        $num = $index + 1;
        $delivery = $product->getDeliveryCost();
        $total = $product->getTotalPrice();
        $totalCart += $total;

        echo sprintf(
            "%d. %s [%s] — цена: %.2f руб., доставка: %.2f руб., итог: %.2f руб.%s",
            $num,
            $product->getTitle(),
            $product->getCategory(),
            $product->getPrice(),
            $delivery,
            $total,
            PHP_EOL
        );
    }

    echo "----------------------------------------" . PHP_EOL;
    echo sprintf("Итого за всю корзину: %.2f руб.%s", $totalCart, PHP_EOL);
}

$cart = [
    new Book("PHP и проектирование", 850.0),
    new Appliance("Микроволновка", 14000.0),
    new DigitalProduct("Подписка на облако (1 год)", 1990.0),
];

printCart($cart);