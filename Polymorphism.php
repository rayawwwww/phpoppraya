<?php

require_once "data/Programmer.php";

$company = new Company();
$company->programmer = new Programmer("jiska");
var_dump($company);

$company->programmer = new BackendProgrammer("siyako");
var_dump($company);

$company->programmer = new FrontendProgrammer("elmira");
var_dump($company);

sayHelloProgrammer(new Programmer("ego"));
sayHelloProgrammer(new BackendProgrammer("ego"));
sayHelloProgrammer(new FrontendProgrammer("ego"));