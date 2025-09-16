<?php

namespace App\Services;

// ACL factory
class AgendavTranslator
{
    public function get($locale): array
    {
        return require_once __DIR__ . '/../../translations/messages.' . $locale . '.php';
    }
}