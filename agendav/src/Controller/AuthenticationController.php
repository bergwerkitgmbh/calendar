<?php

namespace App\Controller;

use App\Repository\CalDAVPrincipalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

use Psr\Log\LoggerInterface;
use App\Services\HttpClient;
use App\Services\CaldavClient;


class AuthenticationController extends AbstractController
{
    #[Route('/login', methods: ['GET'], name: 'login')]
    public function getLogin(Request $request): Response
    {
        $request->getSession(); # init session
        return $this->render('login.html.twig', [
            'title' => 'AgenDAV Login',
            'stylesheets' => [
                'agendav.css',
                'colorpicker.css',
                'freeow.css',
                'fullcalendar.css',
                'fullcalendar.print.css',
                'jquery-ui.css',
                'jquery-ui.structure.css',
                'jquery-ui.theme.css',
                'jquery.qtip.css',
                'jquery.timepicker.css',
                'print.css',                
            ],
        ]);
    }

    #[Route('/login', methods: ['POST'])]
    public function postLogin(
        Request $request,
        ParameterBagInterface $parameterBag,
        HttpClient $httpClientService,
        CaldavClient $caldavClientService,
        LoggerInterface $logger,
        CalDAVPrincipalRepository $caldavPrincipalRepository,
    ): Response
    {
        $success = false;
        $template_vars = [];

        $user = $request->request->get('user');
        $password = $request->request->get('password');

        if (empty($user) || empty($password)) {
            $template_vars['error'] = 'messages.error_empty_fields';
        } else {

            $httpClientService->get()->setAuthentication($user, $password, $parameterBag->get('caldav.authmethod'));
            $caldavClient = $caldavClientService->get();

            if ($caldavClient->canAuthenticate()) {

                $principal_url = $caldavClient->getCurrentUserPrincipal();
                $principal = $caldavPrincipalRepository->get($principal_url);

                $request->getSession()->set('username', $user);
                $request->getSession()->set('password', $password);
                $request->getSession()->set('principal_url', $principal_url);
                $request->getSession()->set('calendar_home_set', $caldavClient->getCalendarHomeSet($principal));
                $request->getSession()->set('displayname', $principal->getDisplayName());

                $success = true;
            }

            if ($success === true) {
                $logger->info( sprintf('User %s logged in from %s', $user, $request->getClientIp()) );
                return new RedirectResponse( $this->generateUrl('calendars', []) );
            } else {
                $logger->info(
                    sprintf('Failed login for %s from %s', $user, $request->getClientIp())
                );
                $template_vars['error'] = 'messages.error_auth';
            }
        }

        return $this->render('login.html', $template_vars);
    }

    #[Route('/logout', methods: ['GET'], name: 'logout')]
    public function getLogout(): Response
    {
        return new Response('<h3>getLogout dummy<h3>');
    }

}