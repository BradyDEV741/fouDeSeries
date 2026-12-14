<?php

namespace App\Entity;
use App\Entity\Personne;
use App\Repository\SerieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SerieRepository::class)]
#[ORM\Table(name: 'serie')]
class Serie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $resume = null;

    #[ORM\Column(name : 'premiereDiffusion', type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $premiereDiffusion = null;

    #[ORM\Column(name : 'nbEpisodes', nullable: true)]
    private ?int $nbEpisodes = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;


    #[ORM\ManyToOne(inversedBy : 'lesSeries')]
    #[ORM\JoinColumn(name: "idPays", referencedColumnName :"id")]
    private ?Pays $lePays = null;

    /**
     * @var Collection<int, Genre>
     */
    #[ORM\ManyToMany(targetEntity: Genre::class, inversedBy : 'lesSeries')]
    #[ORM\JoinColumn(name: "idSerie", referencedColumnName :"id")]
    #[ORM\InverseJoinColumn(name: 'idGenre', referencedColumnName: 'id')]
    private Collection $lesGenres;

    /**
     * @var Collection<int, Personne>
     */
    #[ORM\ManyToMany(targetEntity: Acteur::class)]
    #[ORM\JoinColumn(name: "idSerie", referencedColumnName :"id")]
    #[ORM\InverseJoinColumn(name: 'idActeur', referencedColumnName: 'id')]
    private Collection $lesActeurs;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: "idRealisateur", referencedColumnName :"id")]
    private ?Personne $unRealisateur = null;

    public function __construct()
    {
        $this->lesGenres = new ArrayCollection();
        $this->lesActeurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getResume(): ?string
    {
        return $this->resume;
    }

    public function setResume(?string $resume): static
    {
        $this->resume = $resume;

        return $this;
    }

    public function getPremiereDiffusion(): ?\DateTime
    {
        return $this->premiereDiffusion;
    }

    public function setPremiereDiffusion(?\DateTime $premiereDiffusion): static
    {
        $this->premiereDiffusion = $premiereDiffusion;

        return $this;
    }

    public function getNbEpisodes(): ?int
    {
        return $this->nbEpisodes;
    }

    public function setNbEpisodes(?int $nbEpisodes): static
    {
        $this->nbEpisodes = $nbEpisodes;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getLePays(): ?Pays
    {
        return $this->lePays;
    }

    public function setLePays(?Pays $lePays): static
    {
        $this->lePays = $lePays;

        return $this;
    }

    /**
     * @return Collection<int, Genre>
     */
    public function getLesGenres(): Collection
    {
        return $this->lesGenres;
    }

    public function addLesGenres(Genre $lesGenre): static
    {
        if (!$this->lesGenres->contains($lesGenre)) {
            $this->lesGenres->add($lesGenre);
        }
        return $this;
    }

    public function removeLesGenres(Genre $lesGenre): static
    {
        $this->lesGenres->removeElement($lesGenre);

        return $this;
    }

    /**
     * @return Collection<int, Personne>
     */
    public function getLesActeurs(): Collection
    {
        return $this->lesActeurs;
    }

    public function addLesActeur(Personne $lesActeur): static
    {
        if (!$this->lesActeurs->contains($lesActeur)) {
            $this->lesActeurs->add($lesActeur);
        }

        return $this;
    }

    public function removeLesActeur(Personne $lesActeur): static
    {
        $this->lesActeurs->removeElement($lesActeur);

        return $this;
    }

    public function getUnRealisateur(): ?Personne
    {
        return $this->unRealisateur;
    }

    public function setUnRealisateur(?Personne $unRealisateur): static
    {
        $this->unRealisateur = $unRealisateur;

        return $this;
    }
}
