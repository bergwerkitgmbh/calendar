<?php

namespace App\Repository;

use App\Entity\Preference;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

/**
 * @extends ServiceEntityRepository<Preference>
 */
class PreferenceRepository extends ServiceEntityRepository
{
    private ParameterBagInterface $paramBag;
    private Preference $userPrefernce;
    private EntityManagerInterface $entityManager;

    public function __construct(
        ManagerRegistry $registry,
        RequestStack $requestStack,
        ParameterBagInterface $parameterBag,
        EntityManagerInterface $entityManagerInterface
    )
    {
        parent::__construct($registry, Preference::class);
        $this->paramBag = $parameterBag;
        $this->fetchPreferences( $requestStack->getSession()->get('username') );
        $this->entityManager = $entityManagerInterface;
    }

    // retrieves the prefereces as a Prefernce Object of given username
    public function fetchPreferences(string $username)
    {
        $prefs = $this->createQueryBuilder('p')
            ->andWhere('p.username = :name')
            ->setParameter('name', $username)
            ->getQuery()
            ->getOneOrNullResult()
        ;

        // if user is not found in DB, go with the default values
        if (is_null($prefs)) {
            $prefs = [
                'language'           => $this->paramBag->get('defaults.language'),
                'default_calendar'   => null,
                'hidden_calendars'   => [],
                'time_format'        => $this->paramBag->get('defaults.time_format'),
                'date_format'        => $this->paramBag->get('defaults.date_format'),
                'weekstart'          => $this->paramBag->get('defaults.weekstart'),
                'timezone'           => $this->paramBag->get('defaults.timezone'),
                'show_week_nb'       => $this->paramBag->get('defaults.show_week_nb'),
                'show_now_indicator' => $this->paramBag->get('defaults.show_now_indicator'),
                'list_days'          => $this->paramBag->get('defaults.list_days'),
                'default_view'       => $this->paramBag->get('defaults.default_view'),
            ];
        }

        $this->userPrefernce = new Preference ($username, $prefs);
    }

    public function presistPreferences()
    {
        $this->entityManager->persist( $this->userPrefernce );
    }

    public function setOption(string $option, string $value)
    {
        $this->userPrefernce->setOption($option, $value);
        $this->presistPreferences();
    }

    public function getOption(string $option): string
    {
        return $this->userPrefernce->getOption($option);
    }
}
