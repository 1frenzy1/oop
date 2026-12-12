<?php

declare(strict_types=1);

trait DiscountableTrait
{
    protected float $discountPercent = 0.0;

    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0.0 || $percent > 90.0) {
            throw new InvalidArgumentException("Скидка должна быть в диапазоне от 0 до 90%, передано: {$percent}%");
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        $base = $this->getBasePrice();
        return $base * (1.0 - ($this->discountPercent / 100.0));
    }

    public function getDiscountInfo(): string
    {
        $base = $this->getBasePrice();
        $final = $this->getFinalPrice();
        $percentFormatted = rtrim(rtrim(number_format($this->discountPercent, 2, '.', ''), '0'), '.');
        if ($percentFormatted === '') {
            $percentFormatted = '0';
        }

        return sprintf("Скидка %s%%: %.2f руб. -> %.2f руб.", $percentFormatted, $base, $final);
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(
        private string $title,
        private float $basePrice
    ) {}

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(
        private string $planName,
        private float $monthlyPrice,
        private int $months
    ) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

$course = new Course("Основы PHP и ООП", 1000.0);
$course->setDiscount(15);

$sub = new Subscription("Pro-аккаунт", 500.0, 6);
$sub->setDiscount(20);

echo "Курс: " . $course->getDiscountInfo() . PHP_EOL;
echo "Подписка: " . $sub->getDiscountInfo() . PHP_EOL;

echo PHP_EOL . "Проверка недопустимой скидки (95%):" . PHP_EOL;
try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo "Перехвачено исключение: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "Проверка через class_uses():" . PHP_EOL;
echo "Course uses: " . implode(", ", array_keys(class_uses($course))) . PHP_EOL;
echo "Subscription uses: " . implode(", ", array_keys(class_uses($sub))) . PHP_EOL;