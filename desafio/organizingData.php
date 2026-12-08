<?php

function orderAndCleanDataReceived(array $dataArray): array {

    // Mesmo caso haja strings de nomes em diferentes objetos, o código abaixo remove as partes vazias e faz um merge para um único array principal. 

    $dataArrayOrder = [];
    foreach ($dataArray as $itens) {
        $partesDeItens = array_filter(explode(';', $itens));
        $dataArrayOrder = array_merge($dataArrayOrder, $partesDeItens);
    }

    var_dump($dataArrayOrder);
    return $dataArrayOrder;
}
