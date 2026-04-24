<?php

namespace App\Entity;

use App\Repository\HistoriqueRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\ChoixFilm;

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
    private ?ChoixFilm $id_ChoixFilm = null;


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

    public function getId_ChoixFilm(): ?ChoixFilm
    {
        return $this->id_ChoixFilm;
    }

    public function setId_ChoixFilm(ChoixFilm $id_ChoixFilm): static
    {
        $this->id_ChoixFilm = $id_ChoixFilm;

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
