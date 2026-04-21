<?php
function sendSMS($number, $message) {
    $api_key = defined('SMS_API_KEY') ? SMS_API_KEY : '';
    $sender = 'SEMAPHORE';
    $ch = curl_init();
    $parameters = [
        'apikey' => $api_key,
        'number' => $number,
        'message' => $message,
        'sendername' => $sender
    ];
    curl_setopt($ch, CURLOPT_URL, 'https://semaphore.co/api/v4/messages');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parameters));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

function formatPhoneNumber($number) {
    // Remove all non-numeric characters
    $number = preg_replace('/[^0-9]/', '', $number);
    
    // Ensure it starts with Philippine country code
    if (strlen($number) == 10) {
        $number = '63' . $number;
    } elseif (strlen($number) == 11 && substr($number, 0, 1) == '0') {
        $number = '63' . substr($number, 1);
    }
    
    return $number;
}

function sendDocumentNotification($contact_number, $resident_name, $document_type, $status, $request_id) {
    $formatted_number = formatPhoneNumber($contact_number);
    $message = "Hi $resident_name! Your document request for $document_type (ID: $request_id) has been $status. Please visit the barangay hall for document pickup.";
    
    return sendSMS($formatted_number, $message);
}

function sendPaymentConfirmation($contact_number, $resident_name, $amount, $receipt_number) {
    $formatted_number = formatPhoneNumber($contact_number);
    $message = "Hi $resident_name! Your payment of ₱$amount has been successfully processed. Receipt #: $receipt_number. Thank you!";
    
    return sendSMS($formatted_number, $message);
}
?>
