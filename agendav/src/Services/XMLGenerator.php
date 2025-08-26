<?php

namespace App\Services;

// XML generator
class XMLGenerator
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