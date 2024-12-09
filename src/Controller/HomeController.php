<?php

namespace App\Controller;

use App\Repository\NoteRepository;
use App\Repository\PlaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(PlaceRepository $placeRepository, NoteRepository $noteRepository, EntityManagerInterface $entityManager): Response
    {
        // Comme il s'agit que de notre sélection, les lieux choisis ne sont pas importants, donc j'ai pris les 3 premiers.
        $selectionPlaces = $placeRepository->findBy(['id' => [1, 2, 3]]);
        // Ce tableau contiendra le nombre de notes pour chaque lieu.
        $ratesCounts = [];

        foreach ($selectionPlaces as $place) {
            // Gestion de la note moyenne du lieu : calcul, sauvegarde et enregistrement dans la bd (moyenne de 0 s'il n'a aucune note)
            $averageRate = $noteRepository->getPlaceAverageRating($place->getId()) ? round($noteRepository->getPlaceAverageRating($place->getId()), 1) : 0;

            $place->setNote($averageRate);

            $entityManager->persist($place);
            $entityManager->flush();

            // On récupère le nombre de notes pour chaque lieu (ou 0 s'il n'a aucune note)
            $ratesCount = $noteRepository->getPlaceRateCount($place->getId()) ? $noteRepository->getPlaceRateCount($place->getId()) : 0;
            $ratesCounts[$place->getId()] = $ratesCount;
        }

        return $this->render('home/index.html.twig', [
            'selection_places' => $selectionPlaces,
            'rates_counts' => $ratesCounts,
        ]);
    }

    #[Route('/', name: 'app_redirect_home')]
    public function redirectToHome(): RedirectResponse
    {
        return $this->redirectToRoute('app_home');
    }
}
