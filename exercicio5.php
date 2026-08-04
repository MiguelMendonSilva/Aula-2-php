<?php
$idade = intval($_GET['idade']);
$membro = $_GET['membro'];
$convidado = $_GET['convidado'];

if ($idade >=18 && $membro == 'Sim'){
    echo "Entrada permitida";

    } elseif($idade >=18 && $convidado == 'Sim'){
        echo "Entrada permitida";  
    }
    else{
        echo "Entrada negada";
    }

?>