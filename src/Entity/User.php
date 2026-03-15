<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $lastname = null;

    #[ORM\Column(length: 50)]
    private ?string $firstname = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $datebirth = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $study = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $nationality = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(type: Types::BLOB, nullable: true)]
    private $profilePicture;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $gender = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 128)]
    private ?string $sha512pass = null;

    #[ORM\Column]
    private ?bool $sponsored = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column(nullable: true)]
    private array $roles = [];

    /**
     * @var Collection<int, Adress>
     */
    #[ORM\ManyToMany(targetEntity: Adress::class, inversedBy: 'users', cascade: ['persist'])]
    #[ORM\JoinTable(name: 'possessing')]
    private Collection $addresses;

    /**
     * @var Collection<int, Interest>
     */
    #[ORM\ManyToMany(targetEntity: Interest::class, inversedBy: 'users')]
    #[ORM\JoinTable(name: 'have')]
    private Collection $interests;

    /**
     * @var Collection<int, Group>
     */
    #[ORM\ManyToMany(targetEntity: Group::class, inversedBy: 'users')]
    #[ORM\JoinTable(name: 'belong')]
    private Collection $groups;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'sponsoredStudents')]
    private ?self $sponsor = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'sponsor')]
    private Collection $sponsoredStudents;

    /**
     * @var Collection<int, Chat>
     */
    #[ORM\OneToMany(targetEntity: Chat::class, mappedBy: 'sender')]
    private Collection $chats;

    /**
     * @var Collection<int, Reporting>
     */
    #[ORM\OneToMany(targetEntity: Reporting::class, mappedBy: 'author')]
    private Collection $reportings;

    /**
     * @var Collection<int, Reporting>
     */
    #[ORM\OneToMany(targetEntity: Reporting::class, mappedBy: 'moderator')]
    private Collection $moderatedReportings;

    /**
     * @var Collection<int, Event>
     */
    #[ORM\OneToMany(targetEntity: Event::class, mappedBy: 'organizer')]
    private Collection $organizedEvents;

    /**
     * @var Collection<int, Event>
     */
    #[ORM\ManyToMany(targetEntity: Event::class, mappedBy: 'participants')]
    private Collection $participatingEvents;

    /**
     * @var Collection<int, Log>
     */
    #[ORM\ManyToMany(targetEntity: Log::class, inversedBy: 'users')]
    private Collection $log;

    /**
     * @var Collection<int, Stay>
     */
    #[ORM\ManyToMany(targetEntity: Stay::class, mappedBy: 'users')]
    private Collection $stays;

    /**
     * @var Collection<int, Language>
     */
    #[ORM\ManyToMany(targetEntity: Language::class, inversedBy: 'users')]
    #[ORM\JoinTable(name: 'speak')]
    private Collection $languages;

    public function __construct()
    {
        $this->addresses = new ArrayCollection();
        $this->interests = new ArrayCollection();
        $this->groups = new ArrayCollection();
        $this->sponsoredStudents = new ArrayCollection();
        $this->chats = new ArrayCollection();
        $this->reportings = new ArrayCollection();
        $this->moderatedReportings = new ArrayCollection();
        $this->organizedEvents = new ArrayCollection();
        $this->participatingEvents = new ArrayCollection();
        $this->log = new ArrayCollection();
        $this->stays = new ArrayCollection();
        $this->languages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getDatebirth(): ?\DateTime
    {
        return $this->datebirth;
    }

    public function setDatebirth(\DateTime $datebirth): static
    {
        $this->datebirth = $datebirth;

        return $this;
    }

    public function getStudy(): ?string
    {
        return $this->study;
    }

    public function setStudy(string $study): static
    {
        $this->study = $study;

        return $this;
    }

    public function getNationality(): ?string
    {
        return $this->nationality;
    }

    public function setNationality(?string $nationality): static
    {
        $this->nationality = $nationality;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getProfilePicture()
    {
        return $this->profilePicture;
    }

    public function setProfilePicture($profilePicture): static
    {
        $this->profilePicture = $profilePicture;

        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(?string $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getSha512pass(): ?string
    {
        return $this->sha512pass;
    }

    public function setSha512pass(string $sha512pass): static
    {
        $this->sha512pass = $sha512pass;

        return $this;
    }

    /**
     * @return Collection<int, Adress>
     */
    public function getAddresses(): Collection
    {
        return $this->addresses;
    }

    public function addAddress(Adress $address): static
    {
        if (!$this->addresses->contains($address)) {
            $this->addresses->add($address);
        }

        return $this;
    }

    public function removeAddress(Adress $address): static
    {
        $this->addresses->removeElement($address);

        return $this;
    }

    /**
     * @return Collection<int, Interest>
     */
    public function getInterests(): Collection
    {
        return $this->interests;
    }

    public function addInterest(Interest $interest): static
    {
        if (!$this->interests->contains($interest)) {
            $this->interests->add($interest);
        }

        return $this;
    }

    public function removeInterest(Interest $interest): static
    {
        $this->interests->removeElement($interest);

        return $this;
    }

    /**
     * @return Collection<int, Group>
     */
    public function getGroups(): Collection
    {
        return $this->groups;
    }

    public function addGroup(Group $group): static
    {
        if (!$this->groups->contains($group)) {
            $this->groups->add($group);
        }

        return $this;
    }

    public function removeGroup(Group $group): static
    {
        $this->groups->removeElement($group);

        return $this;
    }

    public function getSponsor(): ?self
    {
        return $this->sponsor;
    }

    public function setSponsor(?self $sponsor): static
    {
        $this->sponsor = $sponsor;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getSponsoredStudents(): Collection
    {
        return $this->sponsoredStudents;
    }

    public function addSponsoredStudent(self $student): static
    {
        if (!$this->sponsoredStudents->contains($student)) {
            $this->sponsoredStudents->add($student);
            $student->setSponsor($this);
        }

        return $this;
    }

    public function removeSponsoredStudent(self $student): static
    {
        if ($this->sponsoredStudents->removeElement($student)) {
            if ($student->getSponsor() === $this) {
                $student->setSponsor(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Chat>
     */
    public function getChats(): Collection
    {
        return $this->chats;
    }

    public function addChat(Chat $chat): static
    {
        if (!$this->chats->contains($chat)) {
            $this->chats->add($chat);
            $chat->setSender($this);
        }

        return $this;
    }

    public function removeChat(Chat $chat): static
    {
        if ($this->chats->removeElement($chat)) {
            // set the owning side to null (unless already changed)
            if ($chat->getSender() === $this) {
                $chat->setSender(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Reporting>
     */
    public function getReportings(): Collection
    {
        return $this->reportings;
    }

    public function addReporting(Reporting $reporting): static
    {
        if (!$this->reportings->contains($reporting)) {
            $this->reportings->add($reporting);
            $reporting->setAuthor($this);
        }

        return $this;
    }

    public function removeReporting(Reporting $reporting): static
    {
        if ($this->reportings->removeElement($reporting)) {
            // set the owning side to null (unless already changed)
            if ($reporting->getAuthor() === $this) {
                $reporting->setAuthor(null);
            }
        }

        return $this;
    }

    public function getModeratedReportings(): Collection
    {
        return $this->moderatedReportings;
    }

    /**
     * @return Collection<int, Event>
     */
    public function getOrganizedEvents(): Collection
    {
        return $this->organizedEvents;
    }

    public function addOrganizedEvent(Event $evenement): static
    {
        if (!$this->organizedEvents->contains($evenement)) {
            $this->organizedEvents->add($evenement);
            $evenement->setOrganizer($this);
        }

        return $this;
    }

    public function removeOrganizedEvent(Event $evenement): static
    {
        if ($this->organizedEvents->removeElement($evenement)) {
            if ($evenement->getOrganizer() === $this) {
                $evenement->setOrganizer(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Event>
     */
    public function getParticipatingEvents(): Collection
    {
        return $this->participatingEvents;
    }

    public function addParticipatingEvent(Event $evenement): static
    {
        if (!$this->participatingEvents->contains($evenement)) {
            $this->participatingEvents->add($evenement);
        }

        return $this;
    }

    public function removeParticipatingEvent(Event $evenement): static
    {
        $this->participatingEvents->removeElement($evenement);

        return $this;
    }

    /**
     * @return Collection<int, Log>
     */
    public function getLog(): Collection
    {
        return $this->log;
    }

    public function addLog(Log $log): static
    {
        if (!$this->log->contains($log)) {
            $this->log->add($log);
        }

        return $this;
    }

    public function removeLog(Log $log): static
    {
        $this->log->removeElement($log);

        return $this;
    }

    /**
     * @return Collection<int, Stay>
     */
    public function getStays(): Collection
    {
        return $this->stays;
    }

    public function addStay(Stay $stay): static
    {
        if (!$this->stays->contains($stay)) {
            $this->stays->add($stay);
            $stay->addUser($this);
        }

        return $this;
    }

    public function removeStay(Stay $stay): static
    {
        if ($this->stays->removeElement($stay)) {
            $stay->removeUser($this);
        }

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        // $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $roles[] = 'ROLE_USER';
        $this->roles = array_unique($roles);

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->sha512pass;
    }

    public function setPassword(string $password): static
    {
        $this->sha512pass = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->sha512pass);

        return $data;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getAvatarBase64(): ?string
    {
        // @deprecated, to be removed when upgrading to Symfony 8
        $data = $this->profilePicture;

        if (!$data) {
            return null;
        }
        if (is_resource($data)) {
            rewind($data);
            $content = stream_get_contents($data);
        } else {
            $content = $data;
        }

        return base64_encode($content);
    }

    public function isSponsored(): ?bool
    {
        return $this->sponsored;
    }

    public function setSponsored(?bool $sponsored): static
    {
        $this->sponsored = $sponsored;

        return $this;
    }

    /**
     * @return Collection<int, Language>
     */
    public function getLanguages(): Collection
    {
        return $this->languages;
    }

    public function addLanguage(Language $language): static
    {
        if (!$this->languages->contains($language)) {
            $this->languages->add($language);
        }

        return $this;
    }

    public function removeLanguage(Language $language): static
    {
        $this->languages->removeElement($language);

        return $this;
    }
}
