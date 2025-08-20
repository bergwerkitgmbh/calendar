<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

class KeepAliveController
{
    #[Route('/keepalive', methods: ['GET'])]
    public function getKeepAlive(): Response
    {
        return new Response('<h3>getKeepAlive dummy<h3>');
    }
}