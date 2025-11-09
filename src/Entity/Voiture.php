<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $serie = null;

    #[ORM\Column(length: 255)]
    private ?string $modele = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSerie(): ?\DateTime
    {
        return $this->serie;
    }

    public function setSerie(?\DateTime $serie): static
    {
        $this->serie = $serie;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }
}
