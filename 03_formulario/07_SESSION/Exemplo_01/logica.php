
<?php
session_start();

$_SESSION['nome'] = "Ana";
$_SESSION['curso'] = "Desenvolvimento De Sistemas";

echo "<h4> Primeiro PRINT </h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// criar uma lista e adicionando valores
// igual o append do python

$_SESSION['turma'][] = [
    "nome" => "Maria",
    "curso" => "ADS"
];

echo "<h4> Segundo PRINT </h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<a href='deletar.php'> Apagar </a>";
echo "<a href='view_relatorio.php'> Exiir Dados</a>";
?>
