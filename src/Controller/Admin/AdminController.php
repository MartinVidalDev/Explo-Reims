<?php

namespace App\Controller\Admin;

use App\Entity\Place;
use App\Form\PlaceType;
use App\Repository\PlaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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

    #[Route('/admin/places/create', name: 'app_admin_create_places')]
    public function createPlaces(Request $request, EntityManagerInterface $entityManager): Response
    {
        $place = new Place();

        $form = $this->createForm(PlaceType::class, $place);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($place);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_places');
        }

        return $this->render('admin/create.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/admin/places/{id}/update', name: 'app_admin_update_places', requirements: ['id' => '\d+'])]
    public function updatePlaces(Place $place, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PlaceType::class, $place);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($place);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_places');
        }

        return $this->render('admin/update.html.twig', [
            'place' => $place,
            'form' => $form->createView(),
        ]);
    }
}
