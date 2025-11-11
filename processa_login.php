<?php
session_start();
require "admin/config.inc.php"; // Carrega o config (com a variável $conexao)

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($conexao)) {
    
    $username = $_POST['username'];
    $password = $_POST['password']; // A senha que você digitou (ex: "admin123")

    // Busca o usuário no banco
    $sql = "SELECT * FROM usuarios WHERE username = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($usuario = mysqli_fetch_assoc($resultado)) {
        
        // MUDANÇA AQUI:
        // Removemos o 'password_verify'
        // Agora comparamos o texto puro da senha digitada
        // com o texto puro salvo no banco ($usuario['password'])
        
        if ($password == $usuario['password']) {
            
            // SUCESSO!
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['username'] = $usuario['username'];
            unset($_SESSION['login_error']);
            header("Location: admin/index.php");
            exit();
        }
    }

    // FALHA!
    $_SESSION['login_error'] = "Usuário ou senha inválidos.";
    header("Location: login.php");
    exit();

} else {
    // Falha na conexão com o banco
    $_SESSION['login_error'] = "Erro ao conectar ao banco de dados.";
    header("Location: login.php");
    exit();
}
?>