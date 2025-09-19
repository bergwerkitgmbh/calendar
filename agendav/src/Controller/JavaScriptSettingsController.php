<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use App\Repository\PreferenceRepository;

class JavaScriptSettingsController extends AbstractController
{
    // protected by AuthMiddleware
    #[Route('/jssettings', methods: ['GET'], name: 'settings.js')]
    public function getJssettings(
        Request $request,
        ParameterBagInterface $parameterBag,
        PreferenceRepository $prefernceRepository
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

        #$preferences = $app['user.preferences']->getAll();
        $preferences = $prefernceRepository->getPreference();

        $response = new Response(
            $this->render('jsconfig.html.twig', [
                'site_config' => $site_config,
                'preferences' => $preferences,
            ])
        );

        $response->headers->set('Content-Type', 'text/javascript');
        $response->setPrivate();
        $response->mustRevalidate();
        $response->setExpires(new \DateTime);;
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}