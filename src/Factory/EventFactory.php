<?php

namespace App\Factory;

use App\Entity\Event;
use App\Repository\UserRepository;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Event>
 */
final class EventFactory extends PersistentProxyObjectFactory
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
        return Event::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $buddys = $this->userRepository->findAllByRole('ROLE_BUDDY');
        $max = count($buddys) - 1;

        return [
            'organizer' => $buddys[self::faker()->numberBetween(0, $max)],
            'location' => AdressFactory::random(),
            'date' => self::faker()->dateTime(),
            'maxNumberRegistration' => self::faker()->randomNumber(2),
            'description' => self::faker()->sentence(10),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Event $evenement): void {})
        ;
    }
}
