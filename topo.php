<?php
// Inicia a sessão para verificar se o usuário está logado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="topo">
    <div class="logo">
        <a href="index.php">
            <img src="images/aston_martin_logo.png" alt="Logo Aston Martin F1" />
        </a>
    </div>

    <nav>
    <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php?pg=clientes">Clientes</a></li>
        <li><a href="index.php?pg=faleconosco">Contatos</a></li>
        <li><a href="index.php?pg=pilotos">Pilotos</a></li>
        </ul>
</nav>

    <div class="acoes">
        
        <a href="buscar.php">🔍</a>
        
        <?php
        if (isset($_SESSION['usuario_id'])) {
            // Se estiver logado, mostra "Admin" e "Sair"
            echo '<a href="admin/index.php">Admin</a>';
            echo '<a href="logout.php">Sair</a>';
        } else {
            // Se não estiver logado, mostra "Entrar"
            echo '<a href="login.php">Entrar</a>';
        }
        ?>
    </div>
</header>