<?php
require_once "conexao.php";

$id = $_GET['id']; //recuperando 

$sql = "DELETE FROM tb_cliente WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: lista-clientes.php");