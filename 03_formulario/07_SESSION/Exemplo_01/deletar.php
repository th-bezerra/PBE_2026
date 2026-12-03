
<?php

session_start();

// remover da lista
// remover apenas um item
// unset($_SESSION['nome']); // Remove um nome da lista
// unset($_SESSION['turma'][1]); // Remove UM item da lista

session_destroy(); // Apagar tudo de uma vez

echo "<h4>Após Remover</h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

?>
