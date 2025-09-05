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
    private EntityManagerInterface $entityManager;
    private Preference|null $userPreference = null;

    public function __construct(
        ManagerRegistry $registry,
        RequestStack $requestStack,
        ParameterBagInterface $parameterBag,
        EntityManagerInterface $entityManagerInterface
    )
    {
        parent::__construct($registry, Preference::class);
        $this->paramBag = $parameterBag;
        $this->entityManager = $entityManagerInterface;
        $this->fetchPreferences( $requestStack->getSession()->get('username') );
    }

    // retrieves the prefereces as a Prefernce Object of given username
    public function fetchPreferences(string $username)
    {
        $this->userPreference = $this->createQueryBuilder('p')
            ->andWhere('p.username = :name')
            ->setParameter('name', $username)
            ->getQuery()
            ->getOneOrNullResult()
        ;

        // if user is not found in DB, go with the default values
        if (is_null( $this->userPreference )) {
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

            $this->userPreference = new Preference ($username, $prefs);            
        }


        $this->persistPreferences();
    }

    public function persistPreferences()
    {
        $this->entityManager->persist( $this->userPreference );
        $this->entityManager->flush();
    }

    public function setOption(string $option, string $value)
    {
        $this->userPreference->setOption($option, $value);
        $this->persistPreferences();
    }

    public function getOption(string $option): string
    {
        return $this->userPreference->getOption($option);
    }

    public function getPreference()
    {
        return $this->userPreference;
    }
}
