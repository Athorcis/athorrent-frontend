<?php

declare(strict_types=1);

namespace Athorrent\Command;

use Athorrent\Backend\BackendManagerProxy;
use Athorrent\Database\Entity\User;
use Athorrent\Database\Repository\UserRepository;
use Athorrent\Security\UserManager;
use Athorrent\Utils\TorrentManagerFactory;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Tools\SchemaTool;
use Psr\Cache\CacheItemPoolInterface;
use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\Lazy;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpKernel\KernelInterface;
use Throwable;

enum ResetMode: string
{
    case Full = 'full';
    case Quick = 'quick';
}

#[AsCommand('app:init')]
readonly class InitCommand
{
    public function __construct(
        private KernelInterface $kernel,
        #[Lazy]
        private BackendManagerProxy $backendManager,
        #[Lazy]
        private UserRepository $userRepository,
        #[Lazy]
        private EntityManagerInterface $entityManager,
        #[Lazy]
        private TorrentManagerFactory $torrentManagerFactory,
        #[Lazy]
        private UserManager $userManager,
        #[Autowire(service: 'cache.shared')]
        private CacheItemPoolInterface $cache,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Option]
        ?ResetMode $reset = null,
        #[Option]
        bool $noUnreachableBackend = false,
    ): int {
        $this->backendManager->setAllowTransportExceptions(!$noUnreachableBackend);

        if ($reset) {
            $rootUser = $this->reset($reset);

            if ($rootUser === null) {
                $this->init($io);
            }
            else {
                $this->backendManager->addUser($rootUser);
            }
        }
        elseif (!$this->doesUserTableExist()) {
            $this->init($io);
        }

        return Command::SUCCESS;
    }

    private function init(SymfonyStyle $io): void
    {
        $this->createSchema();

        $password = in_array($this->kernel->getEnvironment(), ['dev', 'test'], true)
            ? 'test'
            : bin2hex(random_bytes(24));

        $user = $this->userManager->createUser('admin', $password, 'ROLE_ADMIN');

        if ($this->kernel->getEnvironment() === 'test' && $user->getId() === 1) {
            $this->cacheTestRootPasswordHash($user);
        }

        if ($this->kernel->getEnvironment() === 'prod') {
            $io->success('Created the initial admin account.');
            $io->warning(sprintf('Save this generated password; it will not be shown again: %s', $password));
        }
    }

    private function reset(ResetMode $reset): ?User
    {
        if ($this->kernel->getEnvironment() !== 'test') {
            throw new RuntimeException('Reset can only be run in test environment');
        }

        $rootUser = null;

        if ($reset === ResetMode::Quick) {
            $rootUser = $this->detachAndCleanRootUser();
        }

        $this->backendManager->clear();

        if ($rootUser instanceof User) {
            $this->userRepository
                ->createQueryBuilder('u')
                ->delete()
                ->where('u.id != :id')
                ->setParameter('id', $rootUser->getId())
                ->getQuery()
                ->execute();
        }
        else {
            $this->dropSchema();
        }

        $this->removeUserDirectoryContent($reset === ResetMode::Quick);

        return $rootUser;
    }

    private function cacheTestRootPasswordHash(User $user): void
    {
        $item = $this->cache->getItem('root_password_hash');
        $item->set($user->getPassword());
        $this->cache->save($item);
    }

    private function getRootPasswordHash(): string
    {
        return $this->cache->getItem('root_password_hash')->get();
    }

    /**
     * @return array{SchemaTool, list<ClassMetadata<object>>}
     */
    protected function getSchemaToolAndMetadata(): array
    {
        static $cache;

        if ($cache === null) {
            $cache = [
                new SchemaTool($this->entityManager),
                $this->entityManager->getMetadataFactory()->getAllMetadata(),
            ];
        }

        return $cache;
    }

    protected function createSchema(): void
    {
        [$schemaTool, $metadata] = $this->getSchemaToolAndMetadata();
        $schemaTool->createSchema($metadata);
    }

    protected function dropSchema(): void
    {
        [$schemaTool, $metadata] = $this->getSchemaToolAndMetadata();
        $schemaTool->dropSchema($metadata);
    }

    protected function doesUserTableExist(): bool
    {
        $connection = $this->entityManager->getConnection();
        $schemaManager = $connection->createSchemaManager();

        return $schemaManager->tableExists('user');
    }

    protected function detachAndCleanRootUser(): ?User
    {
        try {
            $rootUser = $this->userRepository->find(1);

            if ($rootUser === null) {
                return null;
            }

            $rootUser->setUsername('admin');
            $rootUser->setPassword($this->getRootPasswordHash());
            $rootUser->resetSize();
            $rootUser->getSharings()->clear();
            $this->entityManager->flush();

            $this->backendManager->detachUser($rootUser);

            $torrentManager = $this->torrentManagerFactory->create($rootUser);

            try {
                $torrents = $torrentManager->getTorrents();
            }
            catch (Throwable) {
                $torrents = [];
            }

            foreach ($torrents as $torrent) {
                $torrentManager->removeTorrent($torrent['hash']);
            }

            $finder = new Finder();
            $finder->depth(0)->in($rootUser->getFilesPath());

            $fs = new Filesystem();
            $fs->remove($finder);
        }
        catch (Throwable $e) {
            dump($e);
            $rootUser = null;
        }

        return $rootUser;
    }

    protected function removeUserDirectoryContent(bool $excludeRootUser): void
    {
        $finder = new Finder();
        // @phpstan-ignore constant.notFound
        $finder->depth(0)->in(USER_ROOT_DIR);

        if ($excludeRootUser) {
            $finder->exclude('1');
        }

        $fs = new Filesystem();
        $fs->remove($finder);
    }
}
