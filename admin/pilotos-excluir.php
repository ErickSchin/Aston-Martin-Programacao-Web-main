<?php
// O 'admin/index.php' já carregou o config.

$id = $_GET['id'];
// MUDANÇA 1: DELETE na tabela 'pilotos'
$sql = "DELETE FROM pilotos WHERE id=$id";

// MUDANÇA 2: Usa a variável '$conexao'
if(mysqli_query($conexao, $sql)) {
    echo "Jogador excluído com sucesso! <a href='?pg=pilotos-admin'>Voltar</a>";
} else {
    echo "Erro ao excluir jogador: " . mysqli_error($conexao);
}
?>