<?php
declare(strict_types=1);

// Абстрактный класс: общий шаблон для всех фигур
abstract class Figure
{
    abstract public function area(): float;
    abstract public function perimeter(): float;

    public function info(): string
    {
        return sprintf("%s: S = %.2f, P = %.2f", static::class, $this->area(), $this->perimeter());
    }

    // -1, 0 или 1 в зависимости от сравнения площадей
    public static function compareByArea(Figure $a, Figure $b): int
    {
        return $a->area() <=> $b->area();
    }
}

class Square extends Figure
{
    public function __construct(private float $side) {}

    public function area(): float
    {
        return $this->side ** 2;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(private float $a, private float $b, private float $c) {}

    // Формула Герона
    public function area(): float
    {
        $p = $this->perimeter() / 2;
        return sqrt($p * ($p - $this->a) * ($p - $this->b) * ($p - $this->c));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(private float $radius) {}

    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }

    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius;
    }
}

// $f = new Figure();
// Результат: Fatal error: Cannot instantiate abstract class Figure.
// Абстрактный класс нельзя создать напрямую: в нём есть методы без тела.

$figures = [
    new Circle(3),
    new Square(4),
    new Triangle(3, 4, 5),
    new Square(1.5),
];

usort($figures, Figure::compareByArea(...));

echo "Фигуры по возрастанию площади:\n";
foreach ($figures as $figure) {
    echo $figure->info() . "\n";
}
