<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/preferences')]
class PreferencesController
{
    #[Route('/', methods: ['GET'])]
    public function getPreferences(): Response
    {
        return new Response('<h3>preferences dummy<h3>');
    }

    #[Route('/', methods: ['POST'], name: 'preferences')]
    public function postPreferences(): Response
    {
        return new Response('<h3>preferences dummy<h3>');
    }
}