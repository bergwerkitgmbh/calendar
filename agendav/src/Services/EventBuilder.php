<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use App\Repository\PreferenceRepository;

// Event builder
class EventBuilder
{
    private $builder;

    public function __construct(PreferenceRepository $userPrefs)
    {
        $timezone = new \DateTimeZone( $userPrefs->getOption('timezone') );

        $this->builder = new \App\Event\Builder\VObjectBuilder($timezone);
    }

    public function get(): \App\Event\Builder\VObjectBuilder
    {
        return $this->builder;
    }
}