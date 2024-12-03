<?php

namespace App\DataFixtures;

use App\Factory\ItineraryFactory;
use App\Factory\PathOrderFactory;
use App\Factory\PlaceFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PathOrderFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Parcours 1 avec 5 lieux

        $itinerary = ItineraryFactory::findOrCreate(['id' => 1]);

        for ($i = 1; $i <= 5; ++$i) {
            $place = PlaceFactory::findOrCreate(['id' => $i]);
            PathOrderFactory::createOne([
                'itinerary' => $itinerary,
                'place' => $place,
                'position' => $i,
            ]);
        }

        // Parcours 2 avec 3 lieux

        $itinerary = ItineraryFactory::findOrCreate(['id' => 2]);

        for ($i = 1; $i <= 3; ++$i) {
            $place = PlaceFactory::findOrCreate(['id' => $i]);
            PathOrderFactory::createOne([
                'itinerary' => $itinerary,
                'place' => $place,
                'position' => $i,
            ]);
        }

        // Parcours 3 avec 1 lieu

        $itinerary = ItineraryFactory::findOrCreate(['id' => 3]);

        $place = PlaceFactory::findOrCreate(['id' => 1]);
        PathOrderFactory::createOne([
            'itinerary' => $itinerary,
            'place' => $place,
            'position' => 1,
        ]);
    }

    public function getDependencies(): array
    {
        return [
            ItineraryFixtures::class,
            PlaceFixture::class,
        ];
    }
}
