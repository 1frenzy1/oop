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
    private string $errorMessage = "";

    public function __construct(
        private int $minLength
    ) {}

    public function getName(): string
    {
        return "Минимальная длина ({$this->minLength})";
    }

    public function validate(mixed $value): bool
    {
        if (!is_string($value)) {
            $this->errorMessage = "Значение должно быть строкой";
            return false;
        }

        if (mb_strlen($value) < $this->minLength) {
            $this->errorMessage = "Длина меньше {$this->minLength} символов";
            return false;
        }

        $this->errorMessage = "";
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }
}

class RangeValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = "";

    public function __construct(
        private int|float $min,
        private int|float $max
    ) {}

    public function getName(): string
    {
        return "Диапазон [{$this->min}..{$this->max}]";
    }

    public function validate(mixed $value): bool
    {
        if (!is_int($value) && !is_float($value)) {
            $this->errorMessage = "Значение должно быть числом";
            return false;
        }

        if ($value < $this->min || $value > $this->max) {
            $this->errorMessage = "Число вне диапазона [{$this->min}, {$this->max}]";
            return false;
        }

        $this->errorMessage = "";
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }
}

class EmailValidator implements ValidatorInterface, NamedInterface
{
    private string $errorMessage = "";

    public function getName(): string
    {
        return "Проверка Email";
    }

    public function validate(mixed $value): bool
    {
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errorMessage = "Некорректный формат email";
            return false;
        }

        $this->errorMessage = "";
        return true;
    }

    public function getErrorMessage(): string
    {
        return $this->errorMessage;
    }
}

/**
 * @param array<int, ValidatorInterface&NamedInterface> $validators
 */
function runValidation(array $validators, mixed $value): bool
{
    $printableValue = is_scalar($value) ? (string)$value : gettype($value);
    echo "Проверка значения: \"{$printableValue}\"" . PHP_EOL;

    $allPassed = true;
    foreach ($validators as $validator) {
        $valid = $validator->validate($value);
        $status = $valid ? "OK" : "ОШИБКА (" . $validator->getErrorMessage() . ")";
        echo "  - {$validator->getName()}: {$status}" . PHP_EOL;

        if (!$valid) {
            $allPassed = false;
        }
    }

    echo "Итог проверки: " . ($allPassed ? "ПРОЙДЕНО" : "НЕ ПРОЙДЕНО") . PHP_EOL . PHP_EOL;
    return $allPassed;
}

// 1. Логин (мин. 5 символов)
$loginValidators = [new MinLengthValidator(5)];
runValidation($loginValidators, "alex_dev");
runValidation($loginValidators, "max");

// 2. Возраст (диапазон 18-99)
$ageValidators = [new RangeValidator(18, 99)];
runValidation($ageValidators, 24);
runValidation($ageValidators, 15);

// 3. Email
$emailValidators = [new EmailValidator()];
runValidation($emailValidators, "student@university.ru");
runValidation($emailValidators, "not-an-email");