<?php

    require_once 'Game.php';
    require_once 'VideoGame.php';

    $v = new VideoGame;
    $v->adcGame('CS GO');

    unset($v);

    echo '<pre>';
    var_dump($v);
    echo '</pre>';

?>