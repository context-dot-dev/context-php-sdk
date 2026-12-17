<?php

declare(strict_types=1);

namespace ContextDev\Web;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Web\WebAnswersParams\Controls;
use ContextDev\Web\WebAnswersParams\Mode;
use ContextDev\Web\WebAnswersParams\TimeoutOpts;
use ContextDev\Web\WebAnswersParams\Zdr;

/**
 * Ask anything and get a researched answer in the exact JSON shape you want, with sources. Draws on the live web, 1 billion people, and 100 million companies.
 *
 * @see ContextDev\Services\WebService::answers()
 *
 * @phpstan-import-type ControlsShape from \ContextDev\Web\WebAnswersParams\Controls
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebAnswersParams\TimeoutOpts
 *
 * @phpstan-type WebAnswersParamsShape = array{
 *   task: string,
 *   controls?: null|Controls|ControlsShape,
 *   jsonFormat?: array<string,mixed>|null,
 *   mode?: null|Mode|value-of<Mode>,
 *   policies?: list<string>|null,
 *   tags?: list<string>|null,
 *   timeoutOpts?: null|TimeoutOpts|TimeoutOptsShape,
 *   zdr?: null|Zdr|value-of<Zdr>,
 * }
 */
final class WebAnswersParams implements BaseModel
{
    /** @use SdkModel<WebAnswersParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * What to research, in plain language, up to 2000 characters. Add domains or URLs to focus the research.
     */
    #[Required]
    public string $task;

    /**
     * Choose which sites the research can use.
     */
    #[Optional]
    public ?Controls $controls;

    /**
     * Example of the answer you want back, not a JSON Schema. Values that can't be found come back as `null`. Up to 8 levels deep, 500 values, and 16,000 characters. Defaults to `{ "result": "" }`.
     *
     * @var array<string,mixed>|null $jsonFormat
     */
    #[Optional('json_format', map: 'mixed')]
    public ?array $jsonFormat;

    /**
     * `fast` (10 credits) answers quickly, in up to 30 seconds. `ultra` (100 credits, the default) reads more sources for deeper research, in up to 50 seconds.
     *
     * @var value-of<Mode>|null $mode
     */
    #[Optional(enum: Mode::class)]
    public ?string $mode;

    /**
     * IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * How long to wait, and what to return when time runs out.
     */
    #[Optional]
    public ?TimeoutOpts $timeoutOpts;

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @var value-of<Zdr>|null $zdr
     */
    #[Optional(enum: Zdr::class)]
    public ?string $zdr;

    /**
     * `new WebAnswersParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebAnswersParams::with(task: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebAnswersParams)->withTask(...)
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
     * @param Controls|ControlsShape|null $controls
     * @param array<string,mixed>|null $jsonFormat
     * @param Mode|value-of<Mode>|null $mode
     * @param list<string>|null $policies
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     * @param Zdr|value-of<Zdr>|null $zdr
     */
    public static function with(
        string $task,
        Controls|array|null $controls = null,
        ?array $jsonFormat = null,
        Mode|string|null $mode = null,
        ?array $policies = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
    ): self {
        $self = new self;

        $self['task'] = $task;

        null !== $controls && $self['controls'] = $controls;
        null !== $jsonFormat && $self['jsonFormat'] = $jsonFormat;
        null !== $mode && $self['mode'] = $mode;
        null !== $policies && $self['policies'] = $policies;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;
        null !== $zdr && $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * What to research, in plain language, up to 2000 characters. Add domains or URLs to focus the research.
     */
    public function withTask(string $task): self
    {
        $self = clone $this;
        $self['task'] = $task;

        return $self;
    }

    /**
     * Choose which sites the research can use.
     *
     * @param Controls|ControlsShape $controls
     */
    public function withControls(Controls|array $controls): self
    {
        $self = clone $this;
        $self['controls'] = $controls;

        return $self;
    }

    /**
     * Example of the answer you want back, not a JSON Schema. Values that can't be found come back as `null`. Up to 8 levels deep, 500 values, and 16,000 characters. Defaults to `{ "result": "" }`.
     *
     * @param array<string,mixed> $jsonFormat
     */
    public function withJsonFormat(array $jsonFormat): self
    {
        $self = clone $this;
        $self['jsonFormat'] = $jsonFormat;

        return $self;
    }

    /**
     * `fast` (10 credits) answers quickly, in up to 30 seconds. `ultra` (100 credits, the default) reads more sources for deeper research, in up to 50 seconds.
     *
     * @param Mode|value-of<Mode> $mode
     */
    public function withMode(Mode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }

    /**
     * IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @param list<string> $policies
     */
    public function withPolicies(array $policies): self
    {
        $self = clone $this;
        $self['policies'] = $policies;

        return $self;
    }

    /**
     * Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     *
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * How long to wait, and what to return when time runs out.
     *
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts
     */
    public function withTimeoutOpts(TimeoutOpts|array $timeoutOpts): self
    {
        $self = clone $this;
        $self['timeoutOpts'] = $timeoutOpts;

        return $self;
    }

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @param Zdr|value-of<Zdr> $zdr
     */
    public function withZdr(Zdr|string $zdr): self
    {
        $self = clone $this;
        $self['zdr'] = $zdr;

        return $self;
    }
}
