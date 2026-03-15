<?php

namespace App\DataFixtures;

use App\Factory\GroupFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class GroupFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        GroupFactory::createMany(25);
    }
}
