<?php

namespace Validators;

use Src\Validator\AbstractValidator;

class RangeValidator extends AbstractValidator
{
   protected string $message = 'Field :field is out of range';

   public function rule(): bool
   {
       if (!is_numeric($this->value)) {
           return false;
       }
       $value = (float)$this->value;
       $min = $this->args[0] ?? null;
       $max = $this->args[1] ?? null;
       if ($min !== null && $value < (float)$min) {
           return false;
       }
       if ($max !== null && $value > (float)$max) {
           return false;
       }
       return true;
   }
}
