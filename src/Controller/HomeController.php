<?php

namespace App\Controller;

use App\Repository\ImageRepository;
use App\Repository\NoteRepository;
use App\Repository\PlaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home', methods: ['GET', 'POST'])]
    public function index(PlaceRepository $placeRepository,
        NoteRepository $noteRepository,
        ImageRepository $imageRepository,
        EntityManagerInterface $entityManager,
        SessionInterface $session,
        Request $request): Response
    {
        // Because it is only our selection, I decided to choose the first 3 places, but the choice isn't important
        $selectionPlaces = $placeRepository->findBy(['id' => [1, 2, 3]]);
        // This array will contain the number of ratings for each place
        $ratesCounts = [];
        // This array will contain the image url for each place
        $images = [];

        foreach ($selectionPlaces as $place) {
            // Average note management: querying, saving and updating (0 if query returns null)
            $averageRate = $noteRepository->getPlaceAverageRating($place->getId()) ? round($noteRepository->getPlaceAverageRating($place->getId()), 1) : 0;

            $place->setNote($averageRate);

            $entityManager->persist($place);
            $entityManager->flush();

            // Get number of ratings for this place and saving it in the array (0 if query returns null)
            $ratesCount = $noteRepository->getPlaceRateCount($place->getId()) ? $noteRepository->getPlaceRateCount($place->getId()) : 0;
            $ratesCounts[$place->getId()] = $ratesCount;

            // For the Images, we will either query for the Image with the place_id or use a default image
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

        // Nearby Places
        // Coords are sent to the controller in the getLocation.js script through a JSON.
        $locationData = json_decode($request->getContent(), true);

        if (isset($locationData)) {
            $session->set('latitude', $locationData['latitude']);
            $session->set('longitude', $locationData['longitude']);
        }

        $latitude = $session->get('latitude');
        $longitude = $session->get('longitude');

        $nearbyPlaces = [];

        if ($latitude && $longitude) {
            $nearbyPlaces = $placeRepository->findNearbyPlaces($latitude, $longitude, 3.8);
            if ($nearbyPlaces) {
                foreach ($nearbyPlaces as $place) {
                    if (!isset($ratesCounts[$place->getId()])) {
                        // Average note management: querying, saving and updating (0 if query returns null)
                        $averageRate = $noteRepository->getPlaceAverageRating($place->getId()) ? round($noteRepository->getPlaceAverageRating($place->getId()), 1) : 0;

                        $place->setNote($averageRate);

                        $entityManager->persist($place);
                        $entityManager->flush();

                        // Get number of ratings for this place and saving it in the array (0 if query returns null)
                        $ratesCount = $noteRepository->getPlaceRateCount($place->getId()) ? $noteRepository->getPlaceRateCount($place->getId()) : 0;
                        $ratesCounts[$place->getId()] = $ratesCount;

                        // For the Images, we will either query for the Image with the place_id or use a default image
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
            }
        } else {
            $latitude = '';
            $longitude = '';
        }

        return $this->render('home/index.html.twig', [
            'selection_places' => $selectionPlaces,
            'nearby_places' => $nearbyPlaces,
            'rates_counts' => $ratesCounts,
            'images' => $images,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
    }

    #[Route('/', name: 'app_redirect_home')]
    public function redirectToHome(): RedirectResponse
    {
        return $this->redirectToRoute('app_home');
    }
}
