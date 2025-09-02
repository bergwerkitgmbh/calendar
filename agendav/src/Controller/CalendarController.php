<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

use App\Controller\BaseController;
use App\CalDAV\Resource\Calendar;
use App\Data\Transformer\CalendarTransformer;
use App\Services\Uuid;
use App\Services\CaldavClient;
use App\Services\CalendarFinder;
use App\Services\Fractal;

use League\Fractal\Resource\Collection;

#[Route('/calendars')]
class CalendarController extends BaseController
{
    #[Route('', methods: ['GET'], name: 'calendars.get')]
    public function getCalendar(Request $request, CalendarFinder $calendarFinderService, Fractal $fractal): Response
    {
        $calendars = $calendarFinderService->get()->getCalendars();
        $current_user_principal = $request->getSession()->get('principal_url');

        $collection = new Collection($calendars, new CalendarTransformer($current_user_principal), 'calendars');

        return new JsonResponse( $fractal->get()->createData($collection)->toArray() );

        /*
        return $this->render('calendar.html.twig', [
            'title'     => 'Calendars',
            'logo'      => $parameterBag->get('site.logo'),
            'footer'    => $parameterBag->get('site.footer'),
            'scripts' => ['app.js'],
        ]);
        */
    }

    #[Route('', methods: ['POST'], name: 'calendars.create')]
    public function postCalendar(Request $request, Uuid $uuid_service, CaldavClient $caldavClient): Response
    {
        if ( !$this->validateInput($request, ['displayname', 'calendar_color'])) {
            return $this->generateError('missing fields');
        }

        $calendar_home_set = $request->getSession()->get('calendar_home_set');
        $url = $calendar_home_set . $uuid_service->generate();

        $calendar = new Calendar($url, [
            Calendar::DISPLAYNAME => $request->get('displayname'),
            Calendar::COLOR => $request->get('calendar_color'),
        ]);

        $caldavClient->get()->createCalendar($calendar);

        return $this->generateSuccess();
    }

    #[Route('/delete', methods: ['POST'], name: 'calendars.delete')]
    public function deleteCalendar(): Response
    {
        return new Response('<h3>deleteCalendar dummy<h3>');
    }

    #[Route('/save', methods: ['POST'], name: 'calendars.save')]
    public function saveCalendar(): Response
    {
        return new Response('<h3>saveCalendar dummy<h3>');
    }
}