<?php

namespace App\Services;

// Fractal manager
class Fractal
{
    private \League\Fractal\Manager $fractal;

    public function __construct()
    {
        $this->fractal = new \League\Fractal\Manager();
        $this->fractal->setSerializer( new \League\Fractal\Serializer\DataArraySerializer() );
    }

    public function getFractal()
    {
        return $this->fractal;
    }
}