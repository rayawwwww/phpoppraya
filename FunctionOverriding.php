<?php

require_once "data/Manager.php";

$manager = new Manager();
$manager->name = "jiko";
$manager->sayHello("jiko");

$vp = new VicePresident();
$vp->name = "sara";
$vp->sayHello("sipo");
