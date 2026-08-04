<?php
$ano = intval($_GET['ano']);
$idade = 2026 - $ano;

echo "Idade atual: ". + $idade;
echo "<br>";
echo "Sua idade em 2027 será: ". + ++$idade;

?>
</html>