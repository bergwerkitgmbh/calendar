<?php

namespace App\Services;

use App\Services\CaldavClient;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

// Calendar finder
class CalendarFinder
{
    private $finder;

    public function __construct(CaldavClient $caldav_client, ParameterBagInterface $paramBag)
    {
        $this->finder = new \App\CalendarFinder(
            $app['session'],
            $caldav_client->get(),
        );

        // Add the shares repository to the calendar finder service
        if ($paramBag->get('calendar.sharing') === true) {
            $this->finder->setSharesRepository($app['shares.repository']);
        }
    }

    public function get(): \App\CalendarFinder
    {
        return $this->finder;
    }
}