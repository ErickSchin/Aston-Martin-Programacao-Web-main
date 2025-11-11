<?php

require_once "config.inc.php";

$id = $_GET['id'];
$sql = "DELETE FROM clientes WHERE id=$id";

if (mysqli_query($conexao, $sql)) {
    echo "Cliente excluído com sucesso!";
    echo "<a href='?pg=clientes-admin'>Voltar</a>";
} else {
    echo "Erro ao excluir cliente: " . mysqli_error($conexao);
    echo "<a href='?pg=clientes-admin'>Voltar</a>";
}

?>