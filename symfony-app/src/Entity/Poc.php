<?php

namespace App\Entity;

use App\Repository\PocRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PocRepository::class)]
#[ORM\Table(name: 'poc')]
class Poc
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $value = null;

    #[ORM\Column(type: 'blob')]
    private $encryptedValue = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function getEncryptedValue()
    {
        return $this->encryptedValue;
    }

    public function setEncryptedValue($encryptedValue): static
    {
        $this->encryptedValue = $encryptedValue;

        return $this;
    }
}