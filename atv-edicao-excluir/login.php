<?php
session_start();
require_once "conexao.php"; // arquivo da conexão PDO

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST['nm_login'] ?? '';
    $senha = $_POST['ds_password'] ?? '';

    // Buscar usuário no banco
    $sql = "SELECT id, nm_login, ds_password 
            FROM tb_cliente
            WHERE nm_login = ?";
            
   
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$login]);

    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica se encontrou cliente
    if ($cliente) {

        // Verifica senha criptografada
        if (password_verify($senha, $cliente['ds_password'])) {

            //  Criar variáveis de sessão
            $_SESSION['id_cliente'] = $usuario['id_usuario'];
            $_SESSION['nm_login']   = $usuario['nm_login'];
            $_SESSION['logado']     = true;
                      
            // Redireciona para a listagem de clientes
            header("Location: lista-clientes.php");
            exit();

        } else {
            // senha incorreta
            header("Location: index.php?erro=senha");
            exit();
        }

    } else {
        // usuário não encontrado
        header("Location: index.php?erro=usuario");
        exit();
    }
}
?>