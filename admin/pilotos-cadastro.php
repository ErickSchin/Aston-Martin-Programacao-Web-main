<?php
// Este arquivo é carregado pelo admin/index.php, que já garante a conexão.

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $nacionalidade = $_POST['nacionalidade'];
    $numero_carro = $_POST['numero_carro'];
} else {
    die("Acesso inválido.");
}

$sql = "INSERT INTO pilotos (nome, nacionalidade, numero_carro) 
      VALUES ('$nome', '$nacionalidade', '$numero_carro')";

// MUDANÇA CRÍTICA: Usa a variável '$conexao' (sem o til)
$inserir = mysqli_query($conexao, $sql);

if($inserir){
    echo "Piloto cadastrado com sucesso! <a href='?pg=pilotos-admin'>Voltar</a>";
} else {
    // MUDANÇA: Usa a variável '$conexao'
    echo "Erro ao cadastrar piloto: " . mysqli_error($conexao);
}
?>