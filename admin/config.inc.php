<?php

// MUDANÇA: Renomeamos a variável para '$conexao' (sem o til)
$conexao = mysqli_connect("localhost:3310", "root", ""); 

$db = mysqli_select_db($conexao, "projeto1");

?>