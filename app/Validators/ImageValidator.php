<?php

namespace Validators;

use Src\Validator\AbstractValidator;

class ImageValidator extends AbstractValidator
{
   protected string $message = 'Field :field must be an image';

   public function rule(): bool
   {
       //Поле не передано или файл не выбран — проверять нечего (фото необязательно)
       if ($this->value === null || $this->value === '') {
           return true;
       }
       if (!is_array($this->value)) {
           return false;
       }
       $error = $this->value['error'] ?? UPLOAD_ERR_NO_FILE;
       if ($error === UPLOAD_ERR_NO_FILE) {
           return true;
       }
       if ($error !== UPLOAD_ERR_OK) {
           return false;
       }
       $tmp = $this->value['tmp_name'] ?? '';
       if ($tmp === '' || !is_uploaded_file($tmp)) {
           return false;
       }
       if (!@getimagesize($tmp)) {
           return false;
       }
       if (($this->value['size'] ?? 0) > 2 * 1024 * 1024) {
           return false;
       }
       return true;
   }
}
