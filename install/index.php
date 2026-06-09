<?php
/* ENAGOL Install Wizard — run once, then secure or delete this directory */

if (file_exists(__DIR__ . '/../config/.installed')) {
    die('<meta charset="UTF-8"><p style="font-family:sans-serif;padding:40px;">Instalação já concluída. Remova o directório <code>/install</code> do servidor.</p>');
}

$step    = (int)($_GET['step'] ?? 1);
$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 2) {
    $host   = trim($_POST['db_host']   ?? 'localhost');
    $dbname = trim($_POST['db_name']   ?? 'enagol');
    $user   = trim($_POST['db_user']   ?? '');
    $pass   = trim($_POST['db_pass']   ?? '');
    $admin  = trim($_POST['admin_user'] ?? 'admin');
    $email  = trim($_POST['admin_email'] ?? '');
    $pwd    = trim($_POST['admin_pass'] ?? '');

    if (!$user)  $errors[] = 'Utilizador de base de dados obrigatório.';
    if (!$email) $errors[] = 'Email do administrador obrigatório.';
    if (strlen($pwd) < 8) $errors[] = 'A palavra-passe deve ter pelo menos 8 caracteres.';

    if (empty($errors)) {
        try {
            $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $sql = file_get_contents(__DIR__ . '/schema.sql');
            $sql = str_replace('CREATE DATABASE IF NOT EXISTS enagol', "CREATE DATABASE IF NOT EXISTS `$dbname`", $sql);
            $sql = str_replace('USE enagol', "USE `$dbname`", $sql);

            foreach (array_filter(array_map('trim', explode(';', $sql))) as $q) {
                if ($q) $pdo->exec($q);
            }

            /* Update admin */
            $hash = password_hash($pwd, PASSWORD_BCRYPT, ['cost' => 12]);
            $pdo->exec("USE `$dbname`");
            $stmt = $pdo->prepare("UPDATE admin_users SET username=?, email=?, password=? WHERE id=1");
            $stmt->execute([$admin, $email, $hash]);

            /* Write config */
            $cfg = "<?php\ndefine('DB_HOST', " . var_export($host, true)   . ");\n"
                 . "define('DB_NAME', "   . var_export($dbname, true) . ");\n"
                 . "define('DB_USER', "   . var_export($user, true)   . ");\n"
                 . "define('DB_PASS', "   . var_export($pass, true)   . ");\n"
                 . "define('DB_CHARSET', 'utf8mb4');\n\n"
                 . "define('SITE_NAME', 'ENAGOL');\n"
                 . "define('SITE_URL',  'http://' . \$_SERVER['HTTP_HOST']);\n"
                 . "define('SITE_EMAIL','geral@enagol.co.ao');\n"
                 . "define('ADMIN_EMAIL','$email');\n\n"
                 . "define('SMTP_HOST', '');\ndefine('SMTP_PORT', 587);\ndefine('SMTP_USER', '');\ndefine('SMTP_PASS', '');\n\n"
                 . "function getDB(): PDO {\n"
                 . "  static \$pdo = null;\n"
                 . "  if (\$pdo === null) {\n"
                 . "    \$dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;\n"
                 . "    \$pdo = new PDO(\$dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);\n"
                 . "  }\n  return \$pdo;\n}\n";

            file_put_contents(__DIR__ . '/../config/database.php', $cfg);
            file_put_contents(__DIR__ . '/../config/.installed', date('Y-m-d H:i:s'));

            header('Location: ?step=3');
            exit;
        } catch (Exception $e) {
            $errors[] = 'Erro: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ENAGOL — Instalação</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Montserrat',sans-serif;background:#0A0A0A;color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
    .card{background:#161616;border:1px solid rgba(255,255,255,0.07);border-radius:16px;padding:48px;max-width:560px;width:100%}
    h1{font-size:1.6rem;font-weight:700;margin-bottom:8px}
    .sub{color:rgba(255,255,255,0.4);font-size:0.9rem;margin-bottom:36px}
    .steps{display:flex;gap:8px;margin-bottom:36px}
    .step{flex:1;height:4px;border-radius:4px;background:rgba(255,255,255,0.08)}
    .step.done{background:#C0392B}
    label{display:block;font-size:0.78rem;font-weight:600;color:rgba(255,255,255,0.45);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:8px}
    input{width:100%;padding:12px 14px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:8px;color:#fff;font-family:'Montserrat',sans-serif;font-size:0.9rem;margin-bottom:20px;outline:none;transition:border-color 0.2s}
    input:focus{border-color:rgba(192,57,43,0.5)}
    .btn{width:100%;padding:14px;background:#C0392B;color:#fff;border:none;border-radius:6px;font-family:'Montserrat',sans-serif;font-size:0.92rem;font-weight:600;cursor:pointer;transition:background 0.2s;letter-spacing:0.04em}
    .btn:hover{background:#9B1C1C}
    .error{background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#f87171;border-radius:8px;padding:12px 16px;font-size:0.88rem;margin-bottom:20px}
    .success-icon{width:64px;height:64px;background:rgba(34,197,94,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px}
    a.link{color:#C0392B;text-decoration:none;font-weight:600}
  </style>
</head>
<body>
<div class="card">
  <div class="steps">
    <div class="step <?php echo $step >= 1 ? 'done' : ''; ?>"></div>
    <div class="step <?php echo $step >= 2 ? 'done' : ''; ?>"></div>
    <div class="step <?php echo $step >= 3 ? 'done' : ''; ?>"></div>
  </div>

  <?php if ($step === 1): ?>
  <h1>Instalação ENAGOL</h1>
  <p class="sub">Assistente de configuração inicial do website. Passo 1 de 3.</p>
  <p style="color:rgba(255,255,255,0.6);line-height:1.7;margin-bottom:28px;">
    Este assistente irá configurar a base de dados e criar o utilizador administrador.
    Certifique-se de que tem as credenciais da base de dados MySQL disponíveis antes de continuar.
  </p>
  <a href="?step=2" class="btn" style="display:block;text-align:center;text-decoration:none;">Iniciar Instalação</a>

  <?php elseif ($step === 2): ?>
  <h1>Configuração</h1>
  <p class="sub">Base de dados e administrador. Passo 2 de 3.</p>

  <?php if (!empty($errors)): ?>
  <div class="error"><?php echo implode('<br>', $errors); ?></div>
  <?php endif; ?>

  <form method="post">
    <label>Host da Base de Dados</label>
    <input name="db_host"  value="<?php echo htmlspecialchars($_POST['db_host'] ?? 'localhost'); ?>" placeholder="localhost">
    <label>Nome da Base de Dados</label>
    <input name="db_name"  value="<?php echo htmlspecialchars($_POST['db_name'] ?? 'enagol'); ?>" placeholder="enagol">
    <label>Utilizador MySQL</label>
    <input name="db_user"  value="<?php echo htmlspecialchars($_POST['db_user'] ?? ''); ?>" placeholder="root">
    <label>Palavra-passe MySQL</label>
    <input name="db_pass"  type="password" value="">
    <hr style="border-color:rgba(255,255,255,0.06);margin:8px 0 20px">
    <label>Utilizador Admin</label>
    <input name="admin_user"  value="<?php echo htmlspecialchars($_POST['admin_user'] ?? 'admin'); ?>">
    <label>Email do Admin</label>
    <input name="admin_email" type="email" value="<?php echo htmlspecialchars($_POST['admin_email'] ?? ''); ?>">
    <label>Palavra-passe do Admin (mín. 8 chars)</label>
    <input name="admin_pass"  type="password" value="">
    <button type="submit" class="btn">Instalar</button>
  </form>

  <?php elseif ($step === 3): ?>
  <div style="text-align:center">
    <div class="success-icon">
      <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <h1>Instalação Concluída</h1>
    <p class="sub">O website foi configurado com sucesso.</p>
    <p style="color:rgba(255,255,255,0.5);line-height:1.7;margin-bottom:28px;">
      Por segurança, remova ou renomeie o directório <code style="color:#C0392B">/install</code>
      antes de colocar o site em produção.
    </p>
    <a href="../" class="btn" style="display:block;text-align:center;text-decoration:none;margin-bottom:12px;">Ver o Website</a>
    <a href="../admin/" class="btn" style="display:block;text-align:center;text-decoration:none;background:#1f1f1f;border:1px solid rgba(255,255,255,0.1);">Ir para o Admin</a>
  </div>
  <?php endif; ?>
</div>
</body>
</html>
