<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use App\Controller\BaseController;
use App\Services\DateHelper;
use App\Services\EventBuilder;
use App\Services\CaldavClient;
use App\CalDAV\Resource\CalendarObject;

#[Route('/events')]
class EventController extends BaseController
{
    #[Route('', methods: ['GET'])]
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
    public function saveEvent(Request $request, EventBuilder $builderService, CaldavClient $caldavClient): Response
    {
        // validate nessecary fields
        if ( !$this->validateInput($request, ['calendar','summary','timezone','start','end']) ) {
            return $this->generateError('missing fields');
        }

        // check if request aims to modify an existing calendar and validate the request
        $request_is_modification = !empty($request->get('uid'));
        if ( $request_is_modification && !$this->validateInput($request, ['etag','original_calendar']) ) {
            return $this->generateError('missing fields');
        }

        // Check if end >= start
        $start = DateHelper::frontEndToDateTime($request->get('start'), new \DateTimeZone('UTC'));
        $end = DateHelper::frontEndToDateTime($request->get('end'), new \DateTimeZone('UTC'));
        if ($end < $start) {
            return $this->generateError('check start and end fields');
        }

        // validate values nessecary to modify an existing event
        if ( $this->validateInput($request, ['etag','original_calendar']) ) {

            $source_calendar = $caldavClient->get()->getCalendarByUrl(
                $request->get('original_calendar')
            );
            $destination_calendar = $caldavClient->get()->getCalendarByUrl($request->get('calendar'));
    
            // Fetch current event to apply modifications to it
            $uid = $request->get('uid');
            $source_object = $caldavClient->get()->fetchObjectByUid($source_calendar, $uid);
            $event = $source_object->getEvent();

            $instance = $builderService->get()->createEventInstanceWithInput( $event, $request->request->all() );
            $event->storeInstance($instance);
    
            $object = CalendarObject::generateOnCalendar($destination_calendar, $uid);
            $object->setEtag($request->get('etag'));
            $object->setEvent($event);
    
            // New object, so don't overwrite existing objects
            if ($source_calendar->getUrl() !== $destination_calendar->getUrl()) {
                $object->setEtag(null);
            }
    
            $caldavClient->get()->uploadCalendarObject($object);
    
            if ($source_calendar->getUrl() !== $destination_calendar->getUrl()) {
                $caldavClient->get()->deleteCalendarObject($source_object);
    
                return $this->generateSuccess([
                    $request->get('original_calendar'),
                    $request->get('calendar')
                ]);
            }
    
            // Frontend expects us to return the list of affected calendars
            return $this->generateSuccess([ $request->get('calendar') ]);
        }

        $calendar = $caldavClient->get()->getCalendarByUrl($request->get('calendar'));

        // Create a new CalendarObject inside $calendar
        $uid = \App\Services\Uuid::generate();
        $object = CalendarObject::generateOnCalendar($calendar, $uid);
        $event = $builderService->get()->createEvent($uid);

        $instance = $builderService->get()->createEventInstanceWithInput($event, $request->request->all());

        $event->storeInstance($instance);
        $object->setEvent($event);
        $caldavClient->get()->uploadCalendarObject($object);

        // Frontend expects us to return the list of affected calendars
        return $this->generateSuccess([ $request->get('calendar') ]);



    }
}