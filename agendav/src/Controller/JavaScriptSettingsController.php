<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

class JavaScriptSettingsController
{
    #[Route('/jssettings', methods: ['GET'], name: 'settings.js')]
    public function getJssettings(): Response
    {
        return new Response('<h3>getJssettings dummy<h3>');
    }
}