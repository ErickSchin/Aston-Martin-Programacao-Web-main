<?php
// Inicia a sessão para poder ter acesso a ela
session_start();

// Limpa todas as variáveis da sessão (ex: $_SESSION['usuario_id'])
session_unset();

// Destrói a sessão completamente
session_destroy();

// Manda o usuário de volta para a homepage pública
header("Location: index.php");
exit();
?>