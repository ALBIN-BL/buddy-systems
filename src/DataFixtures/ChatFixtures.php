<?php

namespace App\DataFixtures;

use App\Factory\ChatFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ChatFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        ChatFactory::createMany(50);
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
