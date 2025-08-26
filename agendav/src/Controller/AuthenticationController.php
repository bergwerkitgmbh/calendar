<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

class AuthenticationController extends AbstractController
{
    # ----- Routes

    #[Route('/login', methods: ['GET'], name: 'login')]
    public function getLogin(): Response
    {
        return $this->render('login.html.twig', [
            'title' => 'AgenDAV Login',
        ]);
    }

    #[Route('/login', methods: ['POST'])]
    public function postLogin(Request $request): Response
    {
        $success = false;
        $template_vars = [];

        $user = $request->request->get('user');
        $password = $request->request->get('password');

        if (empty($user) || empty($password)) {
            $template_vars['error'] = 'messages.error_empty_fields';
        } else {
            $success = $this->processLogin($user, $password);

            if ($success === true) {
                $app['monolog']->addInfo(
                    sprintf('User %s logged in from %s', $user, $request->getClientIp())
                );
                return new RedirectResponse(
                    $app['url_generator']->generate('calendar')
                );
            }

            $app['monolog']->addInfo(
                sprintf('Failed login for %s from %s', $user, $request->getClientIp())
            );
            $template_vars['error'] =  $app['translator']->trans('messages.error_auth');
        }


        return $app['twig']->render('login.html', $template_vars);
    }

    #[Route('/logout', methods: ['GET'])]
    public function getLogout(): Response
    {
        return new Response('<h3>getLogout dummy<h3>');
    }

    # ----- Functions

    public function processLogin($user, $password)
    {
        $app['http.client']->setAuthentication($user, $password, $app['caldav.authmethod']);

        $caldav_client = $app['caldav.client'];

        if (!$caldav_client->canAuthenticate()) {
            return false;
        }

        $app['session']->set('username', $user);
        $app['session']->set('password', $password);
        $principal_url = $caldav_client->getCurrentUserPrincipal();

        $principals_repository = $app['principals.repository'];
        $principal = $principals_repository->get($principal_url);

        $app['session']->set('principal_url', $principal_url);
        $app['session']->set('calendar_home_set', $caldav_client->getCalendarHomeSet($principal));
        $app['session']->set('displayname', $principal->getDisplayName());

        return true;
    }
}