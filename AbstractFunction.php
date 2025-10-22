<?php

require_once "data/Animal.php";

use Data\{Animal, Cat, Dog};

$cat = new Cat();
$cat->name = "putri";
$cat->run();

$dog = new Dog();
$dog->name = "daniel";
$dog->run();
