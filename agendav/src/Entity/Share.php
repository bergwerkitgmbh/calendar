<?php

namespace App\Entity;

use App\Repository\ShareRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ShareRepository::class)]
class Share
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $sid = null;

    #[ORM\Column(length: 255)]
    private ?string $owner = null;

    #[ORM\Column(length: 255)]
    private ?string $calendar = null;

    #[ORM\Column(length: 255)]
    private ?string $share_with = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $options = null;

    #[ORM\Column]
    private ?bool $rw = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSid(): ?int
    {
        return $this->sid;
    }

    public function setSid(int $sid): static
    {
        $this->sid = $sid;

        return $this;
    }

    public function getOwner(): ?string
    {
        return $this->owner;
    }

    public function setOwner(string $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function getCalendar(): ?string
    {
        return $this->calendar;
    }

    public function setCalendar(string $calendar): static
    {
        $this->calendar = $calendar;

        return $this;
    }

    public function getShareWith(): ?string
    {
        return $this->share_with;
    }

    public function setShareWith(string $share_with): static
    {
        $this->share_with = $share_with;

        return $this;
    }

    public function getOptions(): ?string
    {
        return $this->options;
    }

    public function setOptions(string $options): static
    {
        $this->options = $options;

        return $this;
    }

    public function isRw(): ?bool
    {
        return $this->rw;
    }

    public function setRw(bool $rw): static
    {
        $this->rw = $rw;

        return $this;
    }
}
