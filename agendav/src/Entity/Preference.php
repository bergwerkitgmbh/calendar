<?php

namespace App\Entity;

use App\Repository\PreferenceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PreferenceRepository::class)]
class Preference
{
    #[ORM\Id]
    #[ORM\Column(length: 255)]
    private string $username;

    #[ORM\Column(type: Types::JSON)]
    private array $options;

    public function __construct(string $username, array $options) {
        $this->username = $username;
        $this->options = $options;
    }

    public function getUsername(): string
    { return $this->username; }

    public function setUsername(string $username)
    { $this->username = $username; }


    public function getOption(string $key): string|null
    { return $this->options[$key]; }

    public function setOption(string $key, string $value)
    { $this->options[$key] = $value; }

    // possibly unused, implement in repo if needed
    public function getAllOptions(): array
    { return $this->options; }

    public function setMultipleOptions(array $options)
    {
        foreach($options as $option => $value) {
            $this->setOption($option, $value);
        }
    }
}
