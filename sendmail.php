<?php
$to = "yasser.elsherif@groovon.com"; // Replace with the recipient's email
$subject = "🏟 Welcome to the Founders Club for Venues!";
$firstName = "Yasser"; // Replace with dynamic name if needed

// HTML email content
$message = <<<HTML
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Welcome to the Founders Club</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; margin: 0; padding: 0;">
  <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; overflow: hidden;">
    <tr>
      <td style="background-color: #4B0082; color: #ffffff; text-align: center; padding: 30px 20px;">
        <h1 style="margin: 0; font-size: 24px;">👑 Welcome to the Founders Club for Venues 👑</h1>
      </td>
    </tr>
    <tr>
      <td style="padding: 30px 20px; color: #333333;">
        <p style="font-size: 16px;">Hi <strong>{$firstName}</strong>,</p>
        <p style="font-size: 16px;">Congratulations! You’ve joined the <strong>Groovon Founders Club for Venues</strong>. This exclusive opportunity gives you a front-row seat in reshaping the future of live music.</p>
        <p style="font-size: 16px;">As a Founding Venue, you’ll enjoy:</p>
        <ul style="font-size: 16px; padding-left: 20px;">
          <li>⭐ Lifetime recognition &amp; exclusive perks</li>
          <li>🏆 Featured placement in Groovon’s venue listings</li>
          <li>📊 Early access to booking, ticketing, and audience insights tools</li>
        </ul>
        <p style="font-size: 16px;">You’re not just hosting shows — you’re fueling the future of live music.</p>
        <p style="font-size: 16px;">Stay tuned for updates.</p>
        <p style="font-size: 16px;">Warm regards,<br><strong>Team Groovon</strong></p>
      </td>
    </tr>
    <tr>
      <td style="background-color: #f0f0f0; text-align: center; padding: 20px; font-size: 12px; color: #777777;">
        © 2025 Groovon. All rights reserved.
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

// Email headers
$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: Groovon <no-reply@groovon.com>" . "\r\n";

// Send the email
if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully to {$to}";
} else {
    echo "Failed to send email.";
}
?>
