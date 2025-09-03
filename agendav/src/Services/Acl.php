<?php

namespace App\Services;

use App\Services\Permission;

// ACL factory
class Acl
{
    private $acl;

    public function __construct(Permission $permission)
    {
        $this->acl = new \App\CalDAV\Share\ACL( $permission->get() );
    }

    public function get(): \App\CalDAV\Share\ACL
    {
        return $this->acl;
    }
}