<?php
/**
 * contact.php — Streamline Contact Form Backend
 * Receives POST data, validates it, and sends an email.
 * Returns JSON response for AJAX handling.
 *
 * SETUP:
 *   1. Update $config['to_email'] to your real email address.
 *   2. Make sure your PHP server has mail() or configure SMTP.
 *   3. Place this file in the same folder as index.php.
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

/* ── CONFIGURATION ─────────────────────────────────────── */
$config = [
    'to_email'    => 'team@streamline.ph',   // ← Change this
    'to_name'     => 'Streamline Team',
    'from_name'   => 'Streamline Website',
    'subject_prefix' => '[Streamline Inquiry]',
    'allowed_origin' => '',                  // Set to your domain for CORS, e.g. 'https://streamline.ph'
];

/* ── CORS (optional) ───────────────────────────────────── */
if (!empty($config['allowed_origin'])) {
    header('Access-Control-Allow-Origin: ' . $config['allowed_origin']);
}

/* ── ONLY ACCEPT POST ──────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Method not allowed.', 405);
}

/* ── RATE LIMITING (simple session-based) ──────────────── */
session_start();
$now = time();
if (isset($_SESSION['last_submit']) && ($now - $_SESSION['last_submit']) < 60) {
    respond(false, 'Please wait a moment before submitting again.', 429);
}

/* ── HONEYPOT (anti-spam) ──────────────────────────────── */
if (!empty($_POST['website'])) {
    // Silent pass — bot filled the hidden field
    respond(true, 'Thank you! We will get back to you shortly.');
}

/* ── COLLECT & SANITIZE INPUT ──────────────────────────── */
$name    = sanitize($_POST['name']    ?? '');
$email   = sanitize($_POST['email']   ?? '');
$phone   = sanitize($_POST['phone']   ?? '');
$service = sanitize($_POST['service'] ?? '');
$message = sanitize($_POST['message'] ?? '');

/* ── VALIDATE ──────────────────────────────────────────── */
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Please enter a message (at least 10 characters).';
}

if (!empty($errors)) {
    respond(false, implode(' ', $errors));
}

/* ── BUILD EMAIL ───────────────────────────────────────── */
$subject = $config['subject_prefix'] . ' New inquiry from ' . $name;

$body  = "You have a new inquiry from the Streamline website.\n\n";
$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$body .= "CONTACT DETAILS\n";
$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$body .= "Name    : " . $name    . "\n";
$body .= "Email   : " . $email   . "\n";
$body .= "Phone   : " . (!empty($phone)   ? $phone   : 'Not provided') . "\n";
$body .= "Service : " . (!empty($service) ? $service : 'Not specified') . "\n\n";
$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$body .= "MESSAGE\n";
$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$body .= $message . "\n\n";
$body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$body .= "Sent: " . date('F j, Y \a\t g:i A') . "\n";
$body .= "IP  : " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\n";

$headers  = "From: {$config['from_name']} <noreply@streamline.ph>\r\n";
$headers .= "Reply-To: {$name} <{$email}>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

/* ── SEND ──────────────────────────────────────────────── */
$sent = mail($config['to_email'], $subject, $body, $headers);

if ($sent) {
    $_SESSION['last_submit'] = $now;

    /* Optional: send auto-reply to the client */
    send_autoreply($email, $name);

    respond(true, "✓ Message sent! We'll get back to you within 24 hours.");
} else {
    // Log the error server-side if needed
    error_log("Streamline contact form mail() failed for: $email");
    respond(false, 'Mail server error. Please email us directly at team@streamline.ph');
}

/* ══════════════════════════════════════════════════════════
   HELPER FUNCTIONS
══════════════════════════════════════════════════════════ */

/**
 * Sanitize input: strip tags, trim whitespace, limit length.
 */
function sanitize(string $val, int $max = 1000): string {
    return substr(trim(strip_tags($val)), 0, $max);
}

/**
 * Return JSON response and exit.
 */
function respond(bool $success, string $message, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

/**
 * Send an auto-reply confirmation email to the client.
 */
function send_autoreply(string $to_email, string $to_name): void {
    $subject = 'We received your message — Streamline';
    $body    = "Hi {$to_name},\n\n";
    $body   .= "Thank you for reaching out to Streamline!\n\n";
    $body   .= "We've received your inquiry and one of our team members will get back to you within 24 hours.\n\n";
    $body   .= "In the meantime, feel free to:\n";
    $body   .= "  • Visit our website for more info\n";
    $body   .= "  • Email us directly: team@streamline.ph\n\n";
    $body   .= "We're excited to learn about your business and how we can help.\n\n";
    $body   .= "— The Streamline Team\n";
    $body   .= "Custom Software Solutions for Philippine SMEs\n";

    $headers  = "From: Streamline Team <team@streamline.ph>\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    @mail($to_email, $subject, $body, $headers);
}
