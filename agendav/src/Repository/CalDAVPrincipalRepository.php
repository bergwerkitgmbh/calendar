<?php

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

namespace App\Repository;

use App\Services\XMLToolkit;
use App\Services\CaldavClient;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

use App\Entity\Principal;
use App\CalDAV\Filter\PrincipalPropertySearch;


//Principals repository class that reads principals from a CalDAV server
class CalDAVPrincipalRepository
{

    protected $xml_toolkit;
    protected $caldav_client;
    protected $email_attribute;

    public function __construct(
        XMLToolkit $xmlToolkitService,
        CaldavClient $caldavClientService,
        ParameterBagInterface $parameterBag,
    )
    {
        $this->xml_toolkit = $xmlToolkitService->get();
        $this->caldav_client = $caldavClientService->get();
        $this->email_attribute = $parameterBag->get('principal.email.attribute');
    }

    public function get(string $url): Principal
    {
        $body = $this->xml_toolkit->generateRequestBody(
            'PROPFIND',
            [ '{DAV:}displayname' ]
        );

        $properties = $this->caldav_client->propfind($url, 0, $body);

        $result = new Principal($url);

        if (isset($properties[Principal::DISPLAYNAME])) {
            $result->setDisplayName($properties[Principal::DISPLAYNAME]);
        }

        if (isset($properties[$this->email_attribute])) {
            $result->setEmail($properties[$this->email_attribute]);
        }

        return $result;
    }

    public function search(string $filter): array
    {
        $result = [];

        $principal_property_search_filter = new PrincipalPropertySearch($filter);

        $body = $this->xml_toolkit->generateRequestBody(
            'REPORT-PRINCIPAL-SEARCH',
            $principal_property_search_filter
        );

        $response = $this->caldav_client->report('', $body, 0);

        foreach ($response as $url => $properties) {
            $principal = new Principal($url);
            if (isset($properties[Principal::DISPLAYNAME])) {
                $principal->setDisplayName($properties[Principal::DISPLAYNAME]);
            }

            if (isset($properties[$this->email_attribute])) {
                $principal->setEmail($properties[$this->email_attribute]);
            }

            $result[$url] = $principal;
        }

        return $result;
    }
}
