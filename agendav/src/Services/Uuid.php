<?php

namespace App\Services;


// Service used to generate UUIDs
class Uuid
{
    public static function generate()
    {
        return \Ramsey\Uuid\Uuid::uuid4()->toString();
    }
}
