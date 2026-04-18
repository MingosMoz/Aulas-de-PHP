<?php

namespace App;

class Transaction
{
    //** @var Customer */
    private $customer;

    /** @var float */
    private $amount;

    /**
     * @param Customer[] $arr
     */

    public function foo(array $arr)
    {
       
        foreach($arr as $obj) {
            $obj->name;
        }
    }
    
}