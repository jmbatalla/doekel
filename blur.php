<?php
header('Content-type: image/jpeg');

$image = new Imagick(@$_REQUEST["imagen"]);

$image->blurImage(20,25);
echo $image;

?>