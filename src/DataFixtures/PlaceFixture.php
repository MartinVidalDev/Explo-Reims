<?php

namespace App\DataFixtures;

use App\Factory\AccessibilityFactory;
use App\Factory\CategoryFactory;
use App\Factory\PlaceFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PlaceFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Place with Accessibility
        PlaceFactory::createMany(3, function () {
            return [
                'accessibility' => AccessibilityFactory::randomRange(1, 3),
                'category' => CategoryFactory::random(),
            ];
        });
        // Place without Accessibility
        PlaceFactory::createMany(3, function () {
            return [
                'category' => CategoryFactory::random(),
            ];
        });
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
            AccessibilityFixture::class,
        ];
    }
}
