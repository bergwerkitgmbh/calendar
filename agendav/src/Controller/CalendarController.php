<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

#[Route('/calendars')]
class CalendarController
{
    #[Route('/', methods: ['GET'], name: 'calendars')]
    public function getCalendar(Request $request): Response
    {
        return new Response('<h3>getCalendar dummy<h3>');
    }

    #[Route('/', methods: ['POST'])]
    public function postCalendar(): Response
    {
        return new Response('<h3>postCalendar dummy<h3>');
    }

    #[Route('/delete', methods: ['POST'])]
    public function deleteCalendar(): Response
    {
        return new Response('<h3>deleteCalendar dummy<h3>');
    }

    #[Route('/save', methods: ['POST'])]
    public function saveCalendar(): Response
    {
        return new Response('<h3>saveCalendar dummy<h3>');
    }
}