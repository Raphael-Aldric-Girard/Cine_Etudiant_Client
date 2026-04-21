<?php

namespace App\Entity;

use App\Repository\SondageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SondageRepository::class)]
class Sondage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $date_ouverture = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $date_fermeture = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $date_projection = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateOuverture(): ?\DateTime
    {
        return $this->date_ouverture;
    }

    public function setDateOuverture(?\DateTime $date_ouverture): static
    {
        $this->date_ouverture = $date_ouverture;

        return $this;
    }

    public function getDateFermeture(): ?\DateTime
    {
        return $this->date_fermeture;
    }

    public function setDateFermeture(?\DateTime $date_fermeture): static
    {
        $this->date_fermeture = $date_fermeture;

        return $this;
    }

    public function getDateProjection(): ?\DateTime
    {
        return $this->date_projection;
    }

    public function setDateProjection(?\DateTime $date_projection): static
    {
        $this->date_projection = $date_projection;

        return $this;
    }
}
