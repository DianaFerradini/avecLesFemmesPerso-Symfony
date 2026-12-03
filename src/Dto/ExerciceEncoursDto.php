<?php

namespace App\Dto;

use App\Entity\Exercice;

final readonly class ExerciceEncoursDto
{
    public int $id;
    public \DateTime $debutAt;
    public ?\DateTime $finAt;
    public string $statut;

    private function __construct(int $id, \DateTime $debutAt, string $statut, ?\DateTime $finAt = null)
    {
        $this->id = $id;
        $this->debutAt = $debutAt;
        $this->finAt = $finAt;
        $this->statut = $statut;
    }

    public static function fromEntity(Exercice $exercice): self
    {
        return new self(
                        $exercice->getId(), 
                        $exercice->getDebutAt(), 
                        $exercice->getStatut()->label(), 
                        $exercice->getFinAt()
                    );
    }
}