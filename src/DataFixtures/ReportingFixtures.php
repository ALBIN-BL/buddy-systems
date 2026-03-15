<?php

namespace App\DataFixtures;

use App\Factory\ReportingFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ReportingFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        ReportingFactory::createMany(150);
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            ChatFixtures::class,
        ];
    }
}
