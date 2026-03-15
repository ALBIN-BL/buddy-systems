<?php

namespace App\DataFixtures;

use App\Factory\LanguageFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LanguageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $json = json_decode(file_get_contents(__DIR__.'/language.json'), true);
        LanguageFactory::createSequence($json);
    }
}
