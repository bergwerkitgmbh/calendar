<?php

namespace App\Services;

// XML parser
class XMLParser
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