<?php

function calculTarif($age){
    $tarifs = [
    'enfant' => 4.50,
    'reduit' => 6.80,
    'normal' => 8.30
];

    if($age < 14){
        $montant = $tarifs['enfant'];
    }
    elseif ($age < 16 || $age > 60) {
        $montant = $tarifs['reduit'];
    }
    else {
        $montant = $tarifs['normal'];
    }
    return $montant;
}

?>
