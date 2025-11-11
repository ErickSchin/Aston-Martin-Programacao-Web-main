<?php
// O 'admin/index.php' já carregou o config.

$id = $_REQUEST['id'];
$nome = $_POST['cliente'];
$cidade = $_POST['cidade'];
$estado = $_POST['estado'];


$sql = "UPDATE clientes SET clientes='$nome', cidade='$cidade', estado='$estado' WHERE id=$id";

// MUDANÇA CRÍTICA: Usa a variável '$conexao'
if ($resultado = mysqli_query($conexao, $sql)) {
    echo "Cliente alterado com sucesso!";
    echo "<a href='?pg=clientes-admin'>Voltar</a>";
} else {
    // MUDANÇA: Usa a variável '$conexao'
    echo "Erro ao alterar cliente: " . mysqli_error($conexao);
    echo "<a href='?pg=clientes-admin'>Voltar</a>";
}
?>