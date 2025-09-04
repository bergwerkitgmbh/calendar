<?php

namespace App\Repository;

use App\Entity\Principal;
use App\Services\CaldavClient;
use App\Services\XMLToolkit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Principal>
 */
class PrincipalRepository extends ServiceEntityRepository
{
    private $caldavClient;
    private $xmlToolkit;

    public function __construct(
        ManagerRegistry $registry,
        CaldavClient $caldavClientService,
        XMLToolkit $xmlToolkitService,
    )
    {
        parent::__construct($registry, Principal::class);
        $this->xmlToolkit = $xmlToolkitService->get();
        $this->caldavClient = $caldavClientService->get();
    }

    public function get($url)
    {
        $body = $this->xmlToolkit->generateRequestBody(
            'PROPFIND',
            [ '{DAV:}displayname' ]
        );

        $properties = $this->caldavClient->propfind($url, 0, $body);

        $result = new Principal($url);

        if (isset($properties[Principal::DISPLAYNAME])) {
            $result->setDisplayName($properties[Principal::DISPLAYNAME]);
        }

        if (isset($properties[$this->email_attribute])) {
            $result->setEmail($properties[$this->email_attribute]);
        }

        return $result;
    }

    public function search($filter)
    {
        $result = [];

        $principal_property_search_filter = new \App\CalDAV\Filter\PrincipalPropertySearch($filter);

        $body = $this->xmlToolkit->generateRequestBody(
            'REPORT-PRINCIPAL-SEARCH',
            $principal_property_search_filter
        );

        $response = $this->caldavClient->report('', $body, 0);

        foreach ($response as $url => $properties) {
            $principal = new Principal($url);
            if (isset($properties[Principal::DISPLAYNAME])) {
                $principal->setDisplayName($properties[Principal::DISPLAYNAME]);
            }

            if (isset($properties[$this->email_attribute])) {
                $principal->setEmail($properties[$this->email_attribute]);
            }

            $result[$url] = $principal;
        }

        return $result;
    }
}
