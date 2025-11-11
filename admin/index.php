<?php
// Linhas para mostrar erros (bom para desenvolvimento)
ini_set('display_errors', 1);
error_reporting(E_ALL);
// ---------------------------------

session_start(); 
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}
$nome_usuario = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Aston Martin F1</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Cores do Tema */
        :root {
            --am-green-dark: #004225;
            --am-lime: #BDFF00;
            --am-black: #000000;
            --am-gray: #f4f4f4;
        }

        body { 
            font-family: 'Montserrat', sans-serif; 
            margin: 0; 
            padding: 0;
            
            /* Imagem de fundo */
            background-color: #000000; 
            background-image: url('../images/aston_martin_fundo.jpg'); /* ../ para subir um nível */
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed; 

            color: var(--am-gray);
            
            /* ✅ 1. STICKY FOOTER (Início) */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ✅ 2. NOVO CONTAINER DO LOGO SUPERIOR */
        .header-logo-container {
            text-align: center;
            padding: 20px 0 10px 0; /* Espaçamento do logo */
        }
        .header-logo-container img {
            height: 70px; /* Tamanho do logo principal */
            width: auto;
        }


        h1 { 
            color: #FFFFFF; 
            padding: 0 20px 20px 20px; /* Ajusta padding */
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            text-align: center; /* Centraliza o H1 */
        }
        
        /* Barra de Boas-Vindas */
        .welcome-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--am-green-dark); 
            padding: 10px 20px;
            color: #fff;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .welcome-bar span strong {
            color: var(--am-lime); 
        }
        .welcome-bar a {
            text-decoration: none;
            color: #fff;
            background-color: #c0392b; 
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: 600;
        }
        .welcome-bar a:hover {
            background-color: #e74c3c;
        }

        /* Menu de Navegação */
        nav { 
            background: var(--am-green-dark); 
            padding: 0; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.15);
            /* ✅ 3. REMOÇÃO DA "LISTRA" (margin-top removido) */
            /* margin-top: 5px; */ 
            text-align: center; /* Centraliza os links do menu */
        }
        nav a { 
            display: inline-block;
            color: white; 
            padding: 10px 15px; 
            text-decoration: none; 
            font-weight: 600;
            transition: background-color 0.2s;
        }
        nav a:hover { 
            background: var(--am-lime);
            color: var(--am-black);
        }

        /* Área de conteúdo semi-transparente */
        .content { 
            margin: 20px;
            padding: 20px; 
            background: rgba(0, 0, 0, 0.8); /* Fundo preto 80% opaco */
            border-radius: 8px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            min-height: 400px; 
            color: #fff; 
            
            /* ✅ 1. STICKY FOOTER (Fim) */
            flex-grow: 1; 
        }
        .content h3 {
             color: var(--am-lime); 
        }

        /* ESTILOS PARA O RODAPÉ DO ADMIN */
        .admin-footer {
            background: var(--am-black); /* Fundo preto */
            color: #fff;
            padding: 20px;
            margin-top: 0; /* Remove a margem superior */
            border-top: 2px solid var(--am-green-dark); /* Linha verde escura no topo */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-footer .footer-logo {
            display: flex;
            align-items: center;
        }
        .admin-footer img {
            height: 40px; /* Tamanho do logo */
            margin-right: 15px;
            vertical-align: middle;
        }
        .admin-footer h3 {
            display: inline-block;
            color: var(--am-lime); /* Título em Verde-Lima */
            margin: 0;
            vertical-align: middle;
            font-size: 1.2rem;
        }
        .admin-footer .footer-copy {
            font-size: 0.9rem;
            color: #888; /* Cor do copyright */
        }
    </style>
</head>
<body>

    <div class="header-logo-container">
        <img src="../images/aston_martin_logo.png" alt="Aston Martin F1 Logo">
    </div>

    <h1>Painel Administrativo</h1>
    
    <div class="welcome-bar">
        <span>Olá, <strong><?php echo $nome_usuario; ?></strong>!</span>
        <a href="../logout.php">Sair (Logout)</a>
    </div>

    <nav> 
        <a href="?pg=clientes-admin">Gerenciar Clientes</a> 
        <a href="?pg=pilotos-admin">Gerenciar Pilotos</a> 
    </nav>

    <div class="content">
    <?php
        require "config.inc.php";
    
        if(isset($_GET['pg'])){
            $pg = $_GET["pg"];
            
            if(file_exists("$pg.php")){
                include "$pg.php";
            } else {
                echo "<p>Página não encontrada</p>";
            }
        } else {
            echo "<p>Bem-vindo ao painel. Selecione uma opção acima.</p>";
        }
    ?>
    </div>

    <footer class="admin-footer">
        <div class="footer-logo">
            <img src="../images/aston_martin_logo.png" alt="Aston Martin F1 Logo">
            <h3>Painel Administrativo</h3>
        </div>
        <div class="footer-copy">
            © 2025 Aston Martin F1 Team
        </div>
    </footer>

</body>
</html>