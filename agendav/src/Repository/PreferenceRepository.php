<?php

namespace App\Repository;

use App\Entity\Preference;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

/**
 * @extends ServiceEntityRepository<Preference>
 */
class PreferenceRepository extends ServiceEntityRepository
{
    private $session;
    private ParameterBagInterface $paramBag;
    private array $prefs;

    public function __construct(ManagerRegistry $registry, RequestStack $requestStack, ParameterBagInterface $parameterBag)
    {
        parent::__construct($registry, Preference::class);
        $this->session = $requestStack->getSession();
        $this->paramBag = $parameterBag;
    }

    // retrieves the curret user's prefereces as a Prefernce Object
    public function getPreferences(): Preference
    {
        $this->prefs = $this->createQueryBuilder('p')
            ->andWhere('p.username = :name')
            ->setParameter('name', $this->session->get('username'))
            ->getQuery()
            ->getOneOrNullResult()
        ;

        if (is_null($this->prefs)) {
            $this->setDefaults();
        }

        return new Preference ($this->username, $this->prefs);
    }

    // 
    private function setDefaults()
    {
        $defaultPrefs = [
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
        $this->prefs = $defaultPrefs;
    }
}
