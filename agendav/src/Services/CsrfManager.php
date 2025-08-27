<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\RequestStack;

// CSRF manager that stores tokens inside sessions
class CsrfManager
{
    private $manager;

    public function __construct(RequestStack $requestStack)
    {
        $storage = new \Symfony\Component\Security\Csrf\TokenStorage\SessionTokenStorage($requestStack);
        $this->manager = new \Symfony\Component\Security\Csrf\CsrfTokenManager(null, $storage);
    }

    public function get(): \Symfony\Component\Security\Csrf\CsrfTokenManager
    {
        return $this->manager;
    }
}