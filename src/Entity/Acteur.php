<?php

namespace App\Entity;

use App\Repository\ActeurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActeurRepository::class)]
class Acteur extends Personne
{

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $anneeDebutCarriere = null;
    public function getAnneeDebutCarriere(): ?\DateTime
    {
        return $this->anneeDebutCarriere;
    }

    public function setAnneeDebutCarriere(?\DateTime $anneeDebutCarriere): static
    {
        $this->anneeDebutCarriere = $anneeDebutCarriere;

        return $this;
    }

    public function getInfoComplementaire(): string
    {
        if ($this->anneeDebutCarriere === null) {
            return 'Début de carrière : Non renseigné';
        }
        return 'Début de carrière : ' . $this->anneeDebutCarriere;
    }
}
