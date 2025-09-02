<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

// Event builder
class EventBuilder
{
    private $builder;

    public function __construct(ParameterBagInterface $parameterBag)
    {
        $timezone = new \DateTimeZone($parameterBag->get('user.timezone'));

        $this->builder = new \App\Event\Builder\VObjectBuilder($timezone);
    }

    public function get(): \App\Event\Builder\VObjectBuilder
    {
        return $this->builder;
    }
}