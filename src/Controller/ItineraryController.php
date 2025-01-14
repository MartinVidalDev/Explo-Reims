<?php

namespace App\Controller;

use App\Entity\Itinerary;
use App\Entity\PathOrder;
use App\Entity\Place;
use App\Form\ItineraryType;
use App\Repository\ImageRepository;
use App\Repository\ItineraryRepository;
use App\Repository\PathOrderRepository;
use App\Repository\PlaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

class ItineraryController extends AbstractController
{
    #[Route('/itinerary', name: 'app_itinerary')]
    public function index(
        ItineraryRepository $itineraryRepository,
        ImageRepository $imageRepository): Response
    {
        // TODO: get the user's itineraries
        $userItineraries = [];

        // A selection of itineraries we recommend

        // Get the itineraries with the ids 1, 2, 3, 4 and 5 from the database
        $getRecommendedItineraries = $itineraryRepository->findBy(['id' => [1, 2, 3, 4, 5]]);
        $recommendedItineraries = [];

        foreach ($getRecommendedItineraries as $itinerary) {
            // The duration of an itinerary is stored in minutes, so we will convert it to HH:MM format
            // before sending it to the view
            $itineraryTime = $itinerary->getTime();
            $time = '';

            if ($itineraryTime) {
                $hours = round($itineraryTime);
                $minutes = $itineraryTime-$hours/100*60;
                $nbQuinzaine = round($minutes/4);

                // Format the time as HH:MM
                $time = $hours.'h'.(15*$nbQuinzaine);
            }

            $distance = $itinerary->getdistance().' km';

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
        PathOrderRepository $pathOrderRepository,
        #[MapEntity(expr: 'repository.find(id)')] ?Itinerary $itinerary = null
    ): Response {
        if (!$itinerary) {
            return $this->redirectToRoute('app_itinerary');
        }
        // The duration of an itinerary is stored in minutes, so we will convert it to HH:MM format
        // before sending it to the view
        $itineraryTime = $itinerary->getTime();
        $time = '';

        if ($itineraryTime) {
            $hours = round($itineraryTime);
            $minutes = $itineraryTime-$hours/100*60;
            $nbQuinzaine = round($minutes/4);

            // Format the time as HH:MM
            $time = $hours.'h'.(15*$nbQuinzaine);
        }

        $distance = $itinerary->getdistance().' km';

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
        PlaceRepository $placeRepository,
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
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

            return $this->redirectToRoute('app_update_itinerary', ['id' => $itinerary->getId()]);
        }
        $places = $placeRepository->searchWithImageAndNote('');

        return $this->render('itinerary/create.html.twig', [
            'form' => $form,
            'places' => $places,
            'Route' => 'create',
        ]);
    }

    #[Route('/itinerary/update/{id}', name: 'app_update_itinerary')]
    public function update(
        #[MapEntity(expr: 'repository.findWithPlace(id)')] ?Itinerary $itinerary,
        Request $request,
        EntityManagerInterface $entityManager,
        PlaceRepository $placeRepository,
        #[MapQueryParameter(options: ['regexp' => '[a-zA-Z]+'])] string $search = '',
    ): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $form = $this->createForm(ItineraryType::class, $itinerary);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // $form->getData() holds the submitted values

            $itinerary = $form->getData();
            $entityManager->flush();
            // ... perform some action, such as saving the task to the database

            return $this->redirectToRoute('app_itinerary_show', ['id' => $itinerary->getId()]);
        }
        $places = $placeRepository->searchWithoutOneItinerary($search, $itinerary->getId());

        return $this->render('itinerary/create.html.twig', [
            'form' => $form,
            'itinerary' => $itinerary,
            'places' => $places,
            'Route' => 'update',
        ]);
    }

    #[Route('/Itinerary/{idItinerary}/{idPlace}/add', name: 'app_itinerary_add')]
    public function add(
        #[MapEntity(expr: 'repository.find(idItinerary)')] Itinerary $itinerary,
        #[MapEntity(expr: 'repository.find(idPlace)')] Place $place,
        #[MapQueryParameter(options: ['regexp' => '[0-9]+'])] int $pos,
        EntityManagerInterface $manager,
    ): Response {
        $pathOrder = new PathOrder();
        $pathOrder->setPlace($place);
        $pathOrder->setPosition($pos);
        $itinerary->addPathOrder($pathOrder);
        $manager->persist($pathOrder);
        $manager->flush();

        return $this->redirectToRoute('app_update_itinerary', ['id' => $itinerary->getId()]);
    }

    #[Route('/Itinerary/{idItinerary}/{idPathOrder}/remove', name: 'app_itinerary_remove')]
    public function remove(
        #[MapEntity(expr: 'repository.find(idItinerary)')] Itinerary $itinerary,
        #[MapEntity(expr: 'repository.find(idPathOrder)')] PathOrder $pathOrder,
        EntityManagerInterface $manager,
    ): Response {
        $itinerary->removePathOrder($pathOrder);
        $manager->remove($pathOrder);
        $manager->flush();

        return $this->redirectToRoute('app_update_itinerary', ['id' => $itinerary->getId()]);
    }
}
