<?php

require_once "data/Manager.php";

$manager = new Manager();
$manager->name = "sipa";
$manager->sayHello("rayaw");

$vp = new VicePresident();
$vp->name = "jeko";
$vp->sayHello("jejep");
