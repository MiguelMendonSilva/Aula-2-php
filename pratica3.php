<?php
$idade = intval($_GET['idade']);

if ($idade >= 18) {
    echo "Idade maior ou igual a 18";
    }
    else{
        echo "Idade menor que 18";
    }


?>