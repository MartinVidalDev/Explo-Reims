<?php

namespace App\DataFixtures;

use App\Factory\ItineraryFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ItineraryFixtures extends Fixture implements DependentFixtureInterface
use function Zenstruck\Foundry\faker;

class ItineraryFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        ItineraryFactory::createMany(20, function () {
            if (faker()->boolean(50)) {
                return [
                    'user' => UserFactory::random(),
                    'time' => faker()->numberBetween(30, 600),
                    'distance' => faker()->numberBetween(500, 10000),
                    'note' => faker()->randomFloat(2, 0, 5),
                ];
            } else {
                return ['user' => UserFactory::random()];
            }
        });
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
