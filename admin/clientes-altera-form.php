<?php
// Carrega os dados do cliente
$id = $_REQUEST['id'];
$sql = "SELECT * FROM clientes WHERE id = $id"; 
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_array($resultado);
$cliente = $dados['clientes'];
$cidade = $dados['cidade'];
$estado = $dados['estado'];
$id = $dados['id'];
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

<h3 style="color: var(--am-lime);">Alterar Cliente</h3>
<div class="form-admin">
    <form action="?pg=clientes-altera" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="cliente" value="<?php echo $cliente; ?>" required>
        
        <label for="cidade">Cidade:</label>
        <input type="text" id="cidade" name="cidade" value="<?php echo $cidade; ?>" required>
        
        <label for="estado">Estado:</label>
        <input type="text" id="estado" name="estado" value="<?php echo $estado; ?>">
        
        <input type="submit" value="Alterar Cliente">
    </form>
</div>