<?php

require_once "data/Person.php";

$eko = new Person("jeno", "jeyun");
$eko->name = "jeno";
$eko->sayHello("jeyun");

$joko = new Person("jeno", "miska");
$joko->name = "jeno";
$joko->sayHello(null);

$eko->info();
$joko->info();