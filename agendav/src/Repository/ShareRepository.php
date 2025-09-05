<?php

namespace App\Repository;

use App\Entity\Share;
use App\Entity\Principal;
use App\CalDAV\Resource\Calendar;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;


class ShareRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Share::class);
        $this->entityManager = $entityManager;
    }

    public function getSharesFor(Principal $principal): array
    {
        return $this->entityManager
            ->getRepository(Share::class)
            ->findBy([
                'with' => $principal->getUrl()
            ])
        ;
    }

    public function getSharesOnCalendar(Calendar $calendar): array
    {
        return $this->entityManager
            ->getRepository(Share::class)
            ->findBy([
                'calendar' => $calendar->getUrl()
            ])
        ;
    }

    public function save(Share $share)
    {
        $this->entityManager->persist($share);
        $this->entityManager->flush();
    }

    public function remove(Share $share)
    {
        $this->entityManager->remove($share);
        $this->entityManager->flush();
    }

    public function saveFromCalendar(Calendar $calendar)
    {
        $current_shares = $this->getSharesOnCalendar($calendar);
        foreach ($current_shares as $share) {
            $this->entityManager->remove($share);
        }

        $this->entityManager->flush();

        $new_shares = $calendar->getShares();
        foreach ($new_shares as $share) {
            $this->entityManager->persist($share);
        }

        $this->entityManager->flush();
    }

    public function getSourceShare(Calendar $calendar, Principal $principal)
    {
        return $this->entityManager
            ->getRepository(Share::class)
            ->findOneBy([
                'calendar' => $calendar->getUrl(),
                'with' => $principal->getUrl(),
            ])
        ;
    }

    /*
    Generates an array of Share objects using the provided input

    @param string[] $with    Array of grantees
    @param string[] $rw      Array of read/write permissions (0 or 1)
    @param string $owner      Calendar owner principal URL
    @param string $calendar      Calendar URL
    @return \AgenDAV\Data\Share[] in the same order as input
    @throws \LengthException If $with and $rw do not have the same number of elements
    */
    public static function buildFromInput(array $with, array $rw, $owner, $calendar)
    {
        $result = [];

        $entries = count($with);

        if (count($rw) != $entries) {
            throw new \LengthException('with length <> rw length');
        }

        for ($i=0;$i<$entries;$i++) {
            $writable = ($rw[$i] === '1');

            $share = new Share;
            $share->setWith($with[$i]);
            $share->setWritePermission($writable);
            $share->setOwner($owner);
            $share->setCalendar($calendar);

            $result[$i] = $share;
        }

        return $result;
    }
}
