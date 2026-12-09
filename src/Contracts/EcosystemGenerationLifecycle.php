<?php

namespace Crafteus\Contracts;

/**
 * Defines lifecycle hooks around a generation process.
 *
 * @phpstan-type EcosystemGenerationLifecycleOrigin "Crafteus\Environment\Ecosystem::generateTemplates" | "Crafteus\Environment\Ecosystem::generateTemplate"
 *
 * @template T of \Crafteus\Environment\Ecosystem | \Crafteus\Environment\Template
 *
 * @extends \Crafteus\Contracts\GenerationLifecycle<T, EcosystemGenerationLifecycleOrigin>
 */
interface EcosystemGenerationLifecycle extends GenerationLifecycle {}
