<?php

namespace App\Entity;

use App\Repository\RealisateurRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RealisateurRepository::class)]
class Realisateur extends Personne
{
    #[ORM\Column(nullable: true)]
    private ?int $nbRealisation = null;

    public function getNbRealisation(): ?int
    {
        return $this->nbRealisation;
    }

    public function setNbRealisation(?int $nbRealisation): static
    {
        $this->nbRealisation = $nbRealisation;

        return $this;
    }
}
