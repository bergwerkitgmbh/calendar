<?php
namespace App\Sharing;

/*
 * Copyright (C) Jorge López Pérez <jorge@adobo.org>
 *
 *  This file is part of AgenDAV.
 *
 *  AgenDAV is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  any later version.
 *
 *  AgenDAV is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with AgenDAV.  If not, see <http://www.gnu.org/licenses/>.
 */

use App\Repository\ShareRepository;
use App\Repository\PrincipalRepository;
use App\Entity\Principal;
use App\Entity\Share;
use App\CalDAV\Resource\Calendar;

/**
 * This is a service to retrieve shares and related principals. Also proxies a SharesRepository 
 */
class SharingResolver #implements ShareRepository
{
    /** @var App\Repositories\ShareRepository */
    protected $shares_repository;

    /** @var App\Repositories\PrincipalRepository */
    protected $principals_repository;

    /**
     * @param App\Repository\SharesRepository $shares_repository
     * @param App\Repository\PrincipalsRepository $principals_repository
     */
    public function __construct(
        ShareRepository $shares_repository,
        PrincipalRepository $principals_repository
    )
    {
        $this->shares_repository = $shares_repository;
        $this->principals_repository = $principals_repository;
    }

    /**
     * Resolves principals for a list of shares
     *
     * @param App\Data\Share[] $shares
     * @return void
     */
    public function resolveShares(array $shares)
    {
        foreach ($shares as $share) {
            $share_with = $share->getWith();
            $principal = $this->principals_repository->get($share_with);
            $share->setPrincipal($principal);
        }
    }

    /**
     * Returns all calendars shared with a user
     *
     * @param App\Entity\Principal $principal  User principal
     * @return App\Entity\Share[]
     */
    public function getSharesFor(Principal $principal)
    {
        $shares = $this->shares_repository->getSharesFor($principal);
        $this->resolveShares($shares);

        return $shares;
    }

    /**
     * Returns all grants that have been given to a calendar
     *
     * @param App\CalDAV\Resource\Calendar $calendar
     * @return App\Entity\Share[]
     */
    public function getSharesOnCalendar(Calendar $calendar)
    {
        $shares = $this->shares_repository->getSharesOnCalendar($calendar);
        $this->resolveShares($shares);

        return $shares;
    }

    /**
     * Stores a grant on the database
     *
     * @param App\Entity\Share $share  Share object
     */
    public function save(Share $share)
    {
        $this->shares_repository->save($share);
    }

    /**
     * Removes a grant for a calendar
     *
     * @param App\Entity\Share $share  Share object
     */
    public function remove(Share $share)
    {
        $this->shares_repository->remove($share);
    }

    /**
     * Saves all calendar shares. Any other existing shares will get removed
     *
     * @param App\CalDAV\Resource\Calendar $calendar
     */
    public function saveFromCalendar(Calendar $calendar)
    {
        $this->shares_repository->saveFromCalendar($calendar);
    }

    /**
     * Retrieves the Share object for a calendar which is shared with
     * a given principal
     *
     * @param App\CalDAV\Resource\Calendar $calendar
     * @param App\Entity\Principal $principal  User principal
     */
    public function getSourceShare(Calendar $calendar, Principal $principal)
    {
        $share = $this->shares_repository->getSourceShare($calendar, $principal);
        $this->resolveShares([ $share ]);

        return $share;
    }
}
