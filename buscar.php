<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Buscar - Aston Martin F1</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <?php include_once "topo.php"; ?>

    <main>
        <section class="noticias">
            <h2>Página de Busca</h2>

            <form action="buscar.php" method="GET" style="margin-bottom: 40px;">
                <input type="text" name="termo" placeholder="Digite sua busca..." 
                       style="padding: 10px; width: 280px; border: none; border-radius: 5px;">
                <button type="submit" style="background-color: #BDFF00; color: #000; border: none; padding: 10px 20px; font-weight: bold; border-radius: 5px; cursor: pointer;">
                    Buscar
                </button>
            </form>

            <?php
            if (isset($_GET['termo']) && !empty($_GET['termo'])) {
                
                // MUDANÇA AQUI: Usa '$conexao' (sem o til)
                require "admin/config.inc.php";
                
                // MUDANÇA AQUI: Usa '$conexao' (sem o til)
                $termo_busca = mysqli_real_escape_string($conexao, $_GET['termo']);
                
                echo "<h3 style='color: #fff;'>Resultados para: \"" . htmlspecialchars($termo_busca) . "\"</h3>";

                // --- Busca Pilotos ---
                $sql_pilotos = "SELECT * FROM pilotos WHERE nome LIKE '%$termo_busca%' OR nacionalidade LIKE '%$termo_busca%'";
                // MUDANÇA AQUI: Usa '$conexao' (sem o til)
                $resultado_pilotos = mysqli_query($conexao, $sql_pilotos);

                echo "<h4 style='color: #BDFF00; font-size: 1.5rem; text-align: left; max-width: 900px; margin: 20px auto 10px auto;'>Pilotos Encontrados</h4>";
                
                if ($resultado_pilotos && mysqli_num_rows($resultado_pilotos) > 0) {
                    while ($dados = mysqli_fetch_array($resultado_pilotos)) {
                        // Card de resultado
                        echo "<div style='background: rgba(0, 0, 0, 0.7); border: 1px solid #004225; color: #fff; padding: 20px; margin-bottom: 15px; border-radius: 8px; max-width: 900px; margin-left: auto; margin-right: auto; text-align: left;'>";
                        echo "<h3 style='color: #BDFF00; margin-top: 0; margin-bottom: 10px;'>" . $dados['nome'] . "</h3>";
                        echo "<p><strong>Nacionalidade:</strong> " . $dados['nacionalidade'] . "</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p style='color: #fff; text-align: left; max-width: 900px; margin: 0 auto 20px auto;'>Nenhum piloto encontrado.</p>";
                }

                // --- Busca Clientes ---
                $sql_clientes = "SELECT * FROM clientes WHERE clientes LIKE '%$termo_busca%' OR cidade LIKE '%$termo_busca%'";
                // MUDANÇA AQUI: Usa '$conexao' (sem o til)
                $resultado_clientes = mysqli_query($conexao, $sql_clientes);

                echo "<h4 style='color: #BDFF00; font-size: 1.5rem; text-align: left; max-width: 900px; margin: 20px auto 10px auto;'>Clientes Encontrados</h4>";

                if ($resultado_clientes && mysqli_num_rows($resultado_clientes) > 0) {
                    while ($dados = mysqli_fetch_array($resultado_clientes)) {
                        // Card de resultado
                        echo "<div style='background: rgba(0, 0, 0, 0.7); border: 1px solid #004225; color: #fff; padding: 20px; margin-bottom: 15px; border-radius: 8px; max-width: 900px; margin-left: auto; margin-right: auto; text-align: left;'>";
                        echo "<h3 style='color: #BDFF00; margin-top: 0; margin-bottom: 10px;'>" . $dados['clientes'] . "</h3>";
                        echo "<p><strong>Cidade:</strong> " . $dados['cidade'] . "</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<p style='color: #fff; text-align: left; max-width: 900px; margin: 0 auto 20px auto;'>Nenhum cliente encontrado.</p>";
                }

            } else {
                echo "<p style='color: #fff;'>Digite um termo no campo acima para buscar pilotos ou clientes.</p>";
            }
            ?>
        </section>
    </main>

    <?php include_once "rodape.php"; ?>

</body>
</html>