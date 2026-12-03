
<?php
session_start();

$id = $_GET['id'];

// session_destroy();

$_SESSION['nome'] = $nome;
$_SESSION['plano'] = $plano;

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

$_SESSION["playlist"] = [
    [
        'titulo' => 'Cheia de Manias',
        'artista' => 'Raça Negra',
        'duracao' => '3:30'
    ],
    [
        'titulo' => 'Garota de Ipanema',
        'artista' => 'Tom Jobim & Vinícius de Moraes',
        'duracao' => '4:02'
    ],
    [
        'titulo' => 'Anna Júlia',
        'artista' => 'Los Hermanos',
        'duracao' => '3:32'
    ]
];

echo "<pre>";
print_r($_SESSION);
echo "</pre>";


unset($_SESSION['playlist'][1]);

echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<a href='view_relatorio.php.'>Ver o relatório</a>"
?>
 