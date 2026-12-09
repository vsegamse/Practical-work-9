<?php
declare(strict_types=1);

trait DiscountableTrait
{
    private float $discountPercent = 0;

    // Класс, использующий трейт, обязан реализовать этот метод
    abstract public function getBasePrice(): float;

    public function setDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 90) {
            throw new InvalidArgumentException("Скидка должна быть от 0 до 90, получено: $percent");
        }
        $this->discountPercent = $percent;
    }

    public function getFinalPrice(): float
    {
        return $this->getBasePrice() * (1 - $this->discountPercent / 100);
    }

    public function getDiscountInfo(): string
    {
        return sprintf(
            "Скидка %s%%: %.2f руб. → %.2f руб.",
            $this->discountPercent,
            $this->getBasePrice(),
            $this->getFinalPrice()
        );
    }
}

class Course
{
    use DiscountableTrait;

    public function __construct(private float $price) {}

    public function getBasePrice(): float
    {
        return $this->price;
    }
}

class Subscription
{
    use DiscountableTrait;

    public function __construct(private float $monthlyPrice, private int $months) {}

    public function getBasePrice(): float
    {
        return $this->monthlyPrice * $this->months;
    }
}

$course = new Course(1000);
$course->setDiscount(15);
echo "Курс: " . $course->getDiscountInfo() . "\n";

$sub = new Subscription(300, 6);
$sub->setDiscount(20);
echo "Подписка: " . $sub->getDiscountInfo() . "\n";

try {
    $course->setDiscount(95);
} catch (InvalidArgumentException $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}

echo "\nclass_uses(Course):\n";
print_r(class_uses($course));
echo "class_uses(Subscription):\n";
print_r(class_uses($sub));
