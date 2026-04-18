<?php
namespace App\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Post
{
    public string $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }
}