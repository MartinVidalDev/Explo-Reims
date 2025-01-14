<?php

namespace App\DataFixtures;

use App\Entity\Place;
use App\Factory\NoteFactory;
use App\Factory\PlaceFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class NoteFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        NoteFactory::createMany(100, function () {
            return [
                'user' => UserFactory::random(),
                'place' => PlaceFactory::random(),
            ];
        });
        $manager->flush();
        $places = $manager->getRepository(Place::class)->findAll();
        foreach ($places as $place) {
            $total = 0;
            $nbNote = 0;
            foreach ($place->getNotes() as $note) {
                ++$nbNote;
                $total += $note->getNote();
            }
            $place->setNote($total / $nbNote);
        }
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            PlaceFixture::class,
        ];
    }
}
