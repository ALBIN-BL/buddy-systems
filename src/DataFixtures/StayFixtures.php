<?php

namespace App\DataFixtures;

use App\Factory\StayFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class StayFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        StayFactory::createMany(22);
    }

    public function getDependencies(): array
    {
        return [
            AdressFixtures::class,
        ];
    }
}
