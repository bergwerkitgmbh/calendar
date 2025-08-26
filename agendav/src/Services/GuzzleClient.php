<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

// Guzzle HTTP client
class GuzzleClient
{

    private \GuzzleHttp\Client $client;

    public function __construct(ParameterBag $paramBag)
    {
        // get Settings from services.yaml
        $caldav_base_url = $paramBag->get('caldav.baseurl');
        $caldav_connect_timeout = $paramBag->get('caldav.connect.timeout');
        $caldav_response_timeout = $paramBag->get('caldav.response.timeout');
        $caldav_certificate_verify = $paramBag->get('caldav.certificate.verify');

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

        $baseurl = $caldav_base_url;
        // Pass username of logged-in user to baseurl to select calendar dynamically
        $baseurl = str_replace('%u', $app['session']->get('username'), $baseurl);

        $client = new \GuzzleHttp\Client([
            'base_uri' => $baseurl,
            'handler' => $stack,
            'connect_timeout' => $caldav_connect_timeout,
            'timeout' => $caldav_response_timeout,
            'verify' => $caldav_certificate_verify,
        ]);

        $this->client = $client;
    }

    public function get()
    {
        return $this->client;
    }
}