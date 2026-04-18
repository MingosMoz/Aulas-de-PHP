<?php

namespace Application;

class Form
{

}

namespace Components;
class Form
{

}

echo "<pre>";
var_dump(new Form); "<br>";

var_dump(new \Components\Form); echo "<br>";
var_dump(new \Application\Form); echo "<br>";
var_dump(new \SplFileInfo('/modulo6/09-Namespace')); echo "<br>";