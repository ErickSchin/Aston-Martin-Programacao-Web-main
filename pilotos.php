<?php
// Este é o pilotos.php PÚBLICO
if (!isset($conexao)) {
    require "admin/config.inc.php";
}
?>

<section class='noticias'> 

<h2>Nossos Pilotos</h2> 

<?php
$sql = "SELECT * FROM pilotos";
$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
     echo "Erro na consulta: " . mysqli_error($conexao);
} else {
    if(mysqli_num_rows($resultado) > 0) {
        
        while($dados = mysqli_fetch_array($resultado)) {
            // Estilo do card semi-transparente
            echo "<div style='background: rgba(0, 0, 0, 0.7); 
                             border: 1px solid #004225; 
                             color: #fff; 
                             padding: 20px; 
                             margin-bottom: 15px; 
                             border-radius: 8px; 
                             max-width: 900px; 
                             margin-left: auto; 
                             margin-right: auto; 
                             text-align: left;'>";
            
            echo "<h3 style='color: #BDFF00; margin-top: 0; margin-bottom: 10px; font-size: 1.4rem;'>" . $dados['nome'] . "</h3>";
            
            echo "<p style='margin: 5px 0; font-size: 1rem;'><strong>Número:</strong> " . $dados['numero_carro'] . "</p>";
            echo "<p style='margin: 5px 0; font-size: 1rem;'><strong>Nacionalidade:</strong> " . $dados['nacionalidade'] . "</p>";
            
            echo "</div>";
        }
    } else {
        echo "<p style='color: #fff; text-align: center;'>Nenhum piloto cadastrado no momento.</p>";
    }
}

echo "</section>"; 
?>