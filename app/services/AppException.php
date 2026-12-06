<?php
class AppException extends Exception
{
    public $errors;

    public function __construct($message, $code = 400, $errors = [])
    {
        parent::__construct($message, $code);
        $this->errors = $errors;
    }
}
