<?php

namespace App\Services;


// Event builder
class EventBuilder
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