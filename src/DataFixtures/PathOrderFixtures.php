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
        for ($i = 1; $i < 3; $i++) {
            $itinerary = ItineraryFactory::findOrCreate(['id' => $i]);
            for ($i = 1; $i <= 5; ++$i) {
                $place = PlaceFactory::findOrCreate(['id' => $i]);
                PathOrderFactory::createOne([
                    'itinerary' => $itinerary,
                    'place' => $place,
                    'position' => $i,
                ]);
            }
        }

        // Parcours 2 avec 3 lieux
        for ($i = 3; $i < 6; $i++) {
            $itinerary = ItineraryFactory::findOrCreate(['id' => $i]);
            for ($i = 6; $i <= 9; ++$i) {
                $place = PlaceFactory::findOrCreate(['id' => $i]);
                PathOrderFactory::createOne([
                    'itinerary' => $itinerary,
                    'place' => $place,
                    'position' => $i,
                ]);
            }
        }

        // Parcours 3 avec 1 lieu
        for ($i = 6; $i < 9; $i++) {
            $itinerary = ItineraryFactory::findOrCreate(['id' => $i]);

            $place = PlaceFactory::findOrCreate(['id' => 1]);
            PathOrderFactory::createOne([
                'itinerary' => $itinerary,
                'place' => $place,
                'position' => 1,
            ]);
        }
    }

    public function getDependencies(): array
    {
        return [
            ItineraryFixtures::class,
            PlaceFixture::class,
        ];
    }
}
