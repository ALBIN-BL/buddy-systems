<?php

namespace App\DataFixtures;

use App\Factory\MediaFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MediaFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        MediaFactory::createMany(1);
    }

    public function getDependencies(): array
    {
        return [
            ChatFixtures::class,
        ];
    }
}
