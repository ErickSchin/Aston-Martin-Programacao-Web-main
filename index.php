<?php
// Garante que a sessão PHP está iniciada para o login funcionar
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aston Martin F1 Team</title>
    
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <?php include_once 'topo.php'; ?>
    
    <main> <?php
        
        // 2. Garante que a conexão exista (para arquivos de conteúdo)
        if (!isset($conexao)) {
            require "admin/config.inc.php"; 
        }

        // 3. Roteamento PHP
        if (isset($_GET['pg'])) {
            $pg = $_GET["pg"];
        } else {
            $pg = "conteudo"; // Página inicial padrão (homepage)
        }

        // 4. Inclui o arquivo (Verifica na raiz e no admin)
        if (file_exists("$pg.php")) {
            include "$pg.php";
        } 
        elseif (file_exists("admin/$pg.php")) {
            include "admin/$pg.php";
        } 
        else {
            // Se a página não for encontrada
            echo "<section class='noticias'><p style='color: white; text-align: center;'>Página não encontrada!</p></section>";
        }
        ?>
    </main> <?php include_once 'rodape.php'; ?>

</body>
</html>