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
        // Because it is only our selection, I decided to choose the first 3 places, but the choice isn't important
        $selectionPlaces = $placeRepository->findBy(['id' => [1, 2, 3]]);
        // This array will contain the number of ratings for each place
        $ratesCounts = [];

        foreach ($selectionPlaces as $place) {
            // Average note management: querying, saving and updating (0 if query returns null)
            $averageRate = $noteRepository->getPlaceAverageRating($place->getId()) ? round($noteRepository->getPlaceAverageRating($place->getId()), 1) : 0;

            $place->setNote($averageRate);

            $entityManager->persist($place);
            $entityManager->flush();

            // Get number of ratings for this place and saving it in the array (0 if query returns null)
            $ratesCount = $noteRepository->getPlaceRateCount($place->getId()) ? $noteRepository->getPlaceRateCount($place->getId()) : 0;
            $ratesCounts[$place->getId()] = $ratesCount;
        }

        // TODO:  Places "Autour de vous"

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
