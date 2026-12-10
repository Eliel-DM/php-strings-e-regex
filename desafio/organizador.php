<?php

function orderAndCleanDataReceived(array $dataArray): array {

    // Organizando as strings de forma individual em um array;

    $dataArrayOrder = [];
    foreach ($dataArray as $itens) {
        $partesDeItens = array_filter(explode(';', $itens));
        $dataArrayOrder = array_merge($dataArrayOrder, $partesDeItens);
    }
    // Organizando agora a String em um array de chave e valor 

    $chaves = ['nome completo', 'email', 'telefone', 'URL', 'senha', 'observacao'];
    $dataArrayOrderResult = [];

    foreach ($dataArrayOrder as $linha) {
        $valores = explode(',', $linha, 6);
        $valores = array_map('trim', $valores);
        $dataArrayOrderResult[] = array_combine($chaves, $valores);
    }

    return $dataArrayOrderResult;
}

function checkBadWords(string $palpite): bool {
    $texto = urlencode($palpite);

    /*
    A API retornou TRUE mesmo assim, então essa parte do código ficará comentada (É possível inserir palavras personalizadas).

    $palavrasProibidas = ['caramba', 'droga'];
    $extras = urlencode(implode(',', $palavrasProibidas));
     */

    $url = "http://www.purgomalum.com/service/containsprofanity?text={$texto}&add={}";
    $temPalavrao = file_get_contents($url);

    if ($temPalavrao) {
        return true;
    } else {
        return false;
    }
}
