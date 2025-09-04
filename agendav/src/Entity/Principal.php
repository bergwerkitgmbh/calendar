<?php

namespace App\Entity;

use App\Repository\PrincipalRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrincipalRepository::class)]
class Principal
{
    #[ORM\Id]
    #[ORM\Column(length: 255)]
    private string $url;

    #[ORM\Column(length: 255)]
    private string $displayname;

    #[ORM\Column(length: 255)]
    private string $email;

    const DISPLAYNAME = '{DAV:}displayname';

    public function __construct($url)
    {
        $this->url = $url;
    }

    public function getUrl(): string
    { return $this->url; }

    public function getDisplayname(): ?string
    {
        if ( is_null($this->displayname) ) {
            return $this->url;
        }

        return $this->displayname;
    }

    public function setDisplayname(string $displayname)
    { $this->displayname = $displayname; }

    public function getEmail(): string
    { return $this->email; }

    public function setEmail(string $email)
    { $this->email = $email; }
}
