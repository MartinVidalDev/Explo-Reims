<?php

namespace App\Controller;

use App\Entity\Itinerary;
use App\Entity\PathOrder;
use App\Entity\Place;
use App\Form\ItineraryType;
use App\Repository\PathOrderRepository;
use App\Repository\PathRepository;
use App\Repository\PlaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use App\Repository\ImageRepository;
use App\Repository\PathRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

class ItineraryController extends AbstractController
{
    #[Route('/itinerary', name: 'app_itinerary')]
    public function index(
        PathRepository $pathRepository,
        ImageRepository $imageRepository): Response
    {
        // TODO: get the user's itineraries
        $userItineraries = [];

        // A selection of itineraries we recommend

        // Get the itineraries with the ids 1, 2, 3, 4 and 5 from the database
        $getRecommendedItineraries = $pathRepository->findBy(['id' => [1, 2, 3, 4, 5]]);
        $recommendedItineraries = [];

        foreach ($getRecommendedItineraries as $itinerary) {
            // The duration of an itinerary is stored in minutes, so we will convert it to HH:MM format
            // before sending it to the view
            $itineraryTime = $itinerary->getTime();
            $time = '';

            if ($itineraryTime) {
                $roundedTime = round($itineraryTime / 15) * 15; // Rounds to the nearest 15-minute interval
                $hours = floor($roundedTime / 60);
                $minutes = $roundedTime % 60;

                // Format the time as HH:MM (str_pad is used to add a leading zero if necessary)
                $time = $hours.'h'.str_pad($minutes, 2, '0', STR_PAD_LEFT);
            }

            // Distance is stored in meters, so we will convert it to kilometers before sending it to the view
            $itineraryDistance = $itinerary->getDistance();
            $distance = '';

            if ($itineraryDistance) {
                $distance = round($itineraryDistance / 1000, 1).' km'; // Convert to kilometers and round to 1 decimal place
            }

            // We will use a default image if the itinerary has no image
            $itineraryImage = $itinerary->getImage();
            $url = '/images/default.jpg';

            if (!empty($itineraryImage)) {
                // Get the BLOB field of the image
                $imageData = $itineraryImage->getImage();

                // If this is a stream, we have to read the content
                if (is_resource($imageData)) {
                    $imageData = stream_get_contents($imageData);
                }

                // Then we convert the string in base64 and save the source in the array that will be sent to the view
                $url = 'data:image/jpeg;base64,'.base64_encode($imageData);
            }

            $recommendedItineraries[] = [
                'id' => $itinerary->getId(),
                'name' => $itinerary->getName(),
                'description' => $itinerary->getDescription(),
                'time' => $time,
                'distance' => $distance,
                'note' => $itinerary->getNote(),
                'image' => $url,
            ];
        }

        dump($recommendedItineraries);

        return $this->render('itinerary/index.html.twig', [
            'user_itineraries' => $userItineraries,
            'recommended_itineraries' => $recommendedItineraries,
        ]);
    }

    #[Route('/itinerary/{id}', name: 'app_itinerary_show', requirements: ['id' => '\d+'])]
    public function show(
        #[MapEntity(expr: 'repository.find(id)')] ?Itinerary $itinerary = null,
        PathOrderRepository $pathOrderRepository
    ): Response {
        if (!$itinerary) {
            return $this->redirectToRoute('app_itinerary');
        }
        // The duration of an itinerary is stored in minutes, so we will convert it to HH:MM format
        // before sending it to the view
        $itineraryTime = $itinerary->getTime();
        $time = '';

        if ($itineraryTime) {
            $roundedTime = round($itineraryTime / 15) * 15; // Rounds to the nearest 15-minute interval
            $hours = floor($roundedTime / 60);
            $minutes = $roundedTime % 60;

            // Format the time as HH:MM (str_pad is used to add a leading zero if necessary)
            $time = $hours.'h'.str_pad($minutes, 2, '0', STR_PAD_LEFT);
        }

        // Distance is stored in meters, so we will convert it to kilometers before sending it to the view
        $itineraryDistance = $itinerary->getDistance();
        $distance = '';

        if ($itineraryDistance) {
            $distance = round($itineraryDistance / 1000, 1).' km'; // Convert to kilometers and round to 1 decimal place
        }

        $itineraryOrder = $pathOrderRepository->findByItineraryId($itinerary->getId());
        $itineraryPlaces = [];

        foreach ($itineraryOrder as $element) {

            $itineraryPlaces[] = [
                'id' => $element->getPlace()->getId(),
                'name' => $element->getPlace()->getName(),
                'description' => $element->getPlace()->getDescription(),
                'address' => $element->getPlace()->getAddress(),
                'latitude' => $element->getPlace()->getLatitude(),
                'longitude' => $element->getPlace()->getLongitude(),
            ];
        }

        return $this->render('itinerary/show.html.twig', [
            'itinerary' => $itinerary,
            'time' => $time,
            'distance' => $distance,
            'places' => $itineraryPlaces,
        ]);
    }

    #[Route('/itinerary/create', name: 'app_create_itinerary')]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        PlaceRepository $placeRepository
    ): Response {
        //$this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $itinerary = new Itinerary();
        $itinerary->setUser($this->getUser());
        $form = $this->createForm(ItineraryType::class, $itinerary);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // $form->getData() holds the submitted values

            $itinerary = $form->getData();
            $entityManager->persist($itinerary);
            $entityManager->flush();
            // ... perform some action, such as saving the task to the database

            return $this->redirectToRoute('app_itinerary_show', ['id' => $itinerary->getId()]);
        }
        $places = $placeRepository->searchWithImageAndNote('');
        return $this->render('itinerary/create.html.twig', [
            'form' => $form,
            'places' =>$places,
            'Route' => 'create',
        ]);
    }
}
