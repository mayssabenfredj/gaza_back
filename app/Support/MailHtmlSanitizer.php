<?php

namespace App\Support;

class MailHtmlSanitizer
{
    /**
     * Remove dangerous tags from admin-provided HTML (trusted admins only).
     */
    public static function sanitize(string $html): string
    {
        $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html);
        $html = preg_replace('#<style\b[^>]*>.*?</style>#is', '', $html);
        $html = preg_replace('#<iframe\b[^>]*>.*?</iframe>#is', '', $html);
        $html = preg_replace('#<(object|embed|form)\b[^>]*>.*?</\1>#is', '', $html);

        return $html;
    }
}
