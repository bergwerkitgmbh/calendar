<?php

namespace App\Services;

use App\Services\XMLGenerator;
use App\Services\XMLParser;

// XML toolkit
class XMLToolkit
{
    private $kit;

    public function __construct(XMLParser $parser, XMLGenerator $generator)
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