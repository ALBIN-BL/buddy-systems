<?php

namespace App\DataFixtures;

use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::createOne([
            'firstname' => 'Hugo',
            'lastname' => 'Cailliez',
            'email' => 'root@buddy-systems.fr',
            'sha512pass' => 'root',
            'roles' => ['ROLE_ADMIN', 'ROLE_USER'],
        ]);

        UserFactory::createOne([
            'firstname' => 'Albin',
            'lastname' => 'Blachon',
            'email' => 'user@buddy-systems.fr',
            'sha512pass' => 'user',
            'roles' => ['ROLE_USER'],
        ]);

        UserFactory::createOne([
            'firstname' => 'Mathis',
            'lastname' => 'Parpette',
            'email' => 'buddy@buddy-systems.fr',
            'sha512pass' => 'buddy',
            'roles' => ['ROLE_USER', 'ROLE_BUDDY'],
        ]);

        UserFactory::createMany(5, [
            'roles' => ['ROLE_USER', 'ROLE_BUDDY'],
            'sponsor' => null,
        ]);

        UserFactory::createMany(20);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            LanguageFixtures::class,
            InterestFixtures::class,
        ];
    }
}
