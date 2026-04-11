<?php
namespace Src\Validators;

use Src\Validator\AbstractValidator;

class MaxLengthValidator extends AbstractValidator
{
    protected string $message = 'Поле :field не должно превышать :max символов';

    public function rule(): bool
    {
        $max = $this->args[0] ?? 255;
        return strlen($this->value) <= $max;
    }

    protected function messageError(): string
    {
        $this->messageKeys[':max'] = $this->args[0] ?? 255;
        return parent::messageError();
    }
}