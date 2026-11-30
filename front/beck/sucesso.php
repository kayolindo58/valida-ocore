<?php
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $https,
]);
session_start();

if (!isset($_SESSION['sucesso']) || ($_GET['status'] ?? '') !== 'ok'){
    header('Location: ../../index.php');
    exit;
}

$mensagem = $_SESSION['sucesso'];

unset($_SESSION['sucesso']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro concluido</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #e8f1ff 0%, #f3e9ff 100%);
            color: #222;
        }

        .box-sucesso {
            width: 100%;
            max-width: 420px;
            padding: 28px;
            text-align: center;
            background: #fff;
            border: 1px solid #e0e2e6;
            border-top: 4px solid #6c5ce7;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(108, 92, 231, 0.12);
        }

        .box-sucesso h2 {
            margin: 0 0 10px;
            font-size: 22px;
            color: #6c5ce7;
        }

        .box-sucesso p {
            margin: 0 0 20px;
            font-size: 15px;
            line-height: 1.5;
            color: #555;
        }

        a {
            text-decoration: none;
        }

        a button {
            padding: 10px 18px;
            font-size: 14px;
            font-family: inherit;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(90deg, #3b7ddd 0%, #7c4dff 100%);
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        a button:hover {
            background: linear-gradient(90deg, #2f6ac0 0%, #6a3ce0 100%);
        }
    </style>
</head>
<body>
    <div class="box-sucesso">
    <h2>Tudo certo!</h2>
    <p><?= htmlspecialchars($mensagem) ?></p>
    </div>
    <a href="../../index.php"><button>Voltar ao formulário</button></a>
</body>
</html>