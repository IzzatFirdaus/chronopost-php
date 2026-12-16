<?php
// Local configuration template. Copy to config.php and adjust for your machine.
$dbHost = '127.0.0.1';
$dbPort = 3306;
$dbUser = 'chronopost_app';
$dbPass = 'CHANGE_ME';
$dbName = 'chronopost_dev';

// Application base URL, used for links and e-mail templates.
$appBaseUrl = 'http://localhost:8080';

// SMTP for parcel notifications. Leave empty to disable e-mail.
$smtpHost = '';
$smtpPort = 587;
$smtpUser = '';
$smtpPass = '';

// Where disabled e-mail notifications are logged. Default (when empty or unset)
// is one level above the web root, so the log cannot be downloaded over HTTP.
$notificationLogPath = '';
