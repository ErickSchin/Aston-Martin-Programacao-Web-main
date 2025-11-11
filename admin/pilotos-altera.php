<?php
// O 'admin/index.php' já carregou o config.

$id = $_POST['id'];
$nome = $_POST['nome'];
$nacionalidade = $_POST['nacionalidade'];
$numero_carro = $_POST['numero_carro'];

// MUDANÇA 1: UPDATE na tabela 'pilotos' com as colunas corretas
$sql = "UPDATE pilotos SET nome='$nome', nacionalidade='$nacionalidade', numero_carro='$numero_carro' WHERE id=$id";

// MUDANÇA 2: Usa a variável '$conexao'
if(mysqli_query($conexao, $sql)) {
    echo "Piloto alterado com sucesso! <a href='?pg=pilotos-admin'>Voltar</a>";
} else {
    // MUDANÇA 3: Usa a variável '$conexao'
    echo "Erro ao alterar piloto: " . mysqli_error($conexao);
}
?>