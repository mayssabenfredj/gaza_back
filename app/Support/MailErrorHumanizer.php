<?php

namespace App\Support;

use Throwable;

class MailErrorHumanizer
{
    /**
     * Short message for dashboard (no SMTP stack traces).
     */
    public static function forUser(Throwable $e): string
    {
        $raw = $e->getMessage();

        if (self::isAuthFailure($raw)) {
            return 'Connexion au serveur mail refusée. Vérifiez dans .env : MAIL_HOST=mail.handgoodness.org, MAIL_USERNAME=contact@handgoodness.org et le mot de passe du compte e-mail cPanel (pas Gmail).';
        }

        if (stripos($raw, 'connection') !== false || stripos($raw, 'timed out') !== false) {
            return 'Impossible de joindre le serveur mail (mail.handgoodness.org, port 465). Vérifiez le pare-feu ou l’hébergeur.';
        }

        if (stripos($raw, 'could not be established') !== false) {
            return 'Serveur SMTP injoignable. Contrôlez MAIL_HOST et MAIL_PORT (465 + ssl).';
        }

        return 'L’envoi des e-mails a échoué. Les détails sont enregistrés dans les logs serveur.';
    }

    public static function isAuthFailure(string $message): bool
    {
        return stripos($message, '535') !== false
            || stripos($message, 'BadCredentials') !== false
            || stripos($message, 'Username and Password not accepted') !== false
            || stripos($message, 'Failed to authenticate') !== false
            || stripos($message, 'authentication failed') !== false;
    }
}
