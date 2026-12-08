<?php

function orderAndCleanDataReceived(array $dataArray): array {
    $dataArrayTemp  = [];

    if (sizeof($dataArray) != 1) {
        $countSizeArray =  sizeof($dataArray);

        foreach ($dataArray as $itens) {
            $arrayTemp[] = $itens;
            foreach ($arrayTemp as $content) {
                array_push($dataArrayTemp, $content);
            }
        }
    }

    var_dump($dataArrayTemp);
    return $dataArrayTemp;
}
