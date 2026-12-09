<?php
declare(strict_types=1);

abstract class Product
{
    public function __construct(
        protected string $title,
        protected float $price
    ) {}

    abstract public function getDeliveryCost(): float;
    abstract public function getCategory(): string;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    // Использует абстрактный метод наследника
    public function getTotalPrice(): float
    {
        return $this->price + $this->getDeliveryCost();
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
        return $this->price >= 1000 ? 0 : 300;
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
        return max($this->price * 0.05, 500);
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
        return 0;
    }
}

function printCart(array $products): void
{
    $sum = 0;
    foreach ($products as $p) {
        echo "Название: " . $p->getTitle() . "\n";
        echo "Категория: " . $p->getCategory() . "\n";
        echo "Цена: " . number_format($p->getPrice(), 2, '.', ' ') . " руб.\n";
        echo "Доставка: " . number_format($p->getDeliveryCost(), 2, '.', ' ') . " руб.\n";
        echo "Итого: " . number_format($p->getTotalPrice(), 2, '.', ' ') . " руб.\n\n";
        $sum += $p->getTotalPrice();
    }
    echo "Общая сумма корзины: " . number_format($sum, 2, '.', ' ') . " руб.\n";
}

printCart([
    new Book("PHP для начинающих", 850),
    new Appliance("Чайник", 3000),
    new DigitalProduct("Электронная подписка", 499),
]);
