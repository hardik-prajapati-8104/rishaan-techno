
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}

// Recipient email
$to = "hello@rishaantechno.com";

// Get and sanitize form data
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$company = trim($_POST['cname'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate required fields
if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($company) ||
    empty($service) ||
    empty($message)
) {
    exit("Please complete all required fields.");
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

// Prevent email header injection
$name    = str_replace(["\r", "\n"], '', $name);
$phone   = str_replace(["\r", "\n"], '', $phone);
$company = str_replace(["\r", "\n"], '', $company);
$service = str_replace(["\r", "\n"], '', $service);

// Email subject
$subject = "New Website Inquiry - Rishaan Techno";

// Email content
$body = "
NEW CONTACT FORM SUBMISSION
============================

Full Name: $name

Email Address: $email

Contact Number: $phone

Company Name: $company

Interested Service: $service

Project Message:
$message

============================
Submitted From: Rishaan Techno Website
";

// Email headers
$headers  = "From: Rishaan Techno <noreply@rishaantechno.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send email
if (mail($to, $subject, $body, $headers)) {

    echo "<script>
        alert('Thank you! Your inquiry has been submitted successfully.');
        window.location.href = 'contact.php';
    </script>";

} else {

    echo "<script>
        alert('Sorry! Your message could not be sent. Please try again later.');
        window.history.back();
    </script>";

}

?>
