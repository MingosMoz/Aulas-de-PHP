<?php

namespace Library\Widgets;

class Field {
    public $name;

    public function __construct() {
        $this->name = "Campo de exemplo";
    }

    public function render() {
        return "<input type='text' name='{$this->name}' />";
    }
}
