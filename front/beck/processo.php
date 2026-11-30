<?php
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $https,
]);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../index.php');
    exit;
}

// ---------- CSRF ----------
// Confere se o token enviado é o mesmo gerado para esta sessão.
// Sem isso, outro site poderia enviar o formulário em nome do usuário.
$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    $token === '' ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    $_SESSION['erros'] = ["Sessão expirada. Recarregue a página e tente novamente."];
    header('Location: ../../index.php');
    exit;
}

// ---------- Registro em JSON ----------
/**
 * Acrescenta uma candidatura em data/candidaturas.json.
 * O flock evita que dois envios simultâneos se sobrescrevam.
 */
function registrar_candidatura(array $registro): bool
{
    $pasta = dirname(__DIR__, 2) . '/data';

    if (!is_dir($pasta) && !mkdir($pasta, 0755, true) && !is_dir($pasta)) {
        return false;
    }

    $arquivoJson = $pasta . '/candidaturas.json';
    $handle = fopen($arquivoJson, 'c+');

    if ($handle === false) {
        return false;
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return false;
    }

    $conteudo = stream_get_contents($handle);
    $lista = json_decode($conteudo, true);

    if (!is_array($lista)) {
        $lista = [];
    }

    $lista[] = $registro;

    $json = json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    rewind($handle);
    ftruncate($handle, 0);
    $ok = fwrite($handle, $json) === strlen($json);

    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $ok;
}

$erros = [];

$nome  = is_string($_POST['nome'] ?? null) ? trim($_POST['nome']) : '';
$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';

// ---------- Nome ----------
if ($nome === '') {
    $erros[] = "O nome é obrigatório.";
} elseif (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
    $erros[] = "O nome deve ter entre 3 e 100 caracteres.";
}

// ---------- E-mail ----------
if ($email === '') {
    $erros[] = "O e-mail é obrigatório.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = "Informe um e-mail válido.";
}

// ---------- Currículo ----------
$arquivo = $_FILES['curriculo'] ?? null;

// Proteção contra campos enviados como array (ex.: name="curriculo[]")
if (!is_array($arquivo) || !isset($arquivo['error']) || is_array($arquivo['error'])) {
    $arquivo = null;
}

if ($arquivo === null || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
    $erros[] = "O envio do currículo é obrigatório.";
} elseif ($arquivo['error'] !== UPLOAD_ERR_OK) {
    $erros[] = "Falha no envio do arquivo. Tente novamente.";
} else {
    $extensao   = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    $tamanhoMax = 2 * 1024 * 1024;

    if ($extensao !== 'pdf') {
        $erros[] = "O currículo deve estar no formato PDF.";
    }

    if ($arquivo['size'] > $tamanhoMax) {
        $erros[] = "O arquivo ultrapassa o limite de 2MB.";
    }

    // Confere o conteúdo real, não só a extensão do nome
    if (function_exists('mime_content_type') && mime_content_type($arquivo['tmp_name']) !== 'application/pdf') {
        $erros[] = "O arquivo enviado não é um PDF válido.";
    }
}

// ---------- Se houver erro, volta para o formulário ----------
if (!empty($erros)) {
    $_SESSION['erros'] = $erros;
    $_SESSION['old']   = ['nome' => $nome, 'email' => $email];
    header('Location: ../../index.php');
    exit;
}

// ---------- Só chega aqui se tudo estiver válido ----------
$pastaUploads = __DIR__ . '/uploads';

if (!is_dir($pastaUploads) && !mkdir($pastaUploads, 0755, true)) {
    $_SESSION['erros'] = ["Não foi possível preparar o envio. Tente novamente."];
    $_SESSION['old']   = ['nome' => $nome, 'email' => $email];
    header('Location: ../../index.php');
    exit;
}

$novoNome = 'cv_' . bin2hex(random_bytes(8)) . '.pdf';

if (!move_uploaded_file($arquivo['tmp_name'], $pastaUploads . '/' . $novoNome)) {
    $_SESSION['erros'] = ["Não foi possível salvar o arquivo. Tente novamente."];
    $_SESSION['old']   = ['nome' => $nome, 'email' => $email];
    header('Location: ../../index.php');
    exit;
}

// ---------- Grava a candidatura no JSON ----------
$registro = [
    'nome'          => $nome,
    'email'         => $email,
    'arquivo'       => $novoNome,
    'tamanho_bytes' => (int) $arquivo['size'],
    'enviado_em'    => date('c'),
];

if (!registrar_candidatura($registro)) {
    @unlink($pastaUploads . '/' . $novoNome);
    $_SESSION['erros'] = ["Não foi possível registrar a candidatura. Tente novamente."];
    $_SESSION['old']   = ['nome' => $nome, 'email' => $email];
    header('Location: ../../index.php');
    exit;
}

// Token de uso único: o próximo envio precisa de um novo
unset($_SESSION['csrf_token']);

$_SESSION['sucesso'] = "Candidatura de $nome enviada com sucesso!";
header('Location: sucesso.php?status=ok');
exit;
