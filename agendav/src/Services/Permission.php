<?php

namespace App\Services;

// Configured permissions
class Permission
{
    private $perms;

    public function __construct()
    {
        $this->perms = new \App\CalDAV\Share\Permissions($app['calendar.sharing.permissions']);
    }

    public function get(): \App\CalDAV\Share\Permissions
    {
        return $this->perms;
    }
}