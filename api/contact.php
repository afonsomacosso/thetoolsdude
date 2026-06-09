<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

/* CSRF */
$token = $_POST['csrf_token'] ?? '';
if (!verifyCsrfToken($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Token inválido. Recarregue a página.']);
    exit;
}

/* Validate */
$name    = sanitize($_POST['name']    ?? '');
$email   = sanitize($_POST['email']   ?? '');
$phone   = sanitize($_POST['phone']   ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');

$errors = [];
if (strlen($name)    < 2)              $errors[] = 'Nome inválido.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
if (strlen($subject) < 2)             $errors[] = 'Seleccione um assunto.';
if (strlen($message) < 10)            $errors[] = 'Mensagem muito curta.';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

/* Rate limiting (simple session-based) */
$now = time();
if (isset($_SESSION['last_contact']) && ($now - $_SESSION['last_contact']) < 60) {
    echo json_encode(['success' => false, 'message' => 'Aguarde um momento antes de enviar novamente.']);
    exit;
}
$_SESSION['last_contact'] = $now;

/* Store in DB */
$db = getDB();
if ($db) {
    try {
        $stmt = $db->prepare(
            'INSERT INTO contact_messages (name, email, phone, subject, message, ip, created_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$name, $email, $phone, $subject, $message, $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (PDOException $e) {
        error_log('Contact DB error: ' . $e->getMessage());
    }
}

/* Email notification */
$to      = ADMIN_EMAIL;
$subLine = '=?UTF-8?B?' . base64_encode('[ENAGOL] Nova mensagem — ' . $subject) . '?=';
$body    = "Nova mensagem recebida no site da ENAGOL\n\n"
         . "Nome: $name\nEmail: $email\nTelefone: $phone\nAssunto: $subject\n\nMensagem:\n$message\n\n"
         . "---\nEnviado em " . date('d/m/Y H:i');
$headers = "From: ENAGOL Website <noreply@enagol.co.ao>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";

@mail($to, $subLine, $body, $headers);

/* Regenerate CSRF */
unset($_SESSION['csrf_token']);
generateCsrfToken();

echo json_encode([
    'success' => true,
    'message' => 'Mensagem enviada com sucesso. A nossa equipa entrará em contacto brevemente.',
]);
