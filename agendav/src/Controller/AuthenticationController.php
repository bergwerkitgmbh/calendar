<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Psr\Log\LoggerInterface;
use App\Services\HttpClient;
use App\Services\CaldavClient;

class AuthenticationController extends AbstractController
{
    # ----- Routes ----- #

    #[Route('/login', methods: ['GET'], name: 'login')]
    public function getLogin(Request $request): Response
    {
        $request->getSession(); # init session
        return $this->render('login.html.twig', [
            'title' => 'AgenDAV Login',
        ]);
    }

    #[Route('/login', methods: ['POST'])]
    public function postLogin(
        Request $request,
        ParameterBagInterface $parameterBag,
        HttpClient $httpClient,
        CaldavClient $caldavClient,
        LoggerInterface $logger,
        ): Response
    {
        $success = false;
        $template_vars = [];

        $user = $request->request->get('user');
        $password = $request->request->get('password');

        if (empty($user) || empty($password)) {
            $template_vars['error'] = 'messages.error_empty_fields';
        } else {

            $httpClient->get()->setAuthentication($user, $password, $parameterBag->get('caldav.authmethod'));

            if ($caldavClient->get()->canAuthenticate()) {

                $request->getSession()->set('username', $user);
                $request->getSession()->set('password', $password);
                #$principal_url = $caldav_client->getCurrentUserPrincipal();
        
                #$principals_repository = $app['principals.repository'];
                #$principal = $principals_repository->get($principal_url);
                $principal = 'test/principal';
        
                #$request->getSession()->set('principal_url', $principal_url);
                #$request->getSession()->set('calendar_home_set', $caldav_client->getCalendarHomeSet($principal));
                #$request->getSession()->set('displayname', $principal->getDisplayName());

                $success = true;
            }
    


            if ($success === true) {
                $logger->info( sprintf('User %s logged in from %s', $user, $request->getClientIp()) );
                return new RedirectResponse( $this->generateUrl('calendar', []) );
            } else {
                $logger->info(
                    sprintf('Failed login for %s from %s', $user, $request->getClientIp())
                );
                $template_vars['error'] = 'messages.error_auth';
            }


        }

        return $this->render('login.html', $template_vars);
    }

    #[Route('/logout', methods: ['GET'])]
    public function getLogout(): Response
    {
        return new Response('<h3>getLogout dummy<h3>');
    }

    # ----- Functions ----- #


}