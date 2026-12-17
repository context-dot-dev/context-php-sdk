<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result;

use ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\ActionsApplied\Status;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type ActionsAppliedShape = array{
 *   instruction: string,
 *   status: Status|value-of<Status>,
 *   completionEvidence?: string|null,
 *   durationMs?: float|null,
 *   error?: string|null,
 *   method?: string|null,
 *   targetDescription?: string|null,
 * }
 */
final class ActionsApplied implements BaseModel
{
    /** @use SdkModel<ActionsAppliedShape> */
    use SdkModel;

    #[Required]
    public string $instruction;

    /**
     * `applied` when the result was confirmed on the page, `failed` when it wasn't, and `skipped` when the action never ran.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * What on the page confirmed the action worked.
     */
    #[Optional]
    public ?string $completionEvidence;

    #[Optional]
    public ?float $durationMs;

    #[Optional]
    public ?string $error;

    #[Optional]
    public ?string $method;

    #[Optional]
    public ?string $targetDescription;

    /**
     * `new ActionsApplied()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ActionsApplied::with(instruction: ..., status: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ActionsApplied)->withInstruction(...)->withStatus(...)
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
     * @param Status|value-of<Status> $status
     */
    public static function with(
        string $instruction,
        Status|string $status,
        ?string $completionEvidence = null,
        ?float $durationMs = null,
        ?string $error = null,
        ?string $method = null,
        ?string $targetDescription = null,
    ): self {
        $self = new self;

        $self['instruction'] = $instruction;
        $self['status'] = $status;

        null !== $completionEvidence && $self['completionEvidence'] = $completionEvidence;
        null !== $durationMs && $self['durationMs'] = $durationMs;
        null !== $error && $self['error'] = $error;
        null !== $method && $self['method'] = $method;
        null !== $targetDescription && $self['targetDescription'] = $targetDescription;

        return $self;
    }

    public function withInstruction(string $instruction): self
    {
        $self = clone $this;
        $self['instruction'] = $instruction;

        return $self;
    }

    /**
     * `applied` when the result was confirmed on the page, `failed` when it wasn't, and `skipped` when the action never ran.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * What on the page confirmed the action worked.
     */
    public function withCompletionEvidence(string $completionEvidence): self
    {
        $self = clone $this;
        $self['completionEvidence'] = $completionEvidence;

        return $self;
    }

    public function withDurationMs(float $durationMs): self
    {
        $self = clone $this;
        $self['durationMs'] = $durationMs;

        return $self;
    }

    public function withError(string $error): self
    {
        $self = clone $this;
        $self['error'] = $error;

        return $self;
    }

    public function withMethod(string $method): self
    {
        $self = clone $this;
        $self['method'] = $method;

        return $self;
    }

    public function withTargetDescription(string $targetDescription): self
    {
        $self = clone $this;
        $self['targetDescription'] = $targetDescription;

        return $self;
    }
}
