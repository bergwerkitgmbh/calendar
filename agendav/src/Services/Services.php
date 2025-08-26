<?php

namespace App\Service;

use League\Fractal\ParamBag;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use XMLParser;

// Monolog settings -> ??? deprecated ???

// ORM Entity Manager -> deprecated

// Fractal manager
class FractalService
{
    private \League\Fractal\Manager $fractal;

    public function __construct()
    {
        $this->fractal = new \League\Fractal\Manager();
        $this->fractal->setSerializer( new \League\Fractal\Serializer\DataArraySerializer() );
    }

    public function getFractal()
    {
        return $this->fractal;
    }
}

// Preferences repository -> ??? Preferences Entity ???

// Principals repository (queries the CalDAV server) -> must likely be done here or elsewhere

// Sessions handler -> i consider moving this to symfony sessions / the session entity, so this might be deprecated

// HTTP connection logger -> ???

// Guzzle HTTP client
class GuzzleClientService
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

// AgenDAV HTTP client, based on Guzzle
class HttpClientService
{
    private $client;

    public function __construct(ParameterBag $paramBag, GuzzleClientService $guzzle)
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

// XML generator
class XMLGeneratorService
{
    private $generator;

    public function __construct()
    {
        $this->generator = new \App\XML\Generator();
    }

    public function get(): \App\XML\Generator
    {
        return $this->generator;
    }
}

// XML parser
class XMLParserService
{
    private $parser;

    public function __construct()
    {
        $this->parser = new \App\XML\Parser();
    }

    public function get(): \App\XML\Parser
    {
        return $this->parser;
    }
}

// XML toolkit
class XMLToolkitService
{
    private $kit;

    public function __construct(XMLParserService $parser, XMLGeneratorService $generator)
    {
        $this->kit = new \App\XML\Toolkit(
            $parser->get(),
            $generator->get(),
        );
    }

    public function get(): \App\XML\Toolkit
    {
        return $this->kit;
    }
}

// Event parser
class EventParserService
{
    private $parser;

    public function __construct()
    {
        $this->parser = new \App\Event\Parser\VObjectParser;
    }

    public function get(): \App\Event\Parser\VObjectParser
    {
        return $this->parser;
    }
}

// CalDAV client
class CaldavClientService
{
    private $client;

    public function __construct(HttpClientService $http_client, XMLToolkitService $xml_toolkit, EventParserService $event_parser)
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

// Calendar finder
class CalendarFinderService
{
    private $finder;

    public function __construct(CaldavClientService $caldav_client, ParameterBag $paramBag)
    {
        $this->finder = new \App\CalendarFinder(
            $app['session'],
            $caldav_client->get(),
        );

        // Add the shares repository to the calendar finder service
        if ($paramBag->get('calendar.sharing') === true) {
            $finder->setSharesRepository($app['shares.repository']);
        }
    }

    public function get(): \App\CalendarFinder
    {
        return $this->finder;
    }
}

// Event builder
class EventBuilderService
{
    private $builder;

    public function __construct()
    {
        $timezone = new \DateTimeZone($app['user.timezone']);

        $this->builder = new \App\Event\Builder\VObjectBuilder($timezone);
    }

    public function get(): \App\Event\Builder\VObjectBuilder
    {
        return $this->builder;
    }
}

// CSRF manager that stores tokens inside sessions
class CsrfManagerService
{
    private $manager;

    public function __construct()
    {
        $storage = new \Symfony\Component\Security\Csrf\TokenStorage\SessionTokenStorage($app['session']);
        $this->manager = new \Symfony\Component\Security\Csrf\CsrfTokenManager(null, $storage);
    }

    public function get(): \Symfony\Component\Security\Csrf\CsrfTokenManager
    {
        return $this->manager;
    }
}

// Shares repository -> Entity ???

// Sharing resolver
class SharingResolverService
{
    private $resolver;

    public function __construct()
    {
        $shares_repository = $app['shares.repository'];
        $principals_repository = $app['principals.repository'];

        $this->resolver = new \App\Sharing\SharingResolver(
        $shares_repository,
        $principals_repository
    );
    }

    public function get(): \App\Sharing\SharingResolver
    {
        return $this->resolver;
    }
}

// Configured permissions
class PermissionService
{
    private $perms;

    public function __construct()
    {
        $this->perms = new \App\CalDAV\Share\Permissions($app['calendar.sharing.permissions']);
    }

    public function get(): \App\CalDAV\Share\Permissions
    {
        return $this->perms;
    }
}

// ACL factory
class AclService
{
    private $acl;

    public function __construct()
    {
        $this->acl = new \App\CalDAV\Share\ACL($app['permissions']);
    }

    public function get(): \App\CalDAV\Share\ACL
    {
        return $this->acl;
    }
}
