<?php

namespace Validators;

use DateTime;
use Src\Validator\AbstractValidator;

class DateValidator extends AbstractValidator
{
   protected string $message = 'Field :field must be a date';

   public function rule(): bool
   {
       $value = (string)$this->value;
       if ($value === '') {
           return true;
       }
       $date = DateTime::createFromFormat('Y-m-d', $value);
       return $date && $date->format('Y-m-d') === $value;
   }
}
