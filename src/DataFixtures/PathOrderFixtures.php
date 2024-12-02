<?php

namespace App\DataFixtures;

use App\Factory\PathOrderFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PathOrderFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        PathOrderFactory::createMany(25);
    }

    public function getDependencies(): array
    {
        return [
            ItineraryFixtures::class,
            PlaceFixtures::class,
        ];
    }
}
