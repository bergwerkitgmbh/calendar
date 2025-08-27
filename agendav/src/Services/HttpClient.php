<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use App\Services\GuzzleClient;

class HttpClient
{
    private $client;

    public function __construct(ParameterBagInterface $paramBag, RequestStack $requestStack, GuzzleClient $guzzle)
    {
        $this->client = \App\Http\ClientFactory::create(
            $guzzle->get(),
            $requestStack->getSession(),
            $paramBag->get('caldav.authmethod'),
        );
    }

    public function get(): \App\Http\Client
    {
        return $this->client;
    }
}
