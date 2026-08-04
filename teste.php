<?php
$velocidade = intval($_GET['velocidade']);
$limite = intval($_GET['limite']);

if ($velocidade > $limite){
    echo "Gerar multa";
    } else {
        echo "Direção Segura";
    }

?>