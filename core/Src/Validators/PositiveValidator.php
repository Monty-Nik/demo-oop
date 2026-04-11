<?php
namespace Src\Validators;

use Src\Validator\AbstractValidator;

class PositiveValidator extends AbstractValidator
{
    protected string $message = 'Поле :field должно быть положительным числом';

    public function rule(): bool
    {
        return is_numeric($this->value) && $this->value > 0;
    }
}