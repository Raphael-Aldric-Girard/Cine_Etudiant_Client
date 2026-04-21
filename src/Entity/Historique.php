<?php

namespace App\Entity;

use App\Repository\HistoriqueRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HistoriqueRepository::class)]
class Historique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_histo = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])] 
    #[ORM\JoinColumn(nullable: false)] 
    private ?choixfilm $id_choixfilm = null;


    /**
     * @var Collection<int, Rating>
     */
    #[ORM\OneToMany(targetEntity: Rating::class, mappedBy: 'date_histo')]
    private Collection $ratings;

   
    public function __construct()
    {
        $this->ratings = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateHisto(): ?\DateTime
    {
        return $this->date_histo;
    }

    public function setDateHisto(\DateTime $date_histo): static
    {
        $this->date_histo = $date_histo;

        return $this;
    }

    public function getIdMovie(): ?choixfilm
    {
        return $this->id_movie;
    }

    public function setIdMovie(choixfilm $id_movie): static
    {
        $this->id_movie = $id_movie;

        return $this;
    }

    public function getIdSondage(): ?choixfilm
    {
        return $this->id_sondage;
    }

    public function setIdSondage(choixfilm $id_sondage): static
    {
        $this->id_sondage = $id_sondage;

        return $this;
    }

    /**
     * @return Collection<int, Rating>
     */
    public function getRatings(): Collection
    {
        return $this->ratings;
    }

    public function addRating(Rating $rating): static
    {
        if (!$this->ratings->contains($rating)) {
            $this->ratings->add($rating);
            $rating->setDateHisto($this);
        }

        return $this;
    }

    public function removeRating(Rating $rating): static
    {
        if ($this->ratings->removeElement($rating)) {
            // set the owning side to null (unless already changed)
            if ($rating->getDateHisto() === $this) {
                $rating->setDateHisto(null);
            }
        }

        return $this;
    }

   
}
