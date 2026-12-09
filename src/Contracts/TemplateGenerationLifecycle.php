<?php

namespace Crafteus\Contracts;

/**
 * Defines lifecycle hooks around a generation process.
 *
 * @phpstan-type TemplateGenerationLifecycleOrigin "Crafteus\Environment\Traits\TemplateStub::generateStubsFile" | "Crafteus\Environment\Traits\TemplateStub::generateStubFile"
 *
 * @template T of \Crafteus\Environment\Template | \Crafteus\Environment\Stub | null
 *
 * @extends \Crafteus\Contracts\GenerationLifecycle<T, TemplateGenerationLifecycleOrigin>
 */
interface TemplateGenerationLifecycle extends GenerationLifecycle {}
