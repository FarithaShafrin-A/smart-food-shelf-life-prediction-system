<?php
// ================================
// ERROR REPORTING
// ================================
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ================================
// PHPMailer
// ================================
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// ================================
// DATABASE
// ================================
include "db.php";

// ================================
// CONFIG
// ================================
$adminEmail = "farithashafrin.a2023-2026@wavoowajeehacollege.in"; // Receiver email
$nearDays   = 3; // Near expiry = within 3 days

// ================================
// FETCH NEAR-EXPIRY ITEMS
// ================================
$sql = "
SELECT 
    food_name,
    expiry_date,
    DATEDIFF(expiry_date, CURDATE()) AS days_left
FROM food_items
WHERE expiry_date >= CURDATE()
AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL $nearDays DAY)
ORDER BY expiry_date ASC
";

$result = $conn->query($sql);

$items = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

// ================================
// IF ITEMS FOUND → SEND EMAIL
// ================================
if (!empty($items)) {

    $message = "⚠️ SMART FOOD EXPIRY ALERT ⚠️\n\n";
    $message .= "The following food items are nearing expiry:\n\n";

    foreach ($items as $item) {
        if ($item['days_left'] > 1) {
            $message .= "• {$item['food_name']} → Expires in {$item['days_left']} days (Date: {$item['expiry_date']})\n";
        } elseif ($item['days_left'] == 1) {
            $message .= "• {$item['food_name']} → Expires TOMORROW (Date: {$item['expiry_date']})\n";
        } else {
            $message .= "• {$item['food_name']} → Expires TODAY (Date: {$item['expiry_date']})\n";
        }
    }

    $message .= "\nPlease take action immediately.\n\n— Smart Food System";

    // ================================
    // SEND EMAIL
    // ================================
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'farithashafrin.a2023-2026@wavoowajeehacollege.in'; // Gmail
        $mail->Password   = 'dkqd lckf iefc cetd'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom($mail->Username, 'Smart Food Alert');
        $mail->addAddress($adminEmail);

        $mail->Subject = '⚠️ Food Near Expiry Alert';
        $mail->Body    = $message;

        $mail->send();
        echo "Expiry alert email sent successfully.";

    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }

} else {
    echo "No items are near expiry.";
}
?>
