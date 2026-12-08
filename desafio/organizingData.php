<?php

function orderAndCleanDataReceived(array $dataArray): array {

    // Organizando as strings de forma individual em um array;

    $dataArrayOrder = [];
    foreach ($dataArray as $itens) {
        $partesDeItens = array_filter(explode(';', $itens));
        $dataArrayOrder = array_merge($dataArrayOrder, $partesDeItens);
    }
    // Organizando agora a String em um array de chave e valor 

    $chaves = ['nome completo', 'e-mail', 'telefone', 'URL', 'senha', 'observação'];
    $dataArrayOrderResult = [];

    foreach ($dataArrayOrder as $linha) {
        $valores = explode(',', $linha, 6);
        $valores = array_map('trim', $valores);
        $dataArrayOrderResult[] = array_combine($chaves, $valores);
    }

    return $dataArrayOrderResult;
}
