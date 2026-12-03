<?php

namespace App\Controller;

use App\Service\GroupementExerciceService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GroupementController extends AbstractController
{
        public function __construct(private readonly GroupementExerciceService $service) {

        }

    #[Route('/groupement', name: 'app_groupement')]
    public function index(): Response
    {
        $groupements = $this->service->getGroupementList();
        return $this->render('groupement/index.html.twig', [
            'groupements' => $groupements
        ]);
    }
}
