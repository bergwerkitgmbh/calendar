<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;


class AuthenticationController extends AbstractController
{
    #[Route('/login', methods: ['GET'], name: 'login')]
    public function getLogin(): Response
    {
        #return $app['twig']->render('login.html', $template_vars);
        return $this->render('login.html.twig', [
            'title' => 'AgenDAV Login',
        ]);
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