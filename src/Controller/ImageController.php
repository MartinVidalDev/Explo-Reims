<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Image;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ImageController extends AbstractController
{
    #[Route('/image')]
    public function index(): Response
    {
        return $this->render('image/index.html.twig');
    }

    #[Route('/image/{id}', name: 'app_imageById', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function imageById(Image $image): Response
    {
        return new Response(
            stream_get_contents($image->getImage(), -1, 0),
            200,
            ['Content-Type' => 'image/png', ]
        );
    }
}
