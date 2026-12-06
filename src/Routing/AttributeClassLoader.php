<?php

declare(strict_types=1);

namespace Athorrent\Routing;

use ReflectionClass;
use ReflectionMethod;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Loader\AttributeRouteControllerLoader;
use Symfony\Component\Routing\RouteCollection;

class AttributeClassLoader extends AttributeRouteControllerLoader
{
    /**
     * @param string[] $locales
     */
    public function __construct(
        #[Autowire('%kernel.enabled_locales%')]
        private readonly array $locales,
        #[Autowire('%kernel.default_locale%')]
        private readonly string $defaultLocale,
        #[Autowire('%kernel.environment%')]
        private readonly string $environment,
    ) {
        parent::__construct($this->environment);
    }

    /**
     * @param array<string, mixed>    $globals
     * @param ReflectionClass<object> $class
     */
    protected function addRouteWithoutLocale(RouteCollection $collection, Route $attr, array $globals, ReflectionClass $class, ReflectionMethod $method): void
    {
        $attr->defaults = array_replace($attr->defaults, [
            '_locale' => $this->defaultLocale,
        ]);

        parent::addRoute($collection, $attr, $globals, $class, $method);
    }

    /**
     * @param array<string, mixed>    $globals
     * @param ReflectionClass<object> $class
     */
    protected function addRouteWithLocale(RouteCollection $collection, Route $attr, array $globals, ReflectionClass $class, ReflectionMethod $method): void
    {
        $attr->name .= '|i18n';

        $globals['path'] = '/{_locale}' . $globals['path'];
        $globals['requirements']['_locale'] = implode('|', $this->locales);

        parent::addRoute($collection, $attr, $globals, $class, $method);
    }

    /**
     * @param Route                   $attr
     * @param array<string, mixed>    $globals
     * @param ReflectionClass<object> $class
     */
    protected function addRoute(RouteCollection $collection, object $attr, array $globals, ReflectionClass $class, ReflectionMethod $method): void
    {
        if ($attr->name === null) {
            $attr->name = $this->getDefaultRouteName($class, $method);
        }

        $attr->defaults = array_replace($attr->defaults, [
            '_action' => $method->getName(),
            '_prefixId' => $globals['name'] ?? '',
        ]);

        $this->addRouteWithLocale($collection, clone $attr, $globals, $class, $method);
        $this->addRouteWithoutLocale($collection, $attr, $globals, $class, $method);
    }

    /** @param ReflectionClass<object> $class */
    protected function getDefaultRouteName(ReflectionClass $class, ReflectionMethod $method): string
    {
        return $method->getName();
    }
}
