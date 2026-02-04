<?php

namespace App\Helpers;

/**
 * Clase helper para notificaciones
 * para limpiar y convertir HTML a texto plano.
 * @package App\Helpers
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-02
 */

class NotificationHelper
{
    public static function htmlToPlainText(string $html): string
    {
        $text = str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $html);

        $text = preg_replace('/<strong>(.*?)<\/strong>/i', '$1', $text);
        $text = preg_replace('/<b>(.*?)<\/b>/i', '$1', $text);

        $text = preg_replace('/<em>(.*?)<\/em>/i', '$1', $text);
        $text = preg_replace('/<i>(.*?)<\/i>/i', '$1', $text);

        $text = strip_tags($text);

        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

        $text = preg_replace('/\s+/', ' ', $text);

        $text = preg_replace('/\n+/', "\n", $text);

        return trim($text);
    }

    public static function htmlToWhatsAppText(string $html): string
    {
        $text = str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", $html);

        $text = preg_replace('/<strong>(.*?)<\/strong>/i', '*$1*', $text);
        $text = preg_replace('/<b>(.*?)<\/b>/i', '*$1*', $text);

        $text = preg_replace('/<em>(.*?)<\/em>/i', '_$1_', $text);
        $text = preg_replace('/<i>(.*?)<\/i>/i', '_$1_', $text);

        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', $text);
        $text = preg_replace('/\n+/', "\n", $text);

        return trim($text);
    }
}
