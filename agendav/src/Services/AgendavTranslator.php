<?php

namespace App\Services;

// Translator
class AgendavTranslator
{
    public function get(string $locale): array
    {
        return require_once __DIR__ . '/../../translations/messages.' . $locale . '.php';
    }
}
