<?php

namespace App\Controller\Admin;

use App\Repository\PlaceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig', [
            'controller_name' => 'AdminController',
        ]);
    }

    #[Route('/admin/places', name: 'app_admin_places')]
    public function showPlaces(PlaceRepository $placeRepository): Response
    {
        $places = $placeRepository->findAll();
        return $this->render('admin/places.html.twig', [
            'places' => $places,
        ]);
    }
}
