<?php

namespace App\Libraries;

class NotificationService
{
    public function sendRegistrationEmail($userEmail, $eventTitle)
    {
        $enabled = filter_var((string) env('notification.emailEnabled', 'false'), FILTER_VALIDATE_BOOLEAN);
        if (!$enabled) {
            if (function_exists('log_message')) {
                log_message('info', 'Email disabled. Would send registration email to {email} for event "{event}"', [
                    'email' => (string) $userEmail,
                    'event' => (string) $eventTitle,
                ]);
            }
            return true;
        }

        $subject = "Registration Confirmed: $eventTitle";
        $message = "Hello!\n\nYour registration for the event '$eventTitle' has been successfully confirmed. We look forward to seeing you there!";
        $headers = "From: no-reply@eventreg.com\r\n";
        
        $ok = @mail($userEmail, $subject, $message, $headers);
        if (!$ok && function_exists('log_message')) {
            log_message('error', 'Failed to send registration email to {email} for event "{event}". Check SMTP settings.', [
                'email' => (string) $userEmail,
                'event' => (string) $eventTitle,
            ]);
        }
        return $ok;
    }
}
