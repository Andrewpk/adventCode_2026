<?php

$handle = fopen("./day1/IDS.txt","r");

if($handle) {
    $idTotals = [];
    while(($line = fgets($handle)) !== false) {
        empty($idTotals[$line]) ? $idTotals[$line] = 1 : $idTotals[$line]++;
    }
    fclose($handle);
    arsort($idTotals);
    $topIds = array_slice($idTotals,0,3, true);
    $bottomIds = array_slice($idTotals,-3, null, true);

    echo "Top IDs:\n";
    foreach($topIds as $topId => $count) { printf("ID: %d, Count: %d\n", $topId, $count); }
    echo "\n";

    echo "Bottom IDs:\n";
    foreach($bottomIds as $bottomId => $count) { printf("ID: %d, Count: %d\n", $bottomId, $count); }
    echo "\n";

    $topIds = array_keys($topIds);
    $bottomIds = array_keys($bottomIds);

    $topValue = $topIds[0] * $topIds[1] * $topIds[2];
    $bottomValue = $bottomIds[0] * $bottomIds[1] * $bottomIds[2];

    printf("Top ID value calculation: %d * %d * %d = %d \n", $topIds[0], $topIds[1], $topIds[2], $topValue);
    printf("Bottom ID value calculation: %d * %d * %d = %d \n", $bottomIds[0], $bottomIds[1], $bottomIds[2], $bottomValue);
} else {
    print("Error opening file");
}
