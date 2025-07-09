<?php
$path = __DIR__;
$items = scandir($path);
foreach ($items as $item) {
    echo $item . "<br>";
}