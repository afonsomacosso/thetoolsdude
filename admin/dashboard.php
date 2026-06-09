<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$db = getDB();

/* Handle actions */
$action  = $_GET['action'] ?? '';
$module  = $_GET['module'] ?? 'dashboard';
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

/* Counts for dashboard */
$counts = [];
if ($db) {
    foreach (['contact_messages' => 'messages', 'services' => 'services', 'clients' => 'clients'] as $table => $key) {
        try {
            $counts[$key] = $db->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        } catch (PDOException $e) {
            $counts[$key] = 0;
        }
    }
    try {
        $counts['unread'] = $db->query("SELECT COUNT(*) FROM contact_messages WHERE `read`=0")->fetchColumn();
    } catch (PDOException $e) {
        $counts['unread'] = 0;
    }
}

/* Module data */
$moduleData = [];

if ($module === 'messages' && $db) {
    if ($action === 'read' && isset($_GET['id'])) {
        $db->prepare("UPDATE contact_messages SET `read`=1 WHERE id=?")->execute([(int)$_GET['id']]);
        header('Location: dashboard.php?module=messages');
        exit;
    }
    if ($action === 'delete' && isset($_GET['id'])) {
        $db->prepare("DELETE FROM contact_messages WHERE id=?")->execute([(int)$_GET['id']]);
        $_SESSION['flash'] = 'Mensagem eliminada.';
        header('Location: dashboard.php?module=messages');
        exit;
    }
    $moduleData = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
}

if ($module === 'services' && $db) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'save') {
        $id    = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['desc']  ?? '');
        $icon  = trim($_POST['icon']  ?? 'shield-check');
        $sort  = (int)($_POST['sort_order'] ?? 0);

        if ($id) {
            $db->prepare("UPDATE services SET title=?, `desc`=?, icon=?, sort_order=? WHERE id=?")->execute([$title, $desc, $icon, $sort, $id]);
        } else {
            $db->prepare("INSERT INTO services (title, `desc`, icon, sort_order) VALUES (?,?,?,?)")->execute([$title, $desc, $icon, $sort]);
        }
        $_SESSION['flash'] = 'Serviço guardado.';
        header('Location: dashboard.php?module=services');
        exit;
    }
    if ($action === 'delete' && isset($_GET['id'])) {
        $db->prepare("DELETE FROM services WHERE id=?")->execute([(int)$_GET['id']]);
        $_SESSION['flash'] = 'Serviço eliminado.';
        header('Location: dashboard.php?module=services');
        exit;
    }
    $moduleData = $db->query("SELECT * FROM services ORDER BY sort_order")->fetchAll();
}

if ($module === 'settings' && $db && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $val) {
        if (strpos($key, 'setting_') === 0) {
            $k = substr($key, 8);
            $db->prepare("INSERT INTO settings (`key`, `value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=?")->execute([$k, $val, $val]);
        }
    }
    $_SESSION['flash'] = 'Configurações guardadas.';
    header('Location: dashboard.php?module=settings');
    exit;
}

$settings = [];
if ($module === 'settings' && $db) {
    $rows = $db->query("SELECT `key`, `value` FROM settings")->fetchAll();
    foreach ($rows as $r) $settings[$r['key']] = $r['value'];
}

function adminSvg(string $name): string {
    $icons = [
        'dashboard'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
        'messages'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
        'services'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'settings'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93l-1.41 1.41M4.93 4.93l1.41 1.41M19.07 19.07l-1.41-1.41M4.93 19.07l1.41-1.41M21 12h-2M5 12H3M12 21v-2M12 5V3"/></svg>',
        'logout'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
    ];
    return $icons[$name] ?? '';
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
    :root{--red:#C0392B;--dark:#0C0C0C;--sidebar:#111;--text:#fff;--muted:rgba(255,255,255,0.4);--border:rgba(255,255,255,0.07);--card:#181818}
    body{font-family:'Montserrat',sans-serif;background:var(--dark);color:var(--text);display:flex;min-height:100vh}
    /* Sidebar */
    .sidebar{width:240px;background:var(--sidebar);border-right:1px solid var(--border);display:flex;flex-direction:column;flex-shrink:0;position:sticky;top:0;height:100vh;overflow-y:auto}
    .sidebar-logo{padding:28px 24px 20px;border-bottom:1px solid var(--border)}
    .sidebar-logo .name{font-size:1.3rem;font-weight:700;letter-spacing:0.08em}
    .sidebar-logo .sub{font-size:0.72rem;color:var(--muted);margin-top:3px}
    .sidebar-nav{flex:1;padding:16px 12px}
    .nav-item{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:8px;font-size:0.88rem;font-weight:500;color:var(--muted);transition:all 0.2s;text-decoration:none;margin-bottom:4px;cursor:pointer;border:none;background:none;width:100%;font-family:inherit}
    .nav-item:hover{background:rgba(255,255,255,0.04);color:var(--text)}
    .nav-item.active{background:rgba(192,57,43,0.12);color:var(--text);border-left:3px solid var(--red);padding-left:11px}
    .nav-badge{margin-left:auto;background:var(--red);color:#fff;font-size:0.7rem;font-weight:700;padding:2px 7px;border-radius:20px}
    .sidebar-footer{padding:16px 12px;border-top:1px solid var(--border)}
    /* Main */
    .main{flex:1;display:flex;flex-direction:column;overflow:hidden}
    .topbar{padding:20px 32px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .topbar h1{font-size:1.2rem;font-weight:600}
    .topbar .user{font-size:0.82rem;color:var(--muted)}
    .content{flex:1;padding:32px;overflow-y:auto}
    /* Cards */
    .stat-cards{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:32px}
    .stat-card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:24px}
    .stat-card .val{font-size:2rem;font-weight:700;color:var(--text)}
    .stat-card .lbl{font-size:0.8rem;color:var(--muted);margin-top:4px;text-transform:uppercase;letter-spacing:0.08em}
    .stat-card .indicator{width:36px;height:36px;background:rgba(192,57,43,0.12);border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:16px;color:var(--red)}
    /* Table */
    .table-wrap{background:var(--card);border:1px solid var(--border);border-radius:12px;overflow:hidden}
    .table-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .table-header h3{font-size:0.95rem;font-weight:600}
    table{width:100%;border-collapse:collapse}
    th{padding:12px 16px;text-align:left;font-size:0.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;border-bottom:1px solid var(--border)}
    td{padding:14px 16px;font-size:0.88rem;border-bottom:1px solid rgba(255,255,255,0.03);vertical-align:top}
    tr:last-child td{border-bottom:none}
    tr:hover td{background:rgba(255,255,255,0.015)}
    .badge{padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:600}
    .badge-new{background:rgba(34,197,94,0.12);color:#4ade80}
    .badge-read{background:rgba(255,255,255,0.06);color:var(--muted)}
    .action-btn{padding:6px 14px;border-radius:6px;font-size:0.78rem;font-weight:600;font-family:inherit;cursor:pointer;transition:background 0.2s;text-decoration:none;display:inline-block}
    .action-btn.view{background:rgba(255,255,255,0.05);color:var(--text);border:1px solid var(--border)}
    .action-btn.del{background:rgba(239,68,68,0.08);color:#f87171;border:1px solid rgba(239,68,68,0.2)}
    .action-btn.view:hover{background:rgba(255,255,255,0.1)}
    .action-btn.del:hover{background:rgba(239,68,68,0.2)}
    /* Form */
    .form-section{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:28px}
    .form-section h3{font-size:1rem;font-weight:600;margin-bottom:24px}
    .fg{margin-bottom:18px}
    .fg label{display:block;font-size:0.75rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:7px}
    .fg input,.fg textarea,.fg select{width:100%;padding:11px 14px;background:rgba(255,255,255,0.04);border:1px solid var(--border);border-radius:8px;color:var(--text);font-family:'Montserrat',sans-serif;font-size:0.88rem;outline:none;transition:border-color 0.2s}
    .fg input:focus,.fg textarea:focus{border-color:rgba(192,57,43,0.4)}
    .fg textarea{resize:vertical;min-height:90px}
    .save-btn{padding:11px 28px;background:var(--red);color:#fff;border:none;border-radius:6px;font-family:'Montserrat',sans-serif;font-weight:600;font-size:0.88rem;cursor:pointer;transition:background 0.2s}
    .save-btn:hover{background:#9B1C1C}
    .flash{background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);color:#4ade80;border-radius:8px;padding:12px 16px;font-size:0.85rem;margin-bottom:24px}
    .grid2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    @media(max-width:900px){.stat-cards{grid-template-columns:1fr 1fr}.sidebar{display:none}.grid2{grid-template-columns:1fr}}
  </style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="name">enagol</div>
    <div class="sub">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="?module=dashboard" class="nav-item <?php echo $module==='dashboard'?'active':''; ?>"><?php echo adminSvg('dashboard'); ?> Dashboard</a>
    <a href="?module=messages"  class="nav-item <?php echo $module==='messages'?'active':''; ?>">
      <?php echo adminSvg('messages'); ?> Mensagens
      <?php if (!empty($counts['unread']) && $counts['unread'] > 0): ?>
        <span class="nav-badge"><?php echo $counts['unread']; ?></span>
      <?php endif; ?>
    </a>
    <a href="?module=services"  class="nav-item <?php echo $module==='services'?'active':''; ?>"><?php echo adminSvg('services'); ?> Serviços</a>
    <a href="?module=settings"  class="nav-item <?php echo $module==='settings'?'active':''; ?>"><?php echo adminSvg('settings'); ?> Configurações</a>
  </nav>
  <div class="sidebar-footer">
    <a href="logout.php" class="nav-item"><?php echo adminSvg('logout'); ?> Terminar Sessão</a>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <h1><?php
      echo match($module) {
        'messages'  => 'Mensagens de Contacto',
        'services'  => 'Gestão de Serviços',
        'settings'  => 'Configurações do Site',
        default     => 'Dashboard',
      };
    ?></h1>
    <span class="user">Bem-vindo, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
  </div>

  <div class="content">
    <?php if ($message): ?><div class="flash"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <?php if ($module === 'dashboard'): ?>
    <!-- ── Dashboard ── -->
    <div class="stat-cards">
      <div class="stat-card">
        <div class="indicator"><?php echo adminSvg('messages'); ?></div>
        <div class="val"><?php echo $counts['messages'] ?? 0; ?></div>
        <div class="lbl">Total de Mensagens</div>
      </div>
      <div class="stat-card">
        <div class="indicator" style="color:#f87171"><?php echo adminSvg('messages'); ?></div>
        <div class="val" style="color:<?php echo ($counts['unread']??0)>0?'#f87171':'inherit'; ?>"><?php echo $counts['unread'] ?? 0; ?></div>
        <div class="lbl">Não Lidas</div>
      </div>
      <div class="stat-card">
        <div class="indicator"><?php echo adminSvg('services'); ?></div>
        <div class="val"><?php echo $counts['services'] ?? 0; ?></div>
        <div class="lbl">Serviços Activos</div>
      </div>
      <div class="stat-card">
        <div class="indicator"><?php echo adminSvg('dashboard'); ?></div>
        <div class="val"><?php echo $counts['clients'] ?? 0; ?></div>
        <div class="lbl">Clientes</div>
      </div>
    </div>

    <?php if ($db):
      $recent = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
    ?>
    <div class="table-wrap">
      <div class="table-header"><h3>Mensagens Recentes</h3><a href="?module=messages" style="font-size:0.82rem;color:var(--red);text-decoration:none;">Ver todas</a></div>
      <table>
        <thead><tr><th>Nome</th><th>Email</th><th>Assunto</th><th>Data</th><th>Estado</th></tr></thead>
        <tbody>
          <?php foreach ($recent as $m): ?>
          <tr>
            <td><?php echo htmlspecialchars($m['name']); ?></td>
            <td><?php echo htmlspecialchars($m['email']); ?></td>
            <td><?php echo htmlspecialchars($m['subject']); ?></td>
            <td><?php echo date('d/m/Y H:i', strtotime($m['created_at'])); ?></td>
            <td><span class="badge <?php echo $m['read'] ? 'badge-read' : 'badge-new'; ?>"><?php echo $m['read'] ? 'Lida' : 'Nova'; ?></span></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($recent)): ?><tr><td colspan="5" style="color:var(--muted);text-align:center;padding:32px;">Sem mensagens.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <?php elseif ($module === 'messages'): ?>
    <!-- ── Messages ── -->
    <div class="table-wrap">
      <div class="table-header"><h3>Todas as Mensagens (<?php echo count($moduleData); ?>)</h3></div>
      <table>
        <thead><tr><th>Nome</th><th>Email</th><th>Assunto</th><th>Mensagem</th><th>Data</th><th>Estado</th><th>Acções</th></tr></thead>
        <tbody>
        <?php foreach ($moduleData as $m): ?>
          <tr>
            <td style="font-weight:<?php echo $m['read']?'400':'600'; ?>"><?php echo htmlspecialchars($m['name']); ?></td>
            <td><?php echo htmlspecialchars($m['email']); ?></td>
            <td><?php echo htmlspecialchars($m['subject']); ?></td>
            <td style="max-width:240px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;color:var(--muted)"><?php echo htmlspecialchars($m['message']); ?></td>
            <td style="white-space:nowrap"><?php echo date('d/m/Y H:i', strtotime($m['created_at'])); ?></td>
            <td><span class="badge <?php echo $m['read'] ? 'badge-read' : 'badge-new'; ?>"><?php echo $m['read'] ? 'Lida' : 'Nova'; ?></span></td>
            <td style="white-space:nowrap;display:flex;gap:6px">
              <?php if (!$m['read']): ?>
              <a href="?module=messages&action=read&id=<?php echo $m['id']; ?>" class="action-btn view">Marcar lida</a>
              <?php endif; ?>
              <a href="?module=messages&action=delete&id=<?php echo $m['id']; ?>"
                 class="action-btn del"
                 onclick="return confirm('Eliminar esta mensagem?')">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($moduleData)): ?><tr><td colspan="7" style="color:var(--muted);text-align:center;padding:32px;">Sem mensagens.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php elseif ($module === 'services'): ?>
    <!-- ── Services ── -->
    <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:24px;align-items:start">
      <div class="form-section">
        <h3>Adicionar / Editar Serviço</h3>
        <form method="post" action="?module=services&action=save">
          <input type="hidden" name="id" value="">
          <div class="fg"><label>Título</label><input name="title" required></div>
          <div class="fg"><label>Descrição</label><textarea name="desc"></textarea></div>
          <div class="fg"><label>Ícone</label>
            <select name="icon">
              <?php foreach (['ndt','pipe','coating','lifting','emi','qa','shield-check','zap','layers','scan'] as $ic): ?>
              <option value="<?php echo $ic; ?>"><?php echo $ic; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="fg"><label>Ordem</label><input type="number" name="sort_order" value="0"></div>
          <button type="submit" class="save-btn">Guardar Serviço</button>
        </form>
      </div>

      <div class="table-wrap">
        <div class="table-header"><h3>Serviços (<?php echo count($moduleData); ?>)</h3></div>
        <table>
          <thead><tr><th>#</th><th>Título</th><th>Ícone</th><th>Ordem</th><th>Acção</th></tr></thead>
          <tbody>
          <?php foreach ($moduleData as $s): ?>
            <tr>
              <td><?php echo $s['id']; ?></td>
              <td><?php echo htmlspecialchars($s['title']); ?></td>
              <td style="color:var(--muted)"><?php echo $s['icon']; ?></td>
              <td><?php echo $s['sort_order']; ?></td>
              <td><a href="?module=services&action=delete&id=<?php echo $s['id']; ?>" class="action-btn del" onclick="return confirm('Eliminar?')">Eliminar</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php elseif ($module === 'settings'): ?>
    <!-- ── Settings ── -->
    <div class="form-section" style="max-width:700px">
      <h3>Configurações Gerais do Site</h3>
      <form method="post">
        <div class="grid2">
          <div class="fg"><label>Nome do Site</label><input name="setting_site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>"></div>
          <div class="fg"><label>Email de Contacto</label><input name="setting_site_email" value="<?php echo htmlspecialchars($settings['site_email'] ?? ''); ?>"></div>
          <div class="fg"><label>Telefone</label><input name="setting_site_phone" value="<?php echo htmlspecialchars($settings['site_phone'] ?? ''); ?>"></div>
          <div class="fg"><label>Endereço</label><input name="setting_site_address" value="<?php echo htmlspecialchars($settings['site_address'] ?? ''); ?>"></div>
          <div class="fg"><label>LinkedIn URL</label><input name="setting_site_linkedin" value="<?php echo htmlspecialchars($settings['site_linkedin'] ?? ''); ?>"></div>
          <div class="fg"><label>Facebook URL</label><input name="setting_site_facebook" value="<?php echo htmlspecialchars($settings['site_facebook'] ?? ''); ?>"></div>
        </div>
        <button type="submit" class="save-btn">Guardar Configurações</button>
      </form>
    </div>
    <?php endif; ?>

  </div>
</main>

</body>
</html>
