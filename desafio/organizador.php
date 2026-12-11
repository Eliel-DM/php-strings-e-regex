<?php

declare(strict_types=1);

function orderAndCleanDataReceived(array $dataArray): array {

    // Organizando as strings de forma individual em um array;

    $dataArrayOrder = [];
    foreach ($dataArray as $itens) {
        $partesDeItens = array_filter(explode(';', $itens));
        $dataArrayOrder = array_merge($dataArrayOrder, $partesDeItens);
    }
    // Organizando agora a String em um array de chave e valor 

    $chaves = ['nome completo', 'email', 'telefone', 'url', 'senha', 'observacao'];
    $dataArrayOrderResult = [];

    foreach ($dataArrayOrder as $linha) {
        $valores = explode(',', $linha, 6);
        $valores = array_map('trim', $valores);
        $dataArrayOrderResult[] = array_combine($chaves, $valores);
    }

    return $dataArrayOrderResult;
}

function checkBadWords(string $observacao): string {
    $texto = urlencode($observacao);


    // Possível inserir palavras personizalidas.
    $palavrasProibidas = ['caramba', 'droga'];
    $extras = urlencode(implode(',', $palavrasProibidas));


    $url = "http://www.purgomalum.com/service/containsprofanity?text=" . urlencode($texto) . "&add={$extras}";
    $temPalavrao = file_get_contents($url);

    if ($temPalavrao == 'true') {
        return "Palpite censurado, palavras indevidas!";
    } else {
        return $observacao;
    }
}

function emailValidador(string $email): string {
    $regex = '/^[a-zA-Z0-9._%+-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/'; // Regex topzera criado pelo gemini

    if (preg_match($regex, $email) === 1) {
        return "O email: $email é válido!";
    } else {
        return "O email: $email é inválido!";
    }
}

function passwordValidator(string $password): string {
    $regex = '/^.{8,}$/u';
    $segura  = preg_match($regex, $password) === 1;

    if ($segura) {
        return "A senha é Forte!";
    } else {
        return "A senha é Fraca!";
    }
}

function urlValidador(string $url): string {
    $url = rtrim($url, '/');
    if ($url == str_starts_with($url, 'https://') && str_ends_with($url, '.br')) {
        return 'URL válida!';
    } else {
        return 'URL inválida!';
    }
}
