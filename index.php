<?php
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $https,
]);
session_start();

// Gera o token CSRF uma vez por sessão
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>validação</title>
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

        form {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 28px;
            border: 1px solid #e0e2e6;
            border-top: 4px solid #6c5ce7;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(108, 92, 231, 0.12);
        }

        .campo {
            display: flex;
            flex-direction: column;
            margin-bottom: 16px;
        }

        .campo label {
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
        }

        .campo input {
            padding: 10px 12px;
            font-size: 14px;
            font-family: inherit;
            border: 1px solid #cfd3d9;
            border-radius: 6px;
            background: #fff;
        }

        .campo input:focus {
            outline: none;
            border-color: #6c5ce7;
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.18);
        }

        .campo input[type="file"] {
            padding: 8px;
            font-size: 13px;
        }

        button {
            width: 100%;
            padding: 11px;
            font-size: 15px;
            font-family: inherit;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(90deg, #3b7ddd 0%, #7c4dff 100%);
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: linear-gradient(90deg, #2f6ac0 0%, #6a3ce0 100%);
        }

        .erros {
            width: 100%;
            max-width: 420px;
            margin-bottom: 16px;
            padding: 12px 16px;
            background: #fdecec;
            border: 1px solid #f5b5b5;
            border-radius: 8px;
            color: #a12626;
            font-size: 14px;
        }

        .erros ul {
            margin: 0;
            padding-left: 18px;
        }

        .erros li + li {
            margin-top: 4px;
        }
    </style>
</head>

<body>
    <?php if (!empty($_SESSION['erros'])): ?>
        <div class="erros">
            <ul>
                <?php foreach ($_SESSION['erros'] as $erro): ?>
                    <li><?= htmlspecialchars($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['erros']); ?>
    <?php endif; ?>

    <form action="front/beck/processo.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <div class="campo">
            <label>Nome Completo:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($_SESSION['old']['nome'] ?? '') ?>">
        </div>

        <div class="campo">
            <label>E-mail:</label>
            <input type="text" name="email" value="<?= htmlspecialchars($_SESSION['old']['email'] ?? '') ?>">
        </div>

        <div class="campo">
            <label>Currículo (apenas PDF, máx 2MB):</label>
            <input type="file" name="curriculo" accept=".pdf">
        </div>

        <button type="submit">Enviar Candidatura</button>
    </form>

    <?php unset($_SESSION['old']); ?>
</body>

</html>