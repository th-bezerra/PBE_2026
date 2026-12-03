<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playlist Relatório</title>
</head>
<body>
    <?php if (isset($_SESSION['nome']) ): ?>
        <p>Usuário: <?= $_SESSION['nome'] ?></p>
        <p>Plano: <?= $_SESSION['plano'] ?></p>
    <?php else: ?>
        <p>Nenhum usuário guardado na session.</p>
    <?php endif; ?>

    <h2>Playlist</h2>

    <?php if (isset($_SESSION['playlist']) ): ?>
        <p>Total de músicas: <?= count($_SESSION['playlist']) ?></p>

        <table border="1">
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Música</th>
                    <th>Artista</th>
                    <th>Duração</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['playlist'] as $posicao => $musica): ?>
                    <tr>
                        <td><?= $posicao ?></td>
                        <td><?= $musica['titulo'] ?></td>
                        <td><?= $musica['artista'] ?></td>
                        <td><?= $musica['duracao'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Playlist vazia.</p>
    <?php endif; ?>

    <br>
    <a href="logica.php">Rodar o logica.php de novo</a>
</body>
</html>
