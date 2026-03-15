<?php

namespace App\Factory;

use App\Entity\Reporting;
use App\Repository\UserRepository;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

use function Zenstruck\Foundry\faker;

/**
 * @extends PersistentProxyObjectFactory<Reporting>
 */
final class ReportingFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct(private UserRepository $userRepository)
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Reporting::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $admins = $this->userRepository->findAllByRole('role_admin');
        $max = count($admins) - 1;

        return [
            'author' => UserFactory::random(),
            'moderator' => null,
            'chat' => ChatFactory::random(),
            'reason' => faker()->sentence(),
            'note' => null,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Reporting $reporting): void {})
        ;
    }
}
