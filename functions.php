<?php

require_once 'classes/poesia.class.php';
$poesia = Poesia::getInstance();
$poesia->setup();

require_once 'classes/barra.class.php';
$barra = Barra::getInstance();
$barra->setup();

require_once 'classes/home.class.php';
$home = Home::getInstance();
$home->setup();
