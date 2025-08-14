<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $atv1 = $_POST["atv1"];
    $atv2 = $_POST["atv2"];
    $atv3 = $_POST["atv3"];
    $mediaArit;

    $mediaArit = ($atv1 + $atv2 + $atv3) / 3;

    if ($mediaArit >= 7) {
        $mediaArit = ($atv1 + $atv2 + $atv3) / 3;
        echo "Aluno aprovado!";
    } else if ($mediaArit <= 7) {
        echo "Aluno reprovado!";
    }
}

?>