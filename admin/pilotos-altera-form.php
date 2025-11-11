<?php
// Carrega os dados do piloto
$id = $_REQUEST['id'];
$sql = "SELECT * FROM pilotos WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_array($resultado);
$nome = $dados['nome'];
$nacionalidade = $dados['nacionalidade'];
$numero_carro = $dados['numero_carro'];
?>

<style>
    .form-admin { max-width: 600px; }
    .form-admin label {
        display: block; color: var(--am-lime); font-weight: 600;
        margin-bottom: 5px; font-size: 1.1rem;
    }
    .form-admin input[type="text"],
    .form-admin input[type="number"],
    .form-admin input[type="email"] {
        width: 100%; padding: 10px; margin-bottom: 15px;
        border: 1px solid #444; background-color: #111;
        color: #fff; border-radius: 5px;
        font-family: 'Montserrat', sans-serif; box-sizing: border-box;
    }
    .form-admin input[type="submit"] {
        background-color: var(--am-lime); color: var(--am-black);
        border: none; padding: 12px 20px; font-weight: 700;
        font-size: 1rem; border-radius: 5px; cursor: pointer;
        transition: background-color 0.2s, color 0.2s;
    }
    .form-admin input[type="submit"]:hover {
        background-color: var(--am-green-dark); color: #fff;
    }
</style>

<h3 style="color: var(--am-lime);">Alterar Piloto</h3>
<div class="form-admin">
    <form action="?pg=pilotos-altera" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?php echo $nome; ?>" required>

        <label for="nacionalidade">Nacionalidade:</label>
        <input type="text" id="nacionalidade" name="nacionalidade" value="<?php echo $nacionalidade; ?>">

        <label for="numero_carro">Número do Carro:</label>
        <input type="number" id="numero_carro" name="numero_carro" value="<?php echo $numero_carro; ?>">

        <input type="submit" value="Alterar Piloto">
    </form>
</div>\