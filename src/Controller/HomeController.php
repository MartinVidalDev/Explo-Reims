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
        $place = $placeRepository->findOneBy(['id' => 2]);
        $averageRate = $noteRepository->getPlaceAverageRating(2) ? round($noteRepository->getPlaceAverageRating(2), 1) : 0;
        $countRate = $noteRepository->getPlaceRateCount(2);

        $place->setNote($averageRate);

        $entityManager->persist($place);
        $entityManager->flush();

        return $this->render('home/index.html.twig', [
            'place' => $place,
            'count_rate' => $countRate,
        ]);
    }

    #[Route('/', name: 'app_redirect_home')]
    public function redirectToHome(): RedirectResponse
    {
        return $this->redirectToRoute('app_home');
    }
}
