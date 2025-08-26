<?php

namespace App\Services;

use App\Services\XMLToolkit;
use App\Services\HttpClient;
use App\Services\EventParser;


// CalDAV client
class CaldavClient
{
    private $client;

    public function __construct(HttpClient $http_client, XMLToolkit $xml_toolkit, EventParser $event_parser)
    {
        $this->client = new \App\CalDAV\Client(
            $http_client->get(),
            $xml_toolkit->get(),
            $event_parser->get(),
        );
    }

    public function get(): \App\CalDAV\Client
    {
        return $this->client;
    }
}