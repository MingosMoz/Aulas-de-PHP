<?php

namespace App;

class Radio extends Boolean {
    public function render(): string {
        return "<input type=\"radio\" name=\"{$this->name}\" />";
    }
}