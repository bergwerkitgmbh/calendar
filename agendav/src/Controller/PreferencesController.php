<?php

namespace App\Controller;

use App\Repository\PreferenceRepository;
use App\Services\CalendarFinder;
use App\CalDAV\Resource\Calendar;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Translation\LocaleSwitcher;

#[Route('/preferences')]
class PreferencesController extends BaseController
{
    // protected by AuthMiddleware
    #[Route('', methods: ['GET'], name: 'preferences.get')]
    public function getPreferences(
        PreferenceRepository $preferenceRepository,
        CalendarFinder $calendarFinderService,
        ParameterBagInterface $parameterBag,
        LocaleSwitcher $localeSwitcher
    ): Response
    {
        $preferences = $preferenceRepository->getPreference();
        $calendars = $calendarFinderService->get()->getCalendars();

        $calendars_as_options = [];
        foreach ($calendars as $calendar) {
            $key = $calendar->getUrl();
            $calendars_as_options[$key] = $calendar->getProperty(Calendar::DISPLAYNAME);
        }

        // set localization to user preference
        $localeSwitcher->setLocale($preferences->getOption('language'));

        return $this->render(
            'preferences.html.twig',
            [
                'title' => 'Agendav Preferences', # should be handled by globals later on
                'scripts' => [],
                'available_timezones' => \App\Services\DateHelper::getAllTimeZones(),
                'available_languages' => $parameterBag->get('preferences.languages'),
                'timezone' => $preferences->getOption('timezone'),
                'calendars' => $calendars_as_options,
                'default_calendar' => $preferences->getOption('default_calendar'),
                'language' => $preferences->getOption('language'),
                'time_format' => $preferences->getOption('time_format'),
                'date_format' => $preferences->getOption('date_format'),
                'weekstart' => $preferences->getOption('weekstart'),
                'show_week_nb' => $preferences->getOption('show_week_nb'),
                'show_now_indicator' => $preferences->getOption('show_now_indicator'),
                'list_days' => $preferences->getOption('list_days'),
                'default_view' => $preferences->getOption('default_view'),
            ]
        );
    }

    // protected by AuthMiddleware
    #[Route('', methods: ['POST'], name: 'preferences.post')]
    public function postPreferences(Request $request, PreferenceRepository $preferenceRepository): Response
    {
        // validate request
        if ( !$this->validateInput($request, [
                'language',
                'timezone',
                'default_calendar',
                'date_format',
                'time_format',
                'weekstart',
                'show_week_nb',
            ])
        ) { return $this->generateException('messages.error_empty_fields'); }

        if ( $request->request->get('_token') !== $request->getSession()->get('csrf_token') )
        {
            return $this->generateException('messages.error_denied');
        }

        $username = $request->getSession()->get('username');
        $preferences = $preferenceRepository->getPreference();
        $preferences->setMultipleOptions([
            'language' => $request->get('language'),
            'timezone' => $request->get('timezone'),
            'date_format' => $request->get('date_format'),
            'time_format' => $request->get('time_format'),
            'weekstart' => $request->get('weekstart'),
            'default_calendar' => $request->get('default_calendar'),
            'show_week_nb' => $request->get('show_week_nb') == 'true',
            'show_now_indicator' => $request->get('show_now_indicator') == 'true',
            'list_days' => $request->get('list_days'),
            'default_view' => $request->get('default_view'),
        ]);
        $preferences->setUsername($username);
        $preferenceRepository->persistPreferences();

        return new RedirectResponse( $this->generateUrl('calendar', []) );
    }
}