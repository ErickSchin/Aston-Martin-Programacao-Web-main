<?php
// Este arquivo é carregado pelo admin/index.php, que já garante a conexão.

if($_SERVER["REQUEST_METHOD"] == "POST") {
   $cliente = $_POST['cliente'];
   $cidade = $_POST['cidade'];
   $estado = $_POST['estado'];
} else {
   die("Acesso inválido.");
}
$sql = "INSERT INTO clientes (clientes, cidade, estado) 
      VALUES ('$cliente', '$cidade', '$estado')";

// MUDANÇA CRÍTICA: Usa a variável '$conexao' (sem o til)
$inserir = mysqli_query($conexao, $sql);

if($inserir){
   echo "Cliente cadastrado com sucesso!";
   echo "<a href='?pg=clientes-admin'>Voltar</a>";
} else {
   // MUDANÇA: Usa a variável '$conexao'
   echo "Erro ao cadastrar cliente: " . mysqli_error($conexao);
}
?>