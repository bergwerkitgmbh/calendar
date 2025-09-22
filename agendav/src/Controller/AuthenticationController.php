<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Translation\LocaleSwitcher;

use Psr\Log\LoggerInterface;

use App\Services\HttpClient;
use App\Services\CaldavClient;
use App\Controller\BaseController;
use App\Repository\PreferenceRepository;
use App\Repository\CalDAVPrincipalRepository;
use App\Services\Uuid;


class AuthenticationController extends BaseController
{
    // protected by AuthMiddleware 
    #[Route('/', methods: ['GET'], name: 'calendar')]
    public function displayCalendar(
        Request $request,
        ParameterBagInterface $parameterBag,
        PreferenceRepository $prefernceRepository,
        LocaleSwitcher $localeSwitcher
    ): Response
    {
        $site_config = [
            'base_url' => $request->getBasePath(),
            'base_app_url' => $request->getBaseUrl() . '/',
            'agendav_version' => \App\Version::V,
            'enable_calendar_sharing' => $parameterBag->get('calendar.sharing'),
            'calendar_colors' => $parameterBag->get('calendar.colors'),
            'default_calendar_color' => '#' . $parameterBag->get('calendar.colors')[0],
            'show_public_caldav_url' => $parameterBag->get('caldav.publicurls'),
        ];

        if ( $parameterBag->get('caldav.publicurls') ) {
            $site_config['caldav_public_base_url'] = $parameterBag->get('caldav.baseurl.public');
        }

        $preferences = $prefernceRepository->getPreference()->getAllOptions();

        // set localization to user preference
        $localeSwitcher->setLocale($preferences['language']);

        return $this->render('calendar.html.twig', [
            'site_config' => $site_config,
            'preferences' => $preferences,
        ]);
    }

    #[Route('/login', methods: ['GET'], name: 'login')]
    public function getLogin( Request $request, Uuid $uid ): Response
    {
        $username = $request->getSession()->get('username'); # init session

        if ( isset($username) ) {
            return new RedirectResponse( $this->generateUrl('calendar', []) );
        }

        // set a uuid as csrf token
        $request->getSession()->set('csrf_token', $uid->generate());

        return $this->render('login.html.twig', []);
    }

    #[Route('/login', methods: ['POST'], name: 'login.post')]
    public function postLogin(
        Request $request,
        ParameterBagInterface $parameterBag,
        LoggerInterface $logger,
        HttpClient $httpClientService,
        CaldavClient $caldavClientService,
        CalDAVPrincipalRepository $caldavPrincipalRepository,
    ): Response
    {
        $success = false;
        $template_vars = [];

        // check CSRF Token
        if ( $request->request->get('_token') !== $request->getSession()->get('csrf_token') )
        {
            $template_vars['error'] = 'messages.error_denied';
            return $this->render('login.html.twig', $template_vars);
        }

        $user = $request->request->get('user');
        $password = $request->request->get('password');

        if ( $this->validateInput($request, ['user', 'password']) ) {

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

                return new RedirectResponse(
                    $this->generateUrl(
                        'calendar',
                        []
                    )
                );

            } else {
                $logger->info(
                    sprintf('Failed login for %s from %s', $user, $request->getClientIp())
                );
                $template_vars['error'] = 'messages.error_auth';
            }

        } else {

            $template_vars['error'] = 'messages.error_empty_fields';
        }

        return $this->render('login.html.twig', $template_vars);
    }

    // protected by AuthMiddleware
    #[Route('/logout', methods: ['GET'], name: 'logout')]
    public function getLogout(
        Request $request,
        ParameterBagInterface $parameterBag
    ): Response
    {
        $request->getSession()->clear();

        if ( !empty($parameterBag->get('logout.redirection')) ) {
            $route = $parameterBag->get('logout.redirection');
            return new RedirectResponse( $this->generateUrl($route, []) );
        }

        return new RedirectResponse( $this->generateUrl('login', []) );
    }
}