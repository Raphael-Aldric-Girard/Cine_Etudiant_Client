<?php

namespace App\Entity;

use App\Repository\VoteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoteRepository::class)]
class Vote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $Date_vote = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    private ?\DateTime $Heure_vote = null;

    #[ORM\ManyToOne(inversedBy: 'votes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?movielover $id_MovieLover = null;

    #[ORM\ManyToOne(inversedBy: 'votes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ChoixFilm $id_choixfilm = null;

    

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateVote(): ?\DateTime
    {
        return $this->Date_vote;
    }

    public function setDateVote(?\DateTime $Date_vote): static
    {
        $this->Date_vote = $Date_vote;

        return $this;
    }

    public function getHeureVote(): ?\DateTime
    {
        return $this->Heure_vote;
    }

    public function setHeureVote(\DateTime $Heure_vote): static
    {
        $this->Heure_vote = $Heure_vote;

        return $this;
    }

    public function getIdMovieLover(): ?movielover
    {
        return $this->id_MovieLover;
    }

    public function setIdMovieLover(?movielover $id_MovieLover): static
    {
        $this->id_MovieLover = $id_MovieLover;

        return $this;
    }

    public function getIdChoixFilm(): ?choixfilm
    {
        return $this->id_choixfilm;
    }

    public function setIdChoixFilm(?choixfilm $id_choixfilm): static
    {
        $this->id_choixfilm = $id_choixfilm;

        return $this;
    }

}
