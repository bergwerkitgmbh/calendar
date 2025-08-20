<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/events')]
class EventController
{
    #[Route('/', methods: ['GET'])]
    public function getEvent(): Response
    {
        return new Response('<h3>getEvent dummy<h3>');
    }

    #[Route('/base', methods: ['GET'])]
    public function baseEvent(): Response
    {
        return new Response('<h3>baseEvent dummy<h3>');
    }

    #[Route('/drop', methods: ['POST'])]
    public function dropEvent(): Response
    {
        return new Response('<h3>dropEvent dummy<h3>');
    }

    #[Route('/resize', methods: ['POST'])]
    public function resizeEvent(): Response
    {
        return new Response('<h3>resizeEvent dummy<h3>');
    }

    #[Route('/delete', methods: ['POST'])]
    public function deleteEvent(): Response
    {
        return new Response('<h3>deleteEvent dummy<h3>');
    }

    #[Route('/save', methods: ['POST'])]
    public function saveEvent(): Response
    {
        return new Response('<h3>saveEvent dummy<h3>');
    }
}