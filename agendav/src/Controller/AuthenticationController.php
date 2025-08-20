<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

class AuthenticationController
{
    #[Route('/login', methods: ['GET'])]
    public function getLogin(): Response
    {
        return new Response('<h3>getLogin dummy<h3>');
    }

    #[Route('/login', methods: ['POST'])]
    public function postLogin(): Response
    {
        return new Response('<h3>postLogin dummy<h3>');
    }

    #[Route('/logout', methods: ['GET'])]
    public function getLogout(): Response
    {
        return new Response('<h3>getLogout dummy<h3>');
    }
}