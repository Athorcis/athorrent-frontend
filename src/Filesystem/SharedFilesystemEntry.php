<?php

declare(strict_types=1);

namespace Athorrent\Filesystem;

/**
 * @template TFilesystem of SharedFilesystem = SharedFilesystem
 * @extends TorrentFilesystemEntry<TFilesystem>
 */
class SharedFilesystemEntry extends TorrentFilesystemEntry
{
    public function __construct(SharedFilesystem $filesystem, string $path, ?FilesystemEntry $internalEntry = null)
    {
        parent::__construct($filesystem, $path, $internalEntry);
    }

    public function getName(): string
    {
        return basename($this->internalEntry->path);
    }

    /**
     * @return static[]
     */
    public function readDirectory(bool $includeParentDirectory = false): array
    {
        if ($this->isFile()) {
            return [$this];
        }

        return parent::readDirectory($includeParentDirectory);
    }

    protected function getRawCacheKey(): string
    {
        return $this->filesystem->getSharing()->getId() . "\0" . parent::getRawCacheKey();
    }
}
