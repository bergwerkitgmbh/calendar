<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

// Configured permissions
class Permission
{
    private $perms;

    public function __construct(ParameterBagInterface $parameterBag)
    {
        $this->perms = new \App\CalDAV\Share\Permissions( $parameterBag->get('calendar.sharing.permissions') );
    }

    public function get(): \App\CalDAV\Share\Permissions
    {
        return $this->perms;
    }
}