<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header("Location: admin/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Aston Martin F1</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <?php include_once "topo.php"; ?>
    <main>
        <section class="noticias">
            <h2>Login do Administrador</h2>
            <?php
            if (isset($_SESSION['login_error'])) {
                echo "<p style='color: #FF0000; background: #fff; border: 1px solid #FF0000; padding: 10px; border-radius: 5px; text-align: center; max-width: 400px; margin: 0 auto 20px auto;'>" 
                   . htmlspecialchars($_SESSION['login_error']) 
                   . "</p>";
                unset($_SESSION['login_error']);
            }
            ?>
            <form action="processa_login.php" method="POST" style="max-width: 400px; margin: 0 auto; background: rgba(0,0,0,0.7); padding: 30px; border-radius: 8px; border: 1px solid #004225;">
                <div style="margin-bottom: 20px;">
                    <label for="username" style="color: #fff; display: block; margin-bottom: 5px;">Usuário:</label>
                    <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; border-radius: 5px; border: none; box-sizing: border-box;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="password" style="color: #fff; display: block; margin-bottom: 5px;">Senha:</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; border-radius: 5px; border: none; box-sizing: border-box;">
                </div>
                <button type="submit" style="background-color: #BDFF00; color: #000; border: none; padding: 12px 20px; font-weight: bold; border-radius: 5px; cursor: pointer; width: 100%;">Entrar</button>
            </form>
        </section>
    </main>
    <?php include_once "rodape.php"; ?>
</body>
</html>