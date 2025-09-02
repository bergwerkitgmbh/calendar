<?php

namespace App\Services;

use App\Data\Serializer\PlainSerializer;
use League\Fractal\Serializer\DataArraySerializer;

// Fractal manager
class Fractal
{
    private \League\Fractal\Manager $fractal;

    public function __construct()
    {
        $this->fractal = new \League\Fractal\Manager();
    }


    public function get(string $serializer = 'DataArray')
    {
        if ($serializer === 'DataArray') {
            $this->fractal->setSerializer( new DataArraySerializer() );
        }

        if ($serializer === 'PlainSerializer') {
            $this->fractal->setSerializer( new PlainSerializer );
        }

        return $this->fractal;
    }
}