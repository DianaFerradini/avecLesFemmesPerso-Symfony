<?php 

namespace App\Service;

use App\Dto\ExerciceEncoursDto;
use App\Dto\GroupementListExerciceDto;
use App\Entity\Groupement;
use App\Entity\Exercice;
use App\Repository\GroupementRepository;

class GroupementExerciceService {
    public function __construct(private readonly GroupementRepository $repo) {

    }

    /** @return GroupementListExerciceDto[] */
    public function getGroupementList(): array {
        $groupementsFromRepo = $this->repo->findAllGroupementsWithExerciceEncoursAndNbrExercices();
        return array_map(function ($ligne) {
        $groupement = $ligne[0];
        $nbrExercices = $ligne['nbrExercices'];
        $exerciceEncours = $groupement->getExercices()->first();
        $exerciceDto = $exerciceEncours instanceof Exercice ? ExerciceEncoursDto::fromEntity($exerciceEncours) : null;
        return GroupementListExerciceDto::fromEntity($groupement, $exerciceDto, $nbrExercices);
        }, $groupementsFromRepo);
    }
}