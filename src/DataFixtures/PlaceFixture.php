<?php

namespace App\DataFixtures;

use App\Factory\AccessibilityFactory;
use App\Factory\CategoryFactory;
use App\Factory\PlaceFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PlaceFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Place with Image
        PlaceFactory::createMany(2, function () {
            return [
                'accessibility' => AccessibilityFactory::randomRange(1, 3),
                'image' => ImageFactory::new(),
                'category' => CategoryFactory::random(),
            ];
        });
        // Place without Image
        PlaceFactory::createMany(2, function () {
            return [
                'accessibility' => AccessibilityFactory::randomRange(1, 3),
                'category' => CategoryFactory::random(),
            ];
        });
        // Place without Accessibility but with 2 image
        PlaceFactory::createMany(2, function () {
            return [
                'image' => ImageFactory::new()->range(2, 3),
                'category' => CategoryFactory::random(),
            ];
        });
    }

    public function getDependencies()
    {
        return [
            CategoryFixtures::class,
            AccessibilityFixture::class,
            ImageFixture::class,
        ];
    }
}
