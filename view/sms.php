// Send an SMS using Twilio's REST API and PHP
<?php
// Required if your environment does not handle autoloading
require __DIR__ . '../twilio-php-main/src/Twilio/autoload.php';

// Your Account SID and Auth Token from console.twilio.com
$sid = "VOTRE_ACCOUNT_SID";
$token = "VOTRE_AUTH_TOKEN";
$client = new Twilio\Rest\Client($sid, $token);

// Use the Client to make requests to the Twilio REST API
$client->messages->create(
    // The number you'd like to send the message to
    '+216XXXXXXXX',
    [
        // A Twilio phone number you purchased at https://console.twilio.com
        'from' => '+1XXXXXXXXXX',
        // The body of the text message you'd like to send
        'body' => "Message de test"
    ]
);