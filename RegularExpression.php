<?php

$matches = [];
$result = preg_match_all("/eko|awan|edy/i", "jioooo everza wokola", $matches);

var_dump($result);
var_dump($matches);

$result = preg_replace("/loveyou|jipoi/i", "***", "lovyou we");

var_dump($result);

$result = preg_split("/[\s,-]/", "jenio pwiyipon");

var_dump($result);