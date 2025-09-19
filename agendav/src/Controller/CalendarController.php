<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

use App\Controller\BaseController;
use App\CalDAV\Resource\Calendar;
use App\Data\Transformer\CalendarTransformer;
use App\Repository\ShareRepository;
use App\Services\Uuid;
use App\Services\CaldavClient;
use App\Services\CalendarFinder;
use App\Services\Fractal;
use App\Services\Acl;

use League\Fractal\Resource\Collection;

#[Route('/calendars')]
class CalendarController extends BaseController
{
    // protected by AuthMiddleware
    #[Route('', methods: ['GET'], name: 'calendars.get')]
    public function getCalendar(Request $request, CalendarFinder $calendarFinderService, Fractal $fractal): Response
    {
        $calendars = $calendarFinderService->get()->getCalendars();
        $current_user_principal = $request->getSession()->get('principal_url');

        $collection = new Collection($calendars, new CalendarTransformer($current_user_principal), 'calendars');

        return new JsonResponse( $fractal->get()->createData($collection)->toArray() );
    }

    // protected by AuthMiddleware
    #[Route('', methods: ['POST'], name: 'calendars.create')]
    public function postCalendar(Request $request, Uuid $uuid_service, CaldavClient $caldavClient): Response
    {
        if ( !$this->validateInput($request, ['displayname', 'calendar_color'])) {
            return $this->generateError('messages.error_empty_fields');
        }

        $calendar_home_set = $request->getSession()->get('calendar_home_set');
        $url = $calendar_home_set . $uuid_service->generate();

        $calendar = new Calendar($url, [
            Calendar::DISPLAYNAME => $request->get('displayname'),
            Calendar::COLOR => $request->get('calendar_color'),
        ]);

        $caldavClient->get()->createCalendar($calendar);

        return $this->generateSuccess();
    }

    // protected by AuthMiddleware
    #[Route('/delete', methods: ['POST'], name: 'calendars.delete')]
    public function deleteCalendar(Request $request, CaldavClient $caldavClientService): Response
    {
        // validate request
        if ( !$this->validateInput($request, ['calendar'])) {
            return $this->generateError('messages.error_empty_fields');
        }

        $calendar = new Calendar($request->get('calendar'));

        // Proceed to remove calendar from CalDAV server
        $caldavClientService->get()->deleteCalendar($calendar);

        return $this->generateSuccess($calendar->getUrl());
    }

    // protected by AuthMiddleware
    #[Route('/save', methods: ['POST'], name: 'calendars.save')]
    public function saveCalendar(
        Request $request,
        CaldavClient $caldavClientService,
        ParameterBagInterface $parameterBag,
        Acl $aclService,
        ShareRepository $sharesRepository
    ): Response
    {
        if ( !$this->validateInput($request, ['calendar', 'displayname', 'calendar_color'])) {
            return $this->generateError('messages.error_empty_fields');
        }

        $client = $caldavClientService->get();

        $url = $request->get('calendar');
        $calendar = new Calendar($url, [
            Calendar::DISPLAYNAME => $request->get('displayname'),
            Calendar::COLOR => $request->get('calendar_color'),
        ]);

        if ($parameterBag->get('calendar.sharing') === false) {
            // Just send the changes to the server and return
            $client->updateCalendar($calendar);
            return $this->generateSuccess();
        }

        $user_principal_url = $request->getSession()->get('principal_url');
        $current_user_principal = new \App\Entity\Principal($user_principal_url);

        if ( $request->get('is_owned', false) ) {
            $share = $sharesRepository->getSourceShare(
                $calendar,
                $current_user_principal
            );

            $share->setProperty(Calendar::DISPLAYNAME, $request->get('displayname'));
            $share->setProperty(Calendar::COLOR, $request->get('calendar_color'));
            $sharesRepository->save($share);

            return $this->generateSuccess();
        }

        // Update shares for calendar owned by current user
        $post_shares = [ 'with' => [], 'rw' => [] ];
        if ($request->get('shares', false)) {
            $shares = $request->get('shares');
            $post_shares['with'] = $shares['with'];
            $post_shares['rw'] = $shares['rw'];
        }
        $current_shares = $sharesRepository->getSharesOnCalendar($calendar);
        $new_shares = \App\Repository\ShareRepository::buildFromInput(
            $post_shares['with'],
            $post_shares['rw'],
            $user_principal_url,
            $url
        );

        $shares_diff = new \App\Data\Helper\SharesDiff($current_shares);
        $shares_diff->decide($new_shares);
        $acl = $aclService->get();

        foreach($shares_diff->getKeptShares() as $kept_share) {
            $sharesRepository->save($kept_share);
            $acl->addGrant(
                $kept_share->getWith(),
                $kept_share->isWritable() ? 'read-write' : 'read-only'
            );
        }

        foreach($shares_diff->getMarkedForRemoval() as $removed_share) {
            $sharesRepository->remove($removed_share);
        }

        $client->applyACL($calendar, $acl);
        $client->updateCalendar($calendar);

        return $this->generateSuccess();
    }
}