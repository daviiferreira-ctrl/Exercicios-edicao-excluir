<?php
session_start();
require_once "conexao.php";

$sql = "SELECT id, nm_cliente, nm_login, ds_email FROM tb_cliente ORDER BY id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>👥 Lista de Clientes</h2>

<a href="usuario.php">
    <button>Novo Cliente</button>
</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Login</th>
        <th>Email</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($clientes as $cliente): ?>
    <tr>
        <td><?= $cliente['id'] ?></td>
        <td><?= $cliente['nm_cliente'] ?></td>
        <td><?= $cliente['nm_login'] ?></td>
        <td><?= $cliente['ds_email'] ?></td>
        <td>
            <a href="editar-cliente.php?id=<?= $cliente['id'] ?>"> Editar</a>
            |
            <a href="excluir-cliente.php?id=<?= $cliente['id'] ?>"
               onclick="return confirm('Deseja excluir este cliente?')">
                Excluir
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>