<?php

namespace App\Controller;

use App\Entity\Image;
use App\Repository\CategoryRepository;
use App\Repository\ImageRepository;
use App\Repository\NoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CategoryController extends AbstractController
{
    #[Route('/category', name: 'app_category')]
    public function index(CategoryRepository $categoryRepository,
        ImageRepository $imageRepository,
        NoteRepository $noteRepository,
        EntityManagerInterface $entityManager): Response
    {
        $categories = $categoryRepository->findAll();
        $images = [];
        $ratesCounts = [];

        foreach ($categories as $category) {
            $places = $category->getPlaces();
            foreach ($places as $place) {
                $averageRate = $noteRepository->getPlaceAverageRating($place->getId()) ? round($noteRepository->getPlaceAverageRating($place->getId()), 1) : 0;

                $place->setNote($averageRate);

                $entityManager->persist($place);
                $entityManager->flush();

                // Get number of ratings for this place and saving it in the array (0 if query returns null)
                $ratesCount = $noteRepository->getPlaceRateCount($place->getId()) ? $noteRepository->getPlaceRateCount($place->getId()) : 0;
                $ratesCounts[$place->getId()] = $ratesCount;

                $image = $imageRepository->getOneImageByPlaceId($place->getId());
                if ($image) {
                    // Get the BLOB field of the image
                    $imageData = $image->getImage();

                    // If this is a stream, we have to read the content
                    if (is_resource($imageData)) {
                        $imageData = stream_get_contents($imageData);
                    }

                    // Then we convert the string in base64 and save the source in the array that will be sent to the view
                    $images[$place->getId()] = 'data:image/jpeg;base64,'.base64_encode($imageData);
                } else {
                    // If the place has no image, we will use the default image
                    $images[$place->getId()] = '/images/default.jpg';
                }
            }
        }

        dump($ratesCounts);
        return $this->render('category/index.html.twig', [
            'categories' => $categories,
            'images' => $images,
            'rates_counts' => $ratesCounts
        ]);
    }
}
