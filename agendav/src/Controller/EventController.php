<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

use App\Controller\BaseController;
use App\Services\DateHelper;
use App\Services\EventBuilder;
use App\Services\CaldavClient;
use App\Services\Fractal;
use App\CalDAV\Resource\CalendarObject;
use App\CalDAV\Resource\Calendar;
use App\Event\FullCalendarEvent;
use App\Data\Transformer\FullCalendarEventTransformer;
use League\Fractal\Resource\Collection;

class EventController extends BaseController
{
    const TIMED_TO_TIMED = 0;
    const TIMED_TO_ALLDAY = 1;
    const ALLDAY_TO_TIMED = 2;
    const ALLDAY_TO_ALLDAY = 3;
    const ALLDAY_TYPE = 1;

    // protected by AuthMiddleware
    #[Route('/events', methods: ['GET'], name: 'events.get')]
    public function getEvent(
        Request $request,
        CaldavClient $caldavClientService,
        Fractal $fractalService
    ): Response
    {
        // validate Request
        if ( !$this->validateInput($request, ['calendar', 'timezone', 'start', 'end']) ) {
            return $this->generateException('messages.error_invalidinput');
        }

        $calendar = new Calendar($request->get('calendar'));
        $timezone = new \DateTimeZone($request->get('timezone'));
        $start = DateHelper::fullcalendarToDateTime($request->get('start'), $timezone);
        $end = DateHelper::fullcalendarToDateTime($request->get('end'), $timezone);

        // These are needed to query the server
        $utc = new \DateTimeZone('UTC');
        $start_string = $start->setTimezone($utc)->format('Ymd\THis\Z');
        $end_string = $end->setTimezone($utc)->format('Ymd\THis\Z');


        #$execution_fetch_start = microtime(true);

        if ( null === ($request->get('uid')) ) {
            $objects = $caldavClientService->get()->fetchObjectsOnCalendar($calendar, $start_string, $end_string);
        } else {
            $object = $caldavClientService->get()->fetchObjectByUid($calendar, $request->get('uid'));
            $objects = array($object);
        }

        #$execution_fetch_end = microtime(true);

        #$execution_parse_start = microtime(true);
        function buildFullCalendarEvents(
            Calendar $calendar,
            array $objects,
            \DateTimeImmutable $start,
            \DateTimeImmutable $end
        )
        {
            $result = [];
    
            foreach ($objects as $object) {
                $master_event = $object->getEvent();
                $instances = $master_event->expand($start, $end);
                $fullcalendar_events = FullCalendarEvent::generateFrom(
                    $object,
                    $calendar,
                    $instances
                );
                $result = array_merge($result, $fullcalendar_events);
            }
    
            return $result;
        }
        $fullcalendar_events = buildFullCalendarEvents($calendar, $objects, $start, $end);
        #$execution_parse_end = microtime(true);

        #$this->addPerformanceHeaders(
        #    $execution_fetch_end - $execution_fetch_start,
        #    $execution_parse_end - $execution_parse_start
        #);

        $transformer = new FullCalendarEventTransformer($timezone);
        $collection = new Collection($fullcalendar_events, $transformer);

        return new JsonResponse($fractalService->get('PlainSerializer')->createData($collection)->toArray());
    }

    // protected by AuthMiddleware
    #[Route('/eventbase', methods: ['GET'], name: 'events.base')]
    public function baseEvent(Request $request, CaldavClient $caldavClientService, Fractal $fractalService): Response
    {
        // validate Request
        if ( !$this->validateInput($request, ['calendar', 'uid', 'timezone']) ) {
            return $this->generateException('messages.error_invalidinput');
        }

        $calendar = new Calendar($request->get('calendar'));
        $timezone = new \DateTimeZone($request->get('timezone'));
        $uid = $request->get('uid');

        #$execution_fetch_start = microtime(true);
        $object = $caldavClientService->get()->fetchObjectByUid($calendar, $uid);
        #$execution_fetch_end = microtime(true);

        #$execution_parse_start = microtime(true);

        $fullcalendar_event = [];

        $master_event = $object->getEvent();
        $base_instance = array($master_event->getEventInstance());
        $fullcalendar_events = FullCalendarEvent::generateFrom(
            $object,
            $calendar,
            $base_instance
        );

        $fullcalendar_event = current($fullcalendar_events);

        #$execution_parse_end = microtime(true);

        // performance headers not implemented yet
        #$total_fetch = sprintf('%.4F', $execution_fetch_end - $execution_fetch_start);
        #$total_parse = sprintf('%.4F', $execution_parse_end - $execution_parse_start);

        #$this->addHeader("X-Fetch-Time", $total_fetch);
        #$this->addHeader("X-Parse-Time", $total_parse);

        $transformer = new \App\Data\Transformer\FullCalendarEventTransformer($timezone);
        $item = new \League\Fractal\Resource\Item($fullcalendar_event, $transformer);

        return new JsonResponse($fractalService->get('PlainSerializer')->createData($item)->toArray());
    }

    // protected by AuthMiddleware
    #[Route('/events/drop', methods: ['POST'], name: 'events.drop')]
    public function dropEvent(Request $request, CaldavClient $caldavClientService): Response
    {
        // validate Request
        if ( !$this->validateInput($request, ['calendar', 'uid', 'timezone']) ) {
            return $this->generateException('messages.error_invalidinput');
        }

        $client = $caldavClientService->get();

        $timezone = new \DateTimeZone($request->get('timezone'));
        $calendar = $client->getCalendarByUrl($request->get('calendar'));
        $resource = $client->fetchObjectByUid($calendar, $request->get('uid'));

        $recurrence_id = null;

        if (!empty($request->get('recurrence_id'))) {
            $recurrence_id = \App\Event\RecurrenceId::buildFromString($request->get('recurrence_id'));
        }

        $event = $resource->getEvent();
        $instance = $event->getEventInstance($recurrence_id);

        if ($instance === null) {
            throw new \UnexpectedValueException('Empty VCALENDAR?');
        }

        $minutes = (integer) $request->get('delta');

        $was_allday = $request->get('was_allday');
        $now_allday = $request->get('allday');
        $start = $instance->getStart();
        $end = $instance->getEnd();

        if ($was_allday === 'false' && $now_allday === 'false') {
            $start = DateHelper::addMinutesTo($start, $minutes);
            $end = DateHelper::addMinutesTo($end, $minutes);
            $allday = false;
        }

        if ($was_allday === 'false' && $now_allday === 'true') {
            // Ignore original time, switch to UTC at 00:00:00
            $start = DateHelper::getStartOfDayUTC($start);
            $start = DateHelper::addMinutesTo($start, $minutes);

            // defaultAllDayEventDuration (Fullcalendar) is set to 1 day
            $end = DateHelper::addMinutesTo($start, 60*24);
            $allday = true;
        }

        if ($was_allday === 'true' && $now_allday === 'false') {
            // Original event is in UTC. Switch it to user timezone
            $start = DateHelper::switchTimeZone($start, $timezone);
            $start = DateHelper::addMinutesTo($start, $minutes);
            // defaultTimedEventDuration (Fullcalendar) is set to 1h
            $end = DateHelper::addMinutesTo($start, 60);
            $allday = false;
        }

        if ($was_allday === 'true' && $now_allday === 'true') {
            $start = DateHelper::addMinutesTo($start, $minutes);
            $end = DateHelper::addMinutesTo($end, $minutes);
            $allday = true;
        }

        $instance->setStart($start, $allday);
        $instance->setEnd($end, $allday);
        $instance->touch();

        $event->storeInstance($instance);
        $resource->setEvent($event);
        $response = $client->uploadCalendarObject($resource);

        return $this->generateSuccess([
            'etag' => $response->getHeaderLine('ETag'),
        ]);
    }

    // protected by AuthMiddleware
    #[Route('/events/resize', methods: ['POST'], name: 'events.resize')]
    public function resizeEvent(Request $request, CaldavClient $caldavClientService): Response
    {
        // validate Request
        if ( !$this->validateInput($request, ['calendar', 'uid', 'timezone']) ) {
            return $this->generateException('messages.error_invalidinput');
        }

        $client = $caldavClientService->get();

        $timezone = new \DateTimeZone($request->get('timezone'));
        $calendar = $client->getCalendarByUrl($request->get('calendar'));
        $resource = $client->fetchObjectByUid($calendar, $request->get('uid'));

        $recurrence_id = null;

        if (!empty($request->get('recurrence_id'))) {
            $recurrence_id = \App\Event\RecurrenceId::buildFromString($request->get('recurrence_id'));
        }

        $event = $resource->getEvent();
        $instance = $event->getEventInstance($recurrence_id);

        if ($instance === null) {
            throw new \UnexpectedValueException('Empty VCALENDAR?');
        }

        $minutes = (integer) $request->get('delta');

        $end = $instance->getEnd();
        $end = DateHelper::addMinutesTo($end, $minutes);

        $instance->setEnd($end, $instance->isAllDay());
        $instance->touch();

        $event->storeInstance($instance);
        $resource->setEvent($event);
        $response = $client->uploadCalendarObject($resource);

        return $this->generateSuccess([
            'etag' => $response->getHeaderLine('ETag'),
        ]);
    }

    // protected by AuthMiddleware
    #[Route('/events/delete', methods: ['POST'], name: 'events.delete')]
    public function deleteEvent(Request $request, CaldavClient $caldavClientService): Response
    {
        // validate Request
        if ( !$this->validateInput($request, ['calendar', 'uid', 'href', 'etag']) ) {
            return $this->generateException('messages.error_invalidinput');
        }

        $client = $caldavClientService->get();

        // Load calendar object
        $calendar = $client->getCalendarByUrl($request->get('calendar'));
        $uid = $request->get('uid');
        $object = $client->fetchObjectByUid($calendar, $uid);
        $object->setEtag($request->get('etag'));

        // Single instance removal. We need the full object
        if (!empty($request->get('recurrence_id'))) {

            $recurrence_id_string = $request->get('recurrence_id');
            $recurrence_id = \App\Event\RecurrenceId::buildFromString($recurrence_id_string);
    
            $event = $object->getEvent();
            $event->removeInstance($recurrence_id);
            $object->setEvent($event);
    
            $response = $client->uploadCalendarObject($object);
    
            return $this->generateSuccess([
                'etag' => $response->getHeaderLine('ETag'),
            ]);
        }

        $client->deleteCalendarObject($object);
        return $this->generateSuccess();
    }

    // protected by AuthMiddleware
    #[Route('/events/save', methods: ['POST'], name: 'events.save')]
    public function saveEvent(Request $request, EventBuilder $builderService, CaldavClient $caldavClient): Response
    {
        // validate nessecary fields
        if ( !$this->validateInput($request, ['calendar','summary','timezone','start','end']) ) {
            return $this->generateException('messages.error_empty_fields');
        }

        // check if request aims to modify an existing calendar and validate the request
        $request_is_modification = !empty($request->get('uid'));
        if ( $request_is_modification && !$this->validateInput($request, ['etag','original_calendar']) ) {
            return $this->generateException('messages.error_empty_fields');
        }

        // Check if end >= start
        $start = DateHelper::frontEndToDateTime($request->get('start'), new \DateTimeZone('UTC'));
        $end = DateHelper::frontEndToDateTime($request->get('end'), new \DateTimeZone('UTC'));
        if ($end < $start) {
            return $this->generateException('messages.error_invalidinput');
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
