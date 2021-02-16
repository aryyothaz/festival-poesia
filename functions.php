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

require_once 'classes/libros.class.php';
$libros = Libros::getInstance();
$libros->setup();

require_once 'classes/videos.class.php';
$videos = Videos::getInstance();
$videos->setup();

require_once 'classes/blog.class.php';
$blog = Blog::getInstance();
$blog->setup();

require_once 'classes/programacion.class.php';
$programacion = Programacion::getInstance();
$programacion->setup();
