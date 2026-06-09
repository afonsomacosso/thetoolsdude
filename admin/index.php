<?php
session_start();
require_once __DIR__ . '/../config/database.php';

/* Already logged in */
if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    /* Rate limiting */
    if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
    if (!isset($_SESSION['login_locked']))   $_SESSION['login_locked']   = 0;

    if (time() < $_SESSION['login_locked']) {
        $error = 'Demasiadas tentativas. Aguarde ' . ceil(($_SESSION['login_locked'] - time()) / 60) . ' minuto(s).';
    } else {
        $db = getDB();
        if ($db) {
            $stmt = $db->prepare('SELECT * FROM admin_users WHERE (username=? OR email=?) AND active=1 LIMIT 1');
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id']       = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_role']     = $user['role'];
                $_SESSION['login_attempts'] = 0;

                $db->prepare('UPDATE admin_users SET last_login=NOW() WHERE id=?')->execute([$user['id']]);
                $db->prepare('INSERT INTO admin_log (user_id, action, ip) VALUES (?,?,?)')->execute([$user['id'], 'login', $_SERVER['REMOTE_ADDR'] ?? '']);

                header('Location: dashboard.php');
                exit;
            } else {
                $_SESSION['login_attempts']++;
                if ($_SESSION['login_attempts'] >= 5) {
                    $_SESSION['login_locked'] = time() + 900;
                }
                $error = 'Credenciais inválidas.';
            }
        } else {
            $error = 'Erro de ligação à base de dados.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin — ENAGOL</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Montserrat',sans-serif;background:#0A0A0A;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
    .login-card{background:#141414;border:1px solid rgba(255,255,255,0.07);border-radius:16px;padding:48px 44px;width:100%;max-width:420px}
    .logo-area{text-align:center;margin-bottom:36px}
    .logo-text{font-size:1.8rem;font-weight:700;color:#fff;letter-spacing:0.1em}
    .logo-sub{font-size:0.78rem;color:rgba(255,255,255,0.35);letter-spacing:0.08em;margin-top:4px}
    h2{font-size:1.2rem;font-weight:600;color:#fff;margin-bottom:6px}
    .sub{font-size:0.85rem;color:rgba(255,255,255,0.35);margin-bottom:28px}
    .form-group{margin-bottom:20px}
    label{display:block;font-size:0.75rem;font-weight:600;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px}
    input{width:100%;padding:13px 15px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.09);border-radius:8px;color:#fff;font-family:'Montserrat',sans-serif;font-size:0.9rem;outline:none;transition:border-color 0.2s}
    input:focus{border-color:rgba(192,57,43,0.5);background:rgba(255,255,255,0.06)}
    .btn{width:100%;padding:14px;background:#C0392B;color:#fff;border:none;border-radius:6px;font-family:'Montserrat',sans-serif;font-size:0.92rem;font-weight:600;cursor:pointer;transition:background 0.2s;margin-top:4px}
    .btn:hover{background:#9B1C1C}
    .error{background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.25);color:#f87171;border-radius:8px;padding:11px 14px;font-size:0.85rem;margin-bottom:20px}
    .back{text-align:center;margin-top:20px}
    .back a{font-size:0.82rem;color:rgba(255,255,255,0.3);text-decoration:none;transition:color 0.2s}
    .back a:hover{color:rgba(255,255,255,0.7)}
  </style>
</head>
<body>
<div class="login-card">
  <div class="logo-area">
    <div class="logo-text">enagol</div>
    <div class="logo-sub">Painel Administrativo</div>
  </div>

  <h2>Bem-vindo</h2>
  <p class="sub">Introduza as suas credenciais para aceder.</p>

  <?php if ($error): ?>
  <div class="error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="form-group">
      <label for="username">Utilizador ou Email</label>
      <input type="text" id="username" name="username"
             value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
             autofocus autocomplete="username">
    </div>
    <div class="form-group">
      <label for="password">Palavra-passe</label>
      <input type="password" id="password" name="password" autocomplete="current-password">
    </div>
    <button type="submit" class="btn">Entrar</button>
  </form>

  <div class="back"><a href="../">&larr; Voltar ao Site</a></div>
</div>
</body>
</html>
