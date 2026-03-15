<?php

namespace App\DataFixtures;

use App\Factory\LogFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class LogFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        LogFactory::createMany(25);
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
