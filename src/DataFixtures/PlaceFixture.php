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
