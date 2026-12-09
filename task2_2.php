<?php
declare(strict_types=1);

interface ValidatorInterface
{
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}

interface NamedInterface
{
    public function getName(): string;
}

class MinLengthValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private int $minLength) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value) || mb_strlen($value) < $this->minLength) {
            $this->error = "Длина должна быть не меньше {$this->minLength} символов";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return 'Минимальная длина';
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function __construct(private float $min, private float $max) {}

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_numeric($value) || $value < $this->min || $value > $this->max) {
            $this->error = "Число должно быть в диапазоне [{$this->min}, {$this->max}]";
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return 'Диапазон';
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $error = '';

    public function validate(mixed $value): bool
    {
        $this->error = '';
        if (!is_string($value) || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->error = 'Некорректный адрес почты';
            return false;
        }
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->error;
    }

    public function getName(): string
    {
        return 'Email';
    }
}

// $validators — массив объектов, реализующих оба интерфейса
function runValidation(array $validators, mixed $value): bool
{
    $allOk = true;
    foreach ($validators as $v) {
        if ($v->validate($value)) {
            echo "  " . $v->getName() . ": OK\n";
        } else {
            echo "  " . $v->getName() . ": ошибка - " . $v->getErrorMessage() . "\n";
            $allOk = false;
        }
    }
    return $allOk;
}

$tests = [
    ['Логин',   [new MinLengthValidator(5)],   ['ivan123', 'ivan']],
    ['Возраст', [new RangeValidator(18, 99)],  [25, 12, 150]],
    ['Почта',   [new EmailValidator()],        ['user@mail.com', 'user@@mail']],
];

foreach ($tests as [$title, $validators, $values]) {
    echo "=== $title ===\n";
    foreach ($values as $value) {
        echo "Значение: $value\n";
        $ok = runValidation($validators, $value);
        echo $ok ? "  Итог: прошло\n" : "  Итог: не прошло\n";
    }
    echo "\n";
}
