<?php

namespace App\Dto;

use App\Entity\Exercice;
use App\Entity\Groupement;

final readonly class GroupementListExerciceDto {
    public int $id;
    public string $nom;
    public string $tel;
    public string $adresse;
    public ExerciceEncoursDto $exerciceEncours;
    public int $nbrExercices;

    private function __construct(int $id, string $nom, string $tel, string $adresse, ExerciceEncoursDto $exerciceEncours, int $nbrExercices = 0) {
        $this->id - $id;
        $this->nom = $nom;
        $this->tel = $tel;
        $this->adresse = $adresse;
        $this->exerciceEncours = $exerciceEncours;
        $this->nbrExercices = $nbrExercices;
    }

    public static function fromtEntity(Groupement $groupement, ExerciceEncoursDto $exerciceEncours):self {
        return new self(
                        $groupement->getId(),
                        $groupement->getNom(),
                        $groupement->getTel(),
                        $groupement->getAdresse(),
                        $exerciceEncours,
                        $groupement->getExercices()->count()
                    );
    }
}