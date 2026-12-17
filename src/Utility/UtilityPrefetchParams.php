<?php

declare(strict_types=1);

namespace ContextDev\Utility;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Utility\UtilityPrefetchParams\Identifier\UtilityPrefetchDomainIdentifier;
use ContextDev\Utility\UtilityPrefetchParams\Identifier\UtilityPrefetchEmailIdentifier;
use ContextDev\Utility\UtilityPrefetchParams\TimeoutOpts;
use ContextDev\Utility\UtilityPrefetchParams\Type;

/**
 * Warm up a brand before you need it. Send a domain or work email, and the next lookup returns faster.
 *
 * @see ContextDev\Services\UtilityService::prefetch()
 *
 * @phpstan-import-type IdentifierVariants from \ContextDev\Utility\UtilityPrefetchParams\Identifier
 * @phpstan-import-type IdentifierShape from \ContextDev\Utility\UtilityPrefetchParams\Identifier
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Utility\UtilityPrefetchParams\TimeoutOpts
 *
 * @phpstan-type UtilityPrefetchParamsShape = array{
 *   identifier: IdentifierShape,
 *   type: Type|value-of<Type>,
 *   policies?: list<string>|null,
 *   tags?: list<string>|null,
 *   timeoutOpts?: null|TimeoutOpts|TimeoutOptsShape,
 * }
 */
final class UtilityPrefetchParams implements BaseModel
{
    /** @use SdkModel<UtilityPrefetchParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Domain or work email to prefetch. Provide exactly one.
     *
     * @var IdentifierVariants $identifier
     */
    #[Required]
    public UtilityPrefetchDomainIdentifier|UtilityPrefetchEmailIdentifier $identifier;

    /**
     * What to prefetch. `brand` covers everything `POST /brand` returns; `styleguide` covers only the styleguide.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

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
     * Time limit for the request. It fails with 408 when time runs out.
     */
    #[Optional]
    public ?TimeoutOpts $timeoutOpts;

    /**
     * `new UtilityPrefetchParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UtilityPrefetchParams::with(identifier: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UtilityPrefetchParams)->withIdentifier(...)->withType(...)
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
     * @param IdentifierShape $identifier
     * @param Type|value-of<Type> $type
     * @param list<string>|null $policies
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     */
    public static function with(
        UtilityPrefetchDomainIdentifier|array|UtilityPrefetchEmailIdentifier $identifier,
        Type|string $type,
        ?array $policies = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
    ): self {
        $self = new self;

        $self['identifier'] = $identifier;
        $self['type'] = $type;

        null !== $policies && $self['policies'] = $policies;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;

        return $self;
    }

    /**
     * Domain or work email to prefetch. Provide exactly one.
     *
     * @param IdentifierShape $identifier
     */
    public function withIdentifier(
        UtilityPrefetchDomainIdentifier|array|UtilityPrefetchEmailIdentifier $identifier,
    ): self {
        $self = clone $this;
        $self['identifier'] = $identifier;

        return $self;
    }

    /**
     * What to prefetch. `brand` covers everything `POST /brand` returns; `styleguide` covers only the styleguide.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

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
     * Time limit for the request. It fails with 408 when time runs out.
     *
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts
     */
    public function withTimeoutOpts(TimeoutOpts|array $timeoutOpts): self
    {
        $self = clone $this;
        $self['timeoutOpts'] = $timeoutOpts;

        return $self;
    }
}
