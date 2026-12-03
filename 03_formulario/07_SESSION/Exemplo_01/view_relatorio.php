<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exibir dados</title>
</head>
<body>
    <h1>Relátorio da Session</h1>
    <!-- Dados Simples> nome e curso -->
    <!-- Tratamento de erro, caso nao existir nada na session -->
     <?php if(isset($_SESSION['nome'])) : ?>
        <p>Nome: <?= $_SESSION['nome'] ?></p>
        <br>
        <p>Curso: <?= $_SESSION['curso'] ?></p>
    <?php else: ?>
        <p>Nenhum nome Encontrado</p>
    <?php endif; ?>
    <!-- Lista dos alunos da turma -->
    <h2>Turma</h2>
    <?php if(isset($_SESSION['turma'])) : ?>
        <!-- count() conta quantas posições existem na lista no caso conta quantos alunos existem na turma -->
         <p>TOtal de alunos: <?=count($_SESSION['turma'])?></p>
         <table>
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Nome</th>
                    <th>Curso</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($_SESSION['turma'] as $id => $aluno) : ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $aluno['nome'] ?></td>
                        <td><?= $curso['curso'] ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
         </table>
    <?php else: ?>
        <p>Nenhum aluno Encontrado</p>
    <?php endif; ?>
</body>
</html>