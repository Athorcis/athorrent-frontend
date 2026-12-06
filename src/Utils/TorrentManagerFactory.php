<?php

declare(strict_types=1);

namespace Athorrent\Utils;

use Athorrent\Backend\BackendFactory;
use Athorrent\Backend\QBittorrentBackend;
use Athorrent\Database\Entity\User;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Contracts\Cache\CacheInterface;

#[Autoconfigure(lazy: true)]
#[AutoconfigureTag('container.preload', ['class' => AbstractTorrentManager::class])]
#[AutoconfigureTag('container.preload', ['class' => QBittorrentManager::class])]
class TorrentManagerFactory
{
    /** @var TorrentManagerInterface[] */
    private array $instances = [];

    public function __construct(
        private readonly CacheInterface $cache,
        private readonly Filesystem $fs,
        private readonly BackendFactory $backendFactory,
    ) {
    }

    protected function doCreate(User $user): TorrentManagerInterface
    {
        /** @var QBittorrentBackend $backend */
        $backend = $this->backendFactory->create($user);

        return new QBittorrentManager($this->cache, $this->fs, $user, $backend);
    }

    public function create(User $user): TorrentManagerInterface
    {
        $userId = $user->getId();

        if (!isset($this->instances[$userId])) {
            $this->instances[$userId] = $this->doCreate($user);
        }

        return $this->instances[$userId];
    }
}
