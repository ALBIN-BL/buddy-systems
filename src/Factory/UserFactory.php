<?php

namespace App\Factory;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<User>
 */
final class UserFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    private \Transliterator $transliterator;

    public function __construct(
        private ?UserPasswordHasherInterface $passwordHasher = null,
        private UserRepository $userRepository,
    ) {
        $this->transliterator = \Transliterator::create('Any-Lower; Latin-ASCII');
    }

    #[\Override]
    public static function class(): string
    {
        return User::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $firstname = self::faker()->firstName();
        $lastname = self::faker()->lastName();
        $domain = self::faker()->domainName();
        $email = "{$this->normalizeName($firstname)}.{$this->normalizeName($lastname)}@$domain";
        $role = ['ROLE_USER'];
        if (self::faker()->boolean()) {
            $role[1] = 'ROLE_BUDDY';
        }
        $languages = LanguageFactory::randomRange(2, 5);
        $interests = InterestFactory::randomRange(2, 5);

        $base = [
            'lastname' => $lastname,
            'firstname' => $firstname,
            'datebirth' => self::faker()->dateTime(),
            'study' => self::faker()->word(),
            'nationality' => self::faker()->country(),
            'phone' => self::faker()->e164PhoneNumber(),
            'gender' => self::faker()->boolean() ? 'Male' : 'Female',
            'email' => $email,
            'sha512pass' => 'test',
            'roles' => $role,
            'languages' => $languages,
            'interests' => $interests,
        ];
        if (!isset($base['roles'][1]) && $this::faker()->boolean(75)) {
            $buddys = $this->userRepository->findAllByRole('ROLE_BUDDY');
            if (isset($buddys[0])) {
                $base['sponsor'] = $buddys[self::faker()->randomKey($buddys)];
                if (self::faker()->boolean()) {
                    $base['sponsored'] = true;
                }
            }
        }

        return $base;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            ->afterInstantiate(function (User $user) {
                if (null !== $this->passwordHasher) {
                    $user->setPassword($this->passwordHasher->hashPassword($user, $user->getPassword()));
                }
            })
        ;
    }

    protected function normalizeName(string $string): string
    {
        $string = $this->transliterator->transliterate($string);

        return mb_strtolower(preg_replace('/[^a-zA-Z]/', '-', $string));
    }
}
