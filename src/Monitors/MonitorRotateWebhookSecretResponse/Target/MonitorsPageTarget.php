<?php

declare(strict_types=1);

namespace ContextDev\Monitors\MonitorRotateWebhookSecretResponse\Target;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Monitors\MonitorRotateWebhookSecretResponse\Target\MonitorsPageTarget\Action;

/**
 * Watch one web page. `exact` reports any text change; `semantic` reports only changes that match your `instructions`.
 *
 * @phpstan-import-type ActionVariants from \ContextDev\Monitors\MonitorRotateWebhookSecretResponse\Target\MonitorsPageTarget\Action
 * @phpstan-import-type ActionShape from \ContextDev\Monitors\MonitorRotateWebhookSecretResponse\Target\MonitorsPageTarget\Action
 *
 * @phpstan-type MonitorsPageTargetShape = array{
 *   type: 'page',
 *   url: string,
 *   actions?: list<ActionShape>|null,
 *   excludeSelectors?: list<string>|null,
 *   includeSelectors?: list<string>|null,
 *   instructions?: string|null,
 *   normalizeWhitespace?: bool|null,
 * }
 */
final class MonitorsPageTarget implements BaseModel
{
    /** @use SdkModel<MonitorsPageTargetShape> */
    use SdkModel;

    /**
     * Use `page` to watch one web page.
     *
     * @var 'page' $type
     */
    #[Required]
    public string $type = 'page';

    /**
     * Public HTTP(S) URL of the page to watch.
     */
    #[Required]
    public string $url;

    /**
     * Browser actions to run, in order, before each check. Requires pay as you go or a subscription. Changing it resets the baseline.
     *
     * @var list<ActionVariants>|null $actions
     */
    #[Optional(list: Action::class, nullable: true)]
    public ?array $actions;

    /**
     * CSS selectors for the parts of the page to ignore. Changing it resets the baseline.
     *
     * @var list<string>|null $excludeSelectors
     */
    #[Optional('exclude_selectors', list: 'string')]
    public ?array $excludeSelectors;

    /**
     * CSS selectors for the parts of the page to watch. Defaults to the main content. Changing it resets the baseline.
     *
     * @var list<string>|null $includeSelectors
     */
    #[Optional('include_selectors', list: 'string')]
    public ?array $includeSelectors;

    /**
     * Describe the changes you care about, in plain language. Uses `semantic` detection.
     */
    #[Optional]
    public ?string $instructions;

    /**
     * Ignore edits that only change spacing.
     */
    #[Optional('normalize_whitespace')]
    public ?bool $normalizeWhitespace;

    /**
     * `new MonitorsPageTarget()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MonitorsPageTarget::with(url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MonitorsPageTarget)->withURL(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<ActionShape>|null $actions
     * @param list<string>|null $excludeSelectors
     * @param list<string>|null $includeSelectors
     */
    public static function with(
        string $url,
        ?array $actions = null,
        ?array $excludeSelectors = null,
        ?array $includeSelectors = null,
        ?string $instructions = null,
        ?bool $normalizeWhitespace = null,
    ): self {
        $self = new self;

        $self['url'] = $url;

        null !== $actions && $self['actions'] = $actions;
        null !== $excludeSelectors && $self['excludeSelectors'] = $excludeSelectors;
        null !== $includeSelectors && $self['includeSelectors'] = $includeSelectors;
        null !== $instructions && $self['instructions'] = $instructions;
        null !== $normalizeWhitespace && $self['normalizeWhitespace'] = $normalizeWhitespace;

        return $self;
    }

    /**
     * Use `page` to watch one web page.
     *
     * @param 'page' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Public HTTP(S) URL of the page to watch.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Browser actions to run, in order, before each check. Requires pay as you go or a subscription. Changing it resets the baseline.
     *
     * @param list<ActionShape>|null $actions
     */
    public function withActions(?array $actions): self
    {
        $self = clone $this;
        $self['actions'] = $actions;

        return $self;
    }

    /**
     * CSS selectors for the parts of the page to ignore. Changing it resets the baseline.
     *
     * @param list<string> $excludeSelectors
     */
    public function withExcludeSelectors(array $excludeSelectors): self
    {
        $self = clone $this;
        $self['excludeSelectors'] = $excludeSelectors;

        return $self;
    }

    /**
     * CSS selectors for the parts of the page to watch. Defaults to the main content. Changing it resets the baseline.
     *
     * @param list<string> $includeSelectors
     */
    public function withIncludeSelectors(array $includeSelectors): self
    {
        $self = clone $this;
        $self['includeSelectors'] = $includeSelectors;

        return $self;
    }

    /**
     * Describe the changes you care about, in plain language. Uses `semantic` detection.
     */
    public function withInstructions(string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * Ignore edits that only change spacing.
     */
    public function withNormalizeWhitespace(bool $normalizeWhitespace): self
    {
        $self = clone $this;
        $self['normalizeWhitespace'] = $normalizeWhitespace;

        return $self;
    }
}
