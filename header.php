<!DOCTYPE html>
<html>

<head>
	<title id="pageTitle">Poesia</title>
	<meta id="viewport" name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1.5, viewport-fit=cover">
	<?php
	wp_head();
	?>
</head>

<body>
	<?php
	$barra = Barra::getInstance();
	echo $barra->barra();
	?>