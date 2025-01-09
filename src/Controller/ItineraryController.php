<?php

namespace App\Controller;

use App\Entity\Itinerary;
use App\Repository\PathOrderRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ItineraryController extends AbstractController
{
    #[Route('/itinerary', name: 'app_itinerary')]
    public function index(): Response
    {
        return $this->render('itinerary/index.html.twig', [
            'controller_name' => 'ItineraryController',
        ]);
    }

    #[Route('/itinerary/{id}', name: 'app_itinerary_show', requirements: ['id' => '\d+'])]
    public function show(
        #[MapEntity(expr: 'repository.find(id)')] ?Itinerary $itinerary = null,
        PathOrderRepository $pathOrderRepository): Response
    {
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
            // We will truncate the address of the place
            $address = $element->getPlace()->getAddress();

            $itineraryPlaces[] = [
                'id' => $element->getPlace()->getId(),
                'name' => $element->getPlace()->getName(),
                'address' => strlen($address) > 30 ? substr($address, 0, 30).'...' : $address,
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
}
