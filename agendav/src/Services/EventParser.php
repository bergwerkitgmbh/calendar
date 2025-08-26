<?php

namespace App\Services;

// Event parser
class EventParser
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
