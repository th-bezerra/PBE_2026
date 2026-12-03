
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório da Agenda</title>
</head>
<body>

    <h1>Agenda de Contatos</h1>

    <?php if (isset($_SESSION["ultimo"])) { ?>

        <p>Último contato cadastrado: 
            <?php echo $_SESSION["ultimo"]; ?>
        </p>

    <?php } ?>

    <?php if (empty($_SESSION["contatos"])) { ?>

        <p>Agenda vazia.</p>

    <?php } else { ?>

        <table border="1">

            <tr>
                <th>Posição</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Categoria</th>
                <th>Excluir</th>
            </tr>

            <?php foreach ($_SESSION["contatos"] as $posicao => $contato) { ?>

                <tr>
                    <td><?php echo $posicao; ?></td>
                    <td><?php echo $contato["nome"]; ?></td>
                    <td><?php echo $contato["telefone"]; ?></td>
                    <td><?php echo $contato["categoria"]; ?></td>
                    <td>
                        <a href="excluir.php?id=<?php echo $posicao; ?>">
                            Excluir
                        </a>
                    </td>
                </tr>

            <?php } ?>

        </table>

    <?php } ?>

    <br>

    <a href="view.php">Cadastrar outro contato</a>

    <br><br>

    <a href="limpar.php">Limpar agenda inteira</a>

</body>
</html>
