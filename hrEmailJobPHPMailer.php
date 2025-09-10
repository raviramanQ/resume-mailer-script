<?php
/**
 * PHP Script to send job application emails to HR for MERN Stack positions using PHPMailer
 * Author: Ravi Raman
 * Email: raviraman03111996@gmail.com
 */

// Download PHPMailer using: composer require phpmailer/phpmailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Configuration
$senderEmail = "raviraman03111996@gmail.com";
$senderName  = "Ravi Raman";
$appPassword = ""; // Your Gmail App Password

// Resume attachment path
$resumePath = "Ravi_raman_CV.pdf"; // Make sure file exists in script directory

// Array of HR email addresses - update daily
$hrEmails = [
    "raviraichand143@gmail.com"
];

// Email subject
$subject = "Application for MERN Full Stack Developer | 3.5 Yrs Exp | Ravi Raman";

// Email body (HTML)
$emailBody = "
<html>
  <body style='font-family: Arial, sans-serif; line-height:1.6; color:#333;'>
    
    <p>Dear Recruitment Team,</p>

    <p>I am writing to apply for the MERN Full Stack Developer position. With 3.5 years of experience building scalable web applications using the MERN stack (MongoDB, Express.js, React.js, Node.js), I have delivered high-performing solutions such as e-commerce platforms handling 10K+ daily transactions, real-time dashboards with 60% faster load times, and secure systems deployed on AWS.</p>

    <h3>Achievements:</h3>
    <ul>
      <li><b>91Wheels.com</b> - Next.js platform serving thousands of users daily with seamless UI/UX</li>
      <li><b>Lead Management System</b> - improved efficiency by <b>40%</b></li>
      <li><b>E-commerce backend</b> - handled <b>10K+ daily transactions</b></li>
      <li><b>Real-time dashboards</b> - achieved <b>60% faster load times</b></li>
      <li><b>Secure authentication & payments</b> with AWS deployments</li>
    </ul>

    <h3>Key Skills:</h3>
    <div style='background:#f4f6f9; padding:12px; border-radius:8px; font-size:14px;'>
      <p><b style='color:#1a73e8;'>Frontend:</b> JavaScript, TypeScript, React.js, Next.js, HTML, CSS, Tailwind, jQuery, Webpack, Vite, Parcel</p>
      <p><b style='color:#1a73e8;'>Backend:</b> Node.js, Express.js, Microservices</p>
      <p><b style='color:#1a73e8;'>Databases:</b> MongoDB, MySQL, Redis, ElasticSearch</p>
      <p><b style='color:#1a73e8;'>DevOps & Tools:</b> AWS, Docker, Git, GitHub, Vercel, Netlify, Firebase, RabbitMQ</p>
    </div>

    

    <p>Please find my resume attached to this email for your consideration.</p>

    <p>
      📌 <b>Portfolio:</b> <a href='https://my-portfolio-rr-aman.vercel.app'>my-portfolio-rr-aman.vercel.app</a><br>
      🔗 <b>LinkedIn:</b> <a href='https://linkedin.com/in/ravi-raman-56604a184'>linkedin.com/in/ravi-raman-56604a184</a><br>
      💻 <b>GitHub:</b> <a href='https://github.com/raviramanQ'>github.com/raviramanQ</a>
    </p>

    <p>I would welcome the opportunity to discuss how my skills and experience align with your team's goals.</p>

    <p>
      Best regards,<br>
      <b>Ravi Raman</b><br>
      📧 <a href='mailto:raviraman03111996@gmail.com'>raviraman03111996@gmail.com</a><br>
      📞 +91 88-510-48263
    </p>
  </body>
</html>
";

// Function to send email
function sendEmailWithPHPMailer($to, $subject, $body, $senderEmail, $senderName, $appPassword, $resumePath = null) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $senderEmail;
        $mail->Password   = $appPassword;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Additional security settings
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        // Recipients
        $mail->setFrom($senderEmail, $senderName);
        $mail->addAddress($to);
        $mail->addReplyTo($senderEmail, $senderName);

        // Attachment
        if ($resumePath && file_exists($resumePath)) {
            $mail->addAttachment($resumePath);
        }

        // Content
        $mail->isHTML(true); // HTML email enabled
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $result = $mail->send();

        if ($result) {
            echo "<br><strong>SMTP Response:</strong> Email queued successfully<br>";
            return true;
        } else {
            return "Send failed but no exception thrown";
        }

    } catch (Exception $e) {
        return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Main execution
echo "<h2>MERN Stack Job Application Email Sender (PHPMailer)</h2>\n";
echo "<p>Sending emails from: $senderEmail</p>\n";

if (empty($appPassword)) {
    echo "<p style='color: red;'>❌ ERROR: Gmail App Password not configured!</p>\n";
    exit;
}

// Check if resume file exists
if (file_exists($resumePath)) {
    echo "<p style='color: blue;'>✓ Resume found: $resumePath</p>\n";
} else {
    echo "<p style='color: orange;'>⚠ Warning: Resume file not found at $resumePath</p>\n";
    echo "<p>Emails will be sent without attachment.</p>\n";
}

$successCount = 0;
$failureCount = 0;

foreach ($hrEmails as $index => $hrEmail) {
    echo "<p>Sending email " . ($index + 1) . " to: $hrEmail ... ";
    
    $result = sendEmailWithPHPMailer($hrEmail, $subject, $emailBody, $senderEmail, $senderName, $appPassword, $resumePath);
    
    if ($result === true) {
        echo "<span style='color: green;'>✓ SUCCESS</span></p>\n";
        $successCount++;
    } else {
        echo "<span style='color: red;'>✗ FAILED: $result</span></p>\n";
        $failureCount++;
    }
    
    sleep(1); // delay between emails
}

echo "<hr>\n";
echo "<h3>Email Sending Summary:</h3>\n";
echo "<p>Total emails attempted: " . count($hrEmails) . "</p>\n";
echo "<p style='color: green;'>Successful: $successCount</p>\n";
echo "<p style='color: red;'>Failed: $failureCount</p>\n";
?>
