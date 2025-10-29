<?php
// Email configuration
$to = "panashechivhanga99@gmail.com";
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// Set response header
header('Content-Type: application/json');

// Check if form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and validate input
    $name = filter_var(trim($_POST["name"]), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = filter_var(trim($_POST["subject"]), FILTER_SANITIZE_STRING);
    $message = filter_var(trim($_POST["message"]), FILTER_SANITIZE_STRING);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email format"]);
        exit;
    }
    
    // Check if fields are empty
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }
    
    // Build email headers
    $headers .= "From: " . $name . " <" . $email . ">" . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    
    // Build email subject
    $email_subject = "Portfolio Contact: " . $subject;
    
    // Build email body
    $email_body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #00d4ff, #6366f1); padding: 20px; color: white; }
            .content { background: #f4f4f4; padding: 20px; }
            .info { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #00d4ff; }
            .label { font-weight: bold; color: #6366f1; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>New Contact Form Submission</h2>
            </div>
            <div class='content'>
                <div class='info'>
                    <p><span class='label'>Name:</span> " . htmlspecialchars($name) . "</p>
                </div>
                <div class='info'>
                    <p><span class='label'>Email:</span> " . htmlspecialchars($email) . "</p>
                </div>
                <div class='info'>
                    <p><span class='label'>Subject:</span> " . htmlspecialchars($subject) . "</p>
                </div>
                <div class='info'>
                    <p><span class='label'>Message:</span></p>
                    <p>" . nl2br(htmlspecialchars($message)) . "</p>
                </div>
            </div>
        </div>
    </body>