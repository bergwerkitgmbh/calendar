<?php

namespace App\Services;

use App\Repository\ShareRepository;
use App\Services\CaldavClient;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\RequestStack;

// Calendar finder
class CalendarFinder
{
    private $finder;

    public function __construct(
        CaldavClient $caldav_client,
        ParameterBagInterface $paramBag,
        RequestStack $requestStack,
        ShareRepository $shareRepository
    )
    {
        $this->finder = new \App\CalendarFinder(
            $requestStack->getSession(),
            $caldav_client->get(),
        );

        // Add the shares repository to the calendar finder service
        if ($paramBag->get('calendar.sharing') === true) {
            $this->finder->setSharesRepository($shareRepository->get());
        }
    }

    public function get(): \App\CalendarFinder
    {
        return $this->finder;
    }
}