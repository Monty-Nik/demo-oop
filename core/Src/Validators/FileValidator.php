<?php
namespace Src\Validators;

use Src\Validator\AbstractValidator;

class FileValidator extends AbstractValidator
{
    protected string $message = 'Поле :field должно быть файлом';

    public function rule(): bool
    {
        if (empty($this->value['tmp_name'])) return false;
        return is_uploaded_file($this->value['tmp_name']);
    }
}