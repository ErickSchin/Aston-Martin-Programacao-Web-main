<?php
// O 'admin/index.php' já carregou o config e o CSS base.

// Link de Cadastro como botão verde escuro
echo "<p><a href='?pg=pilotos-cadastro-form' style='
    font-family: \"Montserrat\", sans-serif; 
    display: inline-block;
    background-color: var(--am-green-dark); 
    color: white !important;
    padding: 8px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.2s;'
    onmouseover=\"this.style.backgroundColor='#002e1a'\" 
    onmouseout=\"this.style.backgroundColor='var(--am-green-dark)'\">
    Cadastrar novo piloto
</a></p>";

// Título da Lista
echo "<h3 style='color: var(--am-lime); margin-top: 20px; font-family: \"Montserrat\", sans-serif;'>Gerenciar Pilotos da Equipe</h3>";

$sql = "SELECT * FROM pilotos";
$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    echo "Erro na consulta: " . mysqli_error($conexao);
} else {
    while($dados = mysqli_fetch_array($resultado)) {
        
        // Estilo "Flutuante" (sem caixa de fundo)
        echo "<div style='border-bottom: 1px solid #444; /* Linha separadora sutil */
                         padding: 15px 5px; 
                         margin-bottom: 10px;'>";
        
        // ID pequeno e cinza
        echo "<p style='margin: 0 0 5px 0; font-size: 0.8rem; color: #888;'>ID: ".$dados['id']."</p>";
        
        // Nome do Piloto em Verde-Lima (Destaque)
        echo "<p style='margin: 0 0 8px 0; 
                       font-weight: 700; 
                       color: var(--am-lime); 
                       font-size: 1.2rem; 
                       font-family: \"Montserrat\", sans-serif;'>";
        echo $dados['nome'];
        echo "</p>";
        
        // Informações (Branco suave)
        echo "<p style='margin: 0 0 10px 0; font-size: 0.95rem; color: #eee;'>";
        echo "Nacionalidade: ".$dados['nacionalidade']. " | Número: ".$dados['numero_carro'];
        echo "</p>";
        
        // Links de Ação (Verde e Vermelho)
        echo "<a href='?pg=pilotos-altera-form&id=".$dados['id']."' style='color: #28a745; text-decoration: none; margin-right: 10px; font-weight: 600;'>Alterar</a> | ";
        echo "<a href='?pg=pilotos-excluir&id=".$dados['id']."' style='color: #dc3545; text-decoration: none; font-weight: 600;'>Excluir</a>";
        
        echo "</div>"; // Fecha o div do item
    }
}
?>

<style>
    /* Estilos de transição e hover para os links de ação */
    .content a[style*='color: #28a745'] { transition: color 0.2s; }
    .content a[style*='color: #28a745']:hover { color: #fff !important; }

    .content a[style*='color: #dc3545'] { transition: color 0.2s; }
    .content a[style*='color: #dc3545']:hover { color: #fff !important; }
</style>