<?php

$texto = 'Texto com qualquer coia poxa e caramba';
echo str_replace(['poxa', 'caramba'], ['***', 'c'], $texto) . PHP_EOL;


echo strtr($texto, 'poxa', '***');
