<?php

namespace App\Entity;

use App\Repository\ShareRepository;
use App\CalDAV\Resource\Calendar;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ShareRepository::class)]
class Share
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $sid;

    #[ORM\Column(length: 255)]
    private string $owner;

    #[ORM\Column(length: 255)]
    private string $calendar;

    #[ORM\Column(length: 255)]
    private string $share_with;

    #[ORM\Column(type: Types::JSON)]
    private array $options;

    #[ORM\Column]
    private bool $rw;

    private $with_principal;


    // returns the sid
    public function getSid(): int
    { return $this->sid; }


    // Returns the owner principal URL
    public function getOwner(): string
    { return $this->owner; }

    // Setter for owner
    public function setOwner(string $owner)
    { $this->owner = $owner; }


    // Returns the calendar URL
    public function getCalendar(): string
    { return $this->calendar; }

    // Setter for calendar
    public function setCalendar(string $calendar): Share
    {
        $this->calendar = $calendar; 
        return $this;
    }

    // Returns the grantee principal URL
    // function name changed to conform to Agendav (Silex) standard
    public function getWith(): string
    { return $this->share_with; }

    // Sets the principal URL this is calendar is shared with
    public function setWith(string $share_with)
    {
        $this->share_with = $share_with;
        return $this;
    }


    // Returns Share associated principal, if set
    public function getPrincipal(): Principal
    {
        return $this->with_principal;
    }

    // Sets this share associated Principal
    public function setPrincipal(Principal $principal)
    {
        $this->with_principal = $principal;
        return $this;
    }

    // Returns true if a share allows modifications
    public function isWritable(): bool
    {
        return $this->rw === true;
    }

    // Sets whether this share allows modifications or not
    public function setWritePermission(bool $rw)
    {
        $this->rw = $rw;
    }


    // Returns all properties/options set on the shared resource
    public function getProperties(): array
    {
        if ($this->options === null) {
            return [];
        }

        return $this->options;
    }

    // Returns a property/option set on this resource, or null if it
    public function getProperty($name): string|null
    {
        if ($this->options === null) {
            return null;
        }

        return array_key_exists($name, $this->options) ?  $this->options[$name] : null;
    }

    // Sets a property/option on this resource
    public function setProperty(string $name, string $value)
    {
        if ($this->options === null) {
            $this->options = [];
        }

        $this->options[$name] = $value;
    }

    // Applies custom properties to passed calendar object
    public function applyCustomPropertiesTo(Calendar $calendar)
    {
        foreach ($this->getProperties() as $property => $value) {
            $calendar->setProperty($property, $value);
        }
    }
}
