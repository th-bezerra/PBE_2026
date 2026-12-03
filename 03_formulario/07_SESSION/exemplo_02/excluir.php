<?php
session_start();
// pega o campo id url
// salva o valor da variavel $id
$id = $_GET['id'];

// remover um item da lista
unset($_SESSION['turma'][$id]);

echo "<h4>  Removendo da Lista </h4>";
// exibir a lista atualizada
require_once "view_relatorio.php";  
?>