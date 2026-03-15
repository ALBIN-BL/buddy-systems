<?php

namespace App\DataFixtures;

use App\Factory\InterestFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class InterestFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        InterestFactory::createMany(20);
    }
}
