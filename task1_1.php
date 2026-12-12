<?php

declare(strict_types=1);

abstract class Figure
{
    abstract public function area(): float;

    abstract public function perimeter(): float;

    public function info(): string
    {
        $className = static::class;
        $s = $this->area();
        $p = $this->perimeter();

        return sprintf("%s: S = %.2f, P = %.2f", $className, $s, $p);
    }

    public static function compareByArea(Figure $a, Figure $b): int
    {
        $areaA = $a->area();
        $areaB = $b->area();

        if ($areaA < $areaB) {
            return -1;
        }
        if ($areaA > $areaB) {
            return 1;
        }
        return 0;
    }
}

class Square extends Figure
{
    public function __construct(
        private float $side
    ) {
        if ($this->side <= 0) {
            throw new InvalidArgumentException("Сторона квадрата должна быть больше 0");
        }
    }

    public function area(): float
    {
        return $this->side * $this->side;
    }

    public function perimeter(): float
    {
        return 4 * $this->side;
    }
}

class Triangle extends Figure
{
    public function __construct(
        private float $a,
        private float $b,
        private float $c
    ) {
        if ($this->a <= 0 || $this->b <= 0 || $this->c <= 0) {
            throw new InvalidArgumentException("Стороны треугольника должны быть положительными");
        }
        if (
            ($this->a + $this->b <= $this->c) ||
            ($this->a + $this->c <= $this->b) ||
            ($this->b + $this->c <= $this->a)
        ) {
            throw new InvalidArgumentException("Треугольник с такими сторонами не существует");
        }
    }

    public function area(): float
    {
        // Формула Герона: S = sqrt(p * (p - a) * (p - b) * (p - c)), где p - полупериметр
        $semiPerimeter = $this->perimeter() / 2;
        $underRoot = $semiPerimeter
            * ($semiPerimeter - $this->a)
            * ($semiPerimeter - $this->b)
            * ($semiPerimeter - $this->c);

        return sqrt(max(0.0, $underRoot));
    }

    public function perimeter(): float
    {
        return $this->a + $this->b + $this->c;
    }
}

class Circle extends Figure
{
    public function __construct(
        private float $radius
    ) {
        if ($this->radius <= 0) {
            throw new InvalidArgumentException("Радиус должен быть больше 0");
        }
    }

    public function area(): float
    {
        return M_PI * ($this->radius ** 2);
    }

    public function perimeter(): float
    {
        return 2 * M_PI * $this->radius;
    }
}

// Попытка создать объект абстрактного класса напрямую:
// $f = new Figure();
// Результат: Fatal error: Uncaught Error: Cannot instantiate abstract class Figure.
// Абстрактный класс нельзя создать через new — он нужен только как база для наследников.

$figures = [
    new Circle(5),
    new Square(3),
    new Triangle(6, 8, 10),
    new Square(6),
];

echo "До сортировки:" . PHP_EOL;
foreach ($figures as $fig) {
    echo " - " . $fig->info() . PHP_EOL;
}

usort($figures, [Figure::class, 'compareByArea']);

echo PHP_EOL . "После сортировки по площади (по возрастанию):" . PHP_EOL;
foreach ($figures as $fig) {
    echo " - " . $fig->info() . PHP_EOL;
}