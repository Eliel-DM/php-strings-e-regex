<?php

$telefones = ['(24) 9999 - 0000', '(21) 99999 - 9999', '(24) 2222 - 2222'];

foreach ($telefones as $telefone) {
    $regex = '/^\(([0-9]{2}\)) (9?[0-9]{4} - [0-9]{4})$/';
    $telefoneValido = preg_match(
        $regex,
        $telefone,
        $correspondencia,

    );


    if ($telefoneValido) {
        echo 'Telefone Válido' . PHP_EOL;
    } else {
        echo 'Telefone Inválido' . PHP_EOL;
    }

    echo preg_replace(
        $regex,
        '(XX) \2',
        $telefone
    ) . PHP_EOL;
}
