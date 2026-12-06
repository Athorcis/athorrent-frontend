<?php

declare(strict_types=1);

namespace Athorrent\View;

use RuntimeException;
use Symfony\Component\HttpFoundation\Request;

class View
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        private readonly ViewType $type,
        private array $data = [],
        private readonly ?string $name = null,
    ) {
    }

    protected function resolveViewType(Request $request): ViewType
    {
        if ($this->type === ViewType::Dynamic) {
            return $request->isXmlHttpRequest() ? ViewType::Fragment : ViewType::Page;
        }

        return $this->type;
    }

    public function isPageView(Request $request): bool
    {
        return $this->resolveViewType($request) === ViewType::Page;
    }

    public function has(string $key): bool
    {
        return isset($this->data[$key]);
    }

    public function set(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }

    public function setJsVar(string $key, mixed $value): void
    {
        $this->data['js_vars'][$key] = $value;
    }

    /**
     * @param array<string, mixed> $vars
     */
    public function setJsVars(array $vars): void
    {
        foreach ($vars as $key => $value) {
            $this->data['js_vars'][$key] = $value;
        }
    }

    public function render(Request $request, Renderer $renderer): string
    {
        $name = $this->name ?? $renderer->getDefaultTemplateName();

        if ($name === null) {
            throw new RuntimeException('failed to render view without template name');
        }

        $data = $this->data;

        return $renderer->render($this->resolveViewType($request), $name, $data);
    }
}
