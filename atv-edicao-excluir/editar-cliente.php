<?php
require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM tb_cliente WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$cliente = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Editar Cliente</h2>

<form action="salvar-edicao-cliente.php" method="POST">

    <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

    Nome:<br>
    <input type="text" name="nm_cliente"
           value="<?= $cliente['nm_cliente'] ?>" required>
    <br><br>

    Login:<br>
    <input type="text" name="nm_login"
           value="<?= $cliente['nm_login'] ?>" required>
    <br><br>

    Email:<br>
    <input type="email" name="ds_email"
           value="<?= $cliente['ds_email'] ?>" required>
    <br><br>

    Nova senha (opcional):<br>
    <input type="password" name="ds_password">
    <br>
    <small>Preencha apenas se quiser alterar a senha</small>
    <br><br>

    <button type="submit">Salvar Alterações</button>

</form>