<?php

namespace App;

class MissingBillingInfoException extends \Exception
{
    protected $message = 'Missing billing information';
}