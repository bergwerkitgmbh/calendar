<?php

namespace App\CalDAV\Resource;

/*
 * Copyright (C) Jorge López Pérez <jorge@adobo.org>
 *
 *  This file is part of AgenDAV.
 *
 *  AgenDAV is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  any later version.
 *
 *  AgenDAV is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with AgenDAV.  If not, see <http://www.gnu.org/licenses/>.
 */

use App\CalDAV\Resource\Calendar;

/**
 * Represents a calendar object (with iCalendar contents) that is placed
 * on a calendar collection
 */
class CalendarObject
{
    /**
     * Some property names required from outside
     */
    const DATA = '{urn:ietf:params:xml:ns:caldav}calendar-data';
    const ETAG = '{DAV:}getetag';
    
    protected ?\App\Event $event;
    protected string $url;
    protected \App\CalDAV\Resource\Calendar $calendar;
    protected string|null $etag = null;

    public function __construct(string $url, ?\App\Event $event = null)
    {
        $this->url = $url;
        $this->event = $event;
    }

    // Getter for event
    public function getEvent(): \App\Event
    {
        return $this->event;
    }

    // Setter for event
    public function setEvent(\App\Event $event)
    {
        $this->event = $event;
        return $this;
    }

    // Getter for url
    public function getUrl(): string
    {
        return $this->url;
    }

    // Setter for url
    public function setUrl($url): \App\CalDAV\Resource\CalendarObject
    {
        $this->url = $url;
        return $this;
    }

    // Getter for calendar
    public function getCalendar(): \App\CalDAV\Resource\Calendar
    {
        return $this->calendar;
    }

    // Setter for calendar
    public function setCalendar(Calendar $calendar): \App\CalDAV\Resource\CalendarObject
    {
        $this->calendar = $calendar;
        return $this;
    }

    // Getter for etag
    public function getEtag(): string|null
    {
        return $this->etag;
    }

    // Setter for etag
    public function setEtag($etag): CalendarObject
    {
        $this->etag = $etag;
        return $this;
    }

    // Gets all event instances for a range of dates. If the event is not
    // recurrent, a single instance will be returned
    public function getEventInstances(\DateTimeInterface $start, \DateTimeInterface $end): array
    {
        $events = $this->getEvent()->expand(
            $start,
            $end,
            $this->getUrl(),
            $this->getEtag()
        );

        return $events;
    }


    // Returns the event stored in this object as an iCalendar text resource
    public function getRenderedEvent(): string
    {
        return $this->getEvent()->render();
    }


    // Creates a new CalendarObject with a given UID
    public static function generateOnCalendar(Calendar $calendar, string $uid): \App\CalDAV\Resource\CalendarObject
    {
        $url = $calendar->getUrl() . $uid . '.ics';

        $result = new self($url);
        $result->setCalendar($calendar);

        return $result;
    }
}
