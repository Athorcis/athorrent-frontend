<?php

declare(strict_types=1);

namespace Athorrent\Routing;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\Routing\Loader\AttributeDirectoryLoader as BaseDirectoryLoader;

#[AutoconfigureTag('routing.loader')]
class AttributeDirectoryLoader extends BaseDirectoryLoader
{
    public function __construct(AttributeClassLoader $classLoader)
    {
        parent::__construct(new FileLocator(), $classLoader);
    }

    public function supports($resource, ?string $type = null): bool
    {
        return $type === 'extra';
    }
}
