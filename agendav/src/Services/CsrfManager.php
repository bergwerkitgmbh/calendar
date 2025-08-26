<?php

namespace App\Services;

// CSRF manager that stores tokens inside sessions
class CsrfManager
{
    private $manager;

    public function __construct()
    {
        $storage = new \Symfony\Component\Security\Csrf\TokenStorage\SessionTokenStorage($app['session']);
        $this->manager = new \Symfony\Component\Security\Csrf\CsrfTokenManager(null, $storage);
    }

    public function get(): \Symfony\Component\Security\Csrf\CsrfTokenManager
    {
        return $this->manager;
    }
}