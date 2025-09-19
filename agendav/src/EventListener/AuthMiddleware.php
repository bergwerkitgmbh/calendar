<?php

namespace App\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AuthMiddleware
{
    private array $protectedRoutes;

    public function __construct()
    {
        // Array of Routes that should be only accessable after Login
        $this->protectedRoutes = [
            '/',
            '/logout',
            '/preferences',
            '/calendars',
            '/calendars/delete',
            '/calendars/save',
            '/events',
            '/eventbase',
            '/events/drop',
            '/events/resize',
            '/events/delete',
            '/events/save',
            '/principals',
            '/jssettings',
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        // Check if the current request aims at a protected route
        if ( in_array($request->getPathInfo(), $this->protectedRoutes) ) {

            $session = $request->getSession();

            // if the user is not logged in redirect to login
            if (!$session->has('username')) {
                $response = new RedirectResponse('/login');
                $event->setResponse($response);
            }
        }
    }
}
