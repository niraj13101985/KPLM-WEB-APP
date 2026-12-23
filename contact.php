<?php
// Set these two values before uploading.
$to   = 'info@kplmsolutions.com';          // where enquiries are delivered
$from = 'no-reply@kplmsolutions.com';      // an address on your GoDaddy domain

header('Content-Type: application/json');

function out($ok, $msg) { echo json_encode(['ok' => $ok, 'message' => $msg]); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 'Invalid request.');
if (!empty($_POST['website'])) out(true, 'Thank you!'); // honeypot for bots

function clean($v) { return trim(str_replace(["\r", "\n"], ' ', strip_tags((string)$v))); }

$name    = clean($_POST['name'] ?? '');
$email   = clean($_POST['email'] ?? '');
$service = clean($_POST['service'] ?? 'General enquiry');
$message = trim(strip_tags($_POST['message'] ?? ''));
$source  = clean($_POST['form_type'] ?? 'Website');

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    out(false, 'Please fill in all required fields with valid details.');
}

// Optional fields (present on the detailed Submit Query form)
$fields = [
    'company' => 'Company', 'phone' => 'Phone', 'industry' => 'Industry',
    'plm_version' => 'Current 3DX version', 'timeline' => 'Timeline',
    'budget' => 'Budget range', 'priority' => 'Priority',
];
$body = "Form: $source\nName: $name\nEmail: $email\nService: $service\n";
foreach ($fields as $key => $label) {
    $val = clean($_POST[$key] ?? '');
    if ($val !== '') $body .= "$label: $val\n";
}
$body .= "\nRequirement:\n$message\n";

$subject = "[$source] $service - $name";
$headers = "From: $from\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
    out(true, 'Thank you! We will contact you within one business day.');
}
out(false, 'Sorry, we could not send your message. Please email us directly.');
