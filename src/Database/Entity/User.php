<?php

declare(strict_types=1);

namespace Athorrent\Database\Entity;

use Athorrent\Cache\KeyGenerator\CacheKeyGetterInterface;
use Athorrent\Database\Repository\UserRepository;
use Athorrent\Database\Type\UserRole;
use DateTimeImmutable;
use Deprecated;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Cache;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Filesystem\Path;
use Symfony\Component\Security\Core\User\LegacyPasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'username', columns: ['username'])]
#[ORM\UniqueConstraint(name: 'port', columns: ['port'])]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity(fields: ['username'], message: 'error.usernameAlreadyUsed')]
#[Cache(usage: 'NONSTRICT_READ_WRITE')]
class User implements UserInterface, PasswordAuthenticatedUserInterface, CacheKeyGetterInterface, LegacyPasswordAuthenticatedUserInterface
{
    public const string CLIENT_TYPE_QBITTORRENT = 'qbittorrent';

    #[ORM\Id]
    #[ORM\Column(type: 'integer')]
    #[ORM\GeneratedValue(strategy: 'IDENTITY')]
    private int $id;

    /** @var non-empty-string */
    #[NotBlank]
    #[Length(max: 32)]
    #[ORM\Column(length: 32)]
    private string $username;

    #[ORM\Column(type: 'text')]
    private string $password;

    #[ORM\Column(length: 32, nullable: true, options: ['fixed' => true])]
    private ?string $salt = null;

    #[ORM\Column]
    private DateTimeImmutable $creationDateTime;

    #[ORM\Column(nullable: true)]
    private ?DateTimeImmutable $connectionDateTime = null;

    /**
     * @var Collection<int, UserHasRole>
     */
    #[ORM\OneToMany(targetEntity: UserHasRole::class, mappedBy: 'user', cascade: ['persist', 'detach'], fetch: 'EAGER')]
    #[Cache(usage: 'READ_ONLY')]
    private Collection $hasRoles;

    /**
     * @var Collection<string, Sharing>
     */
    #[ORM\OneToMany(targetEntity: Sharing::class, mappedBy: 'user', indexBy: 'path', cascade: ['detach'], fetch: 'LAZY', orphanRemoval: true)]
    #[Cache(usage: 'NONSTRICT_READ_WRITE')]
    // @phpstan-ignore property.onlyRead
    private Collection $sharings;

    #[ORM\Column]
    private int $port;

    #[ORM\Column(length: 32)]
    private string $clientType = self::CLIENT_TYPE_QBITTORRENT;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $clientIp = null;

    /** Disk usage of the user's files directory, in bytes. Null until calculated. */
    #[ORM\Column(type: Types::BIGINT, nullable: true, options: ['unsigned' => true])]
    private ?string $size = null;

    public function __construct()
    {
        $this->creationDateTime = new DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return non-empty-string
     */
    public function getUserIdentifier(): string
    {
        return $this->username;
    }

    /**
     * @return non-empty-string
     */
    public function getUsername(): string
    {
        return $this->username;
    }

    /**
     * @param non-empty-string $username
     */
    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getSalt(): ?string
    {
        return $this->salt;
    }

    public function setSalt(string $salt): void
    {
        $this->salt = $salt;
    }

    public function getCreationTimestamp(): int
    {
        return $this->creationDateTime->getTimestamp();
    }

    public function getConnectionTimestamp(): int
    {
        if ($this->connectionDateTime instanceof DateTimeImmutable) {
            return $this->connectionDateTime->getTimestamp();
        }

        return 0;
    }

    public function setConnectionDateTime(DateTimeImmutable $dateTime): void
    {
        $this->connectionDateTime = $dateTime;
    }

    /**
     * @return UserHasRole[]|Collection<int, UserHasRole>
     */
    public function getHasRoles(): array|Collection
    {
        return $this->hasRoles;
    }

    /**
     * @return string[]
     */
    public function getRoles(): array
    {
        $roles = [];

        foreach ($this->hasRoles as $hasRole) {
            $roles[] = $hasRole->getRole()->value;
        }

        return $roles;
    }

    /**
     * @param string[]|UserRole[] $roles
     */
    public function setRoles(array $roles): void
    {
        $this->hasRoles = new ArrayCollection(array_map(fn ($role) => new UserHasRole($this, UserRole::fromOrSelf($role)), $roles));
    }

    /**
     * @return Collection<string, Sharing>
     */
    public function getSharings(): Collection
    {
        return $this->sharings;
    }

    public function getPort(): int
    {
        return $this->port;
    }

    public function setPort(int $port): void
    {
        $this->port = $port;
    }

    public function getClientType(): string
    {
        return $this->clientType;
    }

    public function setClientType(string $clientType): void
    {
        $this->clientType = $clientType;
    }

    public function getClientIp(): ?string
    {
        return $this->clientIp;
    }

    public function setClientIp(string $clientIp): void
    {
        $this->clientIp = $clientIp;
    }

    public function getSize(): ?int
    {
        return $this->size === null ? null : (int) $this->size;
    }

    public function setSize(int $size): void
    {
        $this->size = (string) max(0, $size);
    }

    public function resetSize(): void
    {
        $this->size = null;
    }

    #[Deprecated]
    public function eraseCredentials(): void
    {
    }

    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0" . self::class . "\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    public function getCacheKey(): string
    {
        return $this->id . '.' . ($this->size ?? 'n');
    }

    public function getPath(string $path): string
    {
        // @phpstan-ignore constant.notFound
        return Path::join(USER_ROOT_DIR, (string) $this->id, $path);
    }

    public function getBackendPath(string $path = ''): string
    {
        return $this->getPath(Path::join('backend', $path));
    }

    public function getFilesPath(): string
    {
        return $this->getBackendPath('files');
    }

    public function getQBittorrentConfigPath(): string
    {
        return $this->getBackendPath('qbittorrent');
    }

    public function is(?self $user): bool
    {
        return $this->id === $user?->id;
    }

    public static function as(mixed $user): self
    {
        assert(
            $user instanceof self,
            sprintf('$user should be an instance of %s found %s instead', self::class, get_debug_type($user)),
        );

        return $user;
    }
}
