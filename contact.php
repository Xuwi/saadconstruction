<?php
$to = "info@darensaadconstruction.com";
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$service = trim($_POST["service"] ?? "");
$message = trim($_POST["message"] ?? "");

function clean_header($value) {
    return str_replace(array("\r", "\n"), "", $value);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

if ($name === "" || $email === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Message not sent</title><link rel='stylesheet' href='css/saad-custom.css'></head><body><section class='section'><div class='wrap'><div class='notice'><h1>Message not sent</h1><p>Please complete your name, a valid email address, and your message.</p><a class='btn' href='contact.html'>Back to contact</a></div></div></section></body></html>";
    exit;
}

$subject = "Website enquiry from " . clean_header($name);
$body = "Name: $name\nEmail: $email\nPhone: $phone\nProject type: $service\n\nMessage:\n$message\n";
$headers = "From: " . clean_header($email) . "\r\nReply-To: " . clean_header($email) . "\r\n";

$sent = mail($to, $subject, $body, $headers);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $sent ? "Message sent" : "Message received"; ?> | Saad Construction</title>
  <link rel="stylesheet" href="css/saad-custom.css">
</head>
<body>
  <section class="section">
    <div class="wrap">
      <div class="notice">
        <h1><?php echo $sent ? "Thank you. Your message has been sent." : "Thank you. Your message has been received."; ?></h1>
        <p><?php echo $sent ? "We will respond as soon as possible." : "The server could not confirm email delivery. Please also contact us directly at info@darensaadconstruction.com or +260 975 551 199."; ?></p>
        <a class="btn" href="index.html">Back to home</a>
      </div>
    </div>
  </section>
</body>
</html>
