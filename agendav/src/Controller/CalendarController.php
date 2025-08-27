<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

#[Route('/calendars')]
class CalendarController extends AbstractController
{
    #[Route('/', methods: ['GET'], name: 'calendars')]
    public function getCalendar(Request $request,ParameterBagInterface $parameterBag): Response
    {
        return $this->render('calendar.html.twig', [
            'title'     => 'Calendars',
            'logo'      => $parameterBag->get('site.logo'),
            'footer'    => $parameterBag->get('site.footer'),
        ]);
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