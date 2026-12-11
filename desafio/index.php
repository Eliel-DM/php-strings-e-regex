<?php

declare(strict_types=1);

include_once __DIR__ . "/organizador.php";


$dataArray = [
  ' Ana Silva , ana.SILVA@empresa.com.br , (21) 99999-8888 , https://site.com.br/ , abc123 , Gostei do produto, poxa muito legal ;
  Bruno Dias , bruno#dias-empresa.com.br , (24) 2222-2222 , http://site.com.br/ , senhaForte123 , Atendimento caramba ruim ;
  Carla Souza , carla@empresa.com.br , (11) 333-4444 , https://empresa.com.br/ , 12345678 , Tudo ok ;',
  'Diego Oliveira , diego.oliveira@empresa.com.br , (31) 98888-7777 , https://loja.empresa.com.br/ , Seguranca2026! , Entrega rápida, mas a caixa veio amassada ;
  Elena Costa , elena.costa@empresa..com , (41) 3456-7890 , ftp://site.com.br/ , 1234 , Produto horrível, que droga de serviço ;'
];

$arrayOrganizado = orderAndCleanDataReceived($dataArray);


foreach ($arrayOrganizado as $dadosPorPessoa) {
  $resultadoFinal = formatOutputMessage($dadosPorPessoa);
  echo $resultadoFinal . PHP_EOL;
}
