<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;
use App\Services\GuzzleClient;

class HttpClient
{
    private $client;

    public function __construct(ParameterBag $paramBag, GuzzleClient $guzzle)
    {
        $caldav_authmethod = $paramBag->get('caldav.authmethod');

        $this->client = \App\Http\ClientFactory::create(
            $guzzle->get(),
            $app['session'],
            $caldav_authmethod,
        );

    }

    public function get(): \App\Http\Client
    {
        return $this->client;
    }
}