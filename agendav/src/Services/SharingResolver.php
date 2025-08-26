<?php

namespace App\Services;

// Sharing resolver
class SharingResolver
{
    private $resolver;

    public function __construct()
    {
        $shares_repository = $app['shares.repository'];
        $principals_repository = $app['principals.repository'];

        $this->resolver = new \App\Sharing\SharingResolver(
        $shares_repository,
        $principals_repository
    );
    }

    public function get(): \App\Sharing\SharingResolver
    {
        return $this->resolver;
    }
}