<?php

namespace App\Services;

// ACL factory
class Acl
{
    private $acl;

    public function __construct()
    {
        $this->acl = new \App\CalDAV\Share\ACL($app['permissions']);
    }

    public function get(): \App\CalDAV\Share\ACL
    {
        return $this->acl;
    }
}