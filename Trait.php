<?php

require_once "data/SayGoodBye.php";

use Data\Traits\{Person, SayHello, SayGoodBye};

$person = new Person();
$person->goodBye("jeska");
$person->hello("yasmin");

$person->name = "rayaw";
var_dump($person);

$person->run();