<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\RequestStack;

// Guzzle HTTP client
class GuzzleClient
{
    private \GuzzleHttp\Client $client;

    public function __construct(ParameterBagInterface $paramBag, RequestStack $requestStack)
    {

        //get the current users session


        // Generate Guzzle default stack handler
        $stack = \GuzzleHttp\HandlerStack::create();

        /*
        // Add the log middleware to the stack
        if (isset($app['http.debug']) && $app['http.debug'] === true) {
            $stack->push(
                GuzzleHttp\Middleware::log(
                    $app['monolog.http'],
                    new GuzzleHttp\MessageFormatter(
                        "\n{request}\n~~~~~~~~~~~~\n\n{response}\n~~~~~~~~~~~~\nError?: {error}\n"
                    )
                )
            );
        }
        */

        $baseurl = $paramBag->get('caldav.baseurl');

        // Pass username of logged-in user to baseurl to select calendar dynamically
        $username = $requestStack->getSession()->get('username');
        $baseurl = str_replace('%u', $username, $baseurl);

        $client = new \GuzzleHttp\Client([
            'base_uri'          => $baseurl,
            'handler'           => $stack,
            'connect_timeout'   => $paramBag->get('caldav.connect.timeout'),
            'timeout'           => $paramBag->get('caldav.response.timeout'),
            'verify'            => $paramBag->get('caldav.certificate.verify'),
        ]);

        $this->client = $client;
    }

    public function get()
    {
        return $this->client;
    }
}
