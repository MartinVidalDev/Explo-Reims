<?php

namespace App\Controller;

use App\Entity\Place;
use App\Repository\NoteRepository;
use App\Repository\PlaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

class PlaceController extends AbstractController
{
    #[Route('/place', name: 'app_place')]
    public function index(
        PlaceRepository $p,
        #[MapQueryParameter(options: ['regexp' => '[a-zA-Z]+'])] string $search = ''
    ): Response {
        $places = $p->searchWithImageAndNote($search);
        return $this->render('place/index.html.twig', [
            'places' => $places,
        ]);
    }

    #[Route('/place/{id}', name: 'app_placeById', requirements: ['id' => '\d+'])]
    public function placeById(#[MapEntity(expr: 'repository.findAllForOne(id)')] Place $place): Response
    {
        return $this->render('place/placeById.html.twig', [
            'place' => $place,
        ]);
    }
}
