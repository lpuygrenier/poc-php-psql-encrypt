<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="poc_php")
 */
class PocPhp
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string")
     */
    private $value;

    /**
     * @ORM\Column(name="encrypted_value", type="encrypted_string")
     */
    private $encryptedValue;

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
        return $this;
    }

    public function getValue()
    {
        return $this->value;
    }

    public function setValue($value)
    {
        $this->value = $value;
        return $this;
    }

    public function getEncryptedValue()
    {
        return $this->encryptedValue;
    }

    public function setEncryptedValue($encryptedValue)
    {
        $this->encryptedValue = $encryptedValue;
        return $this;
    }
}