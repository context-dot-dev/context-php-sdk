<?php

declare(strict_types=1);

namespace ContextDev\Industry\IndustryGetSicResponse;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Industry\IndustryGetSicResponse\Code\Confidence;

/**
 * @phpstan-type CodeShape = array{
 *   code: string,
 *   confidence: Confidence|value-of<Confidence>,
 *   name: string,
 *   majorGroup?: string|null,
 *   majorGroupName?: string|null,
 *   office?: string|null,
 * }
 */
final class Code implements BaseModel
{
    /** @use SdkModel<CodeShape> */
    use SdkModel;

    /**
     * Four-digit SIC code.
     */
    #[Required]
    public string $code;

    /**
     * How well this code fits the company.
     *
     * @var value-of<Confidence> $confidence
     */
    #[Required(enum: Confidence::class)]
    public string $confidence;

    /**
     * Title of the SIC code.
     */
    #[Required]
    public string $name;

    /**
     * Two-digit major group, from the first two digits of the code. Only with `original_sic`.
     */
    #[Optional]
    public ?string $majorGroup;

    /**
     * Name of the major group. Only with `original_sic`.
     */
    #[Optional]
    public ?string $majorGroupName;

    /**
     * SEC office that reviews filings under this code. Only with `latest_sec`.
     */
    #[Optional]
    public ?string $office;

    /**
     * `new Code()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Code::with(code: ..., confidence: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Code)->withCode(...)->withConfidence(...)->withName(...)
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
     * @param Confidence|value-of<Confidence> $confidence
     */
    public static function with(
        string $code,
        Confidence|string $confidence,
        string $name,
        ?string $majorGroup = null,
        ?string $majorGroupName = null,
        ?string $office = null,
    ): self {
        $self = new self;

        $self['code'] = $code;
        $self['confidence'] = $confidence;
        $self['name'] = $name;

        null !== $majorGroup && $self['majorGroup'] = $majorGroup;
        null !== $majorGroupName && $self['majorGroupName'] = $majorGroupName;
        null !== $office && $self['office'] = $office;

        return $self;
    }

    /**
     * Four-digit SIC code.
     */
    public function withCode(string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    /**
     * How well this code fits the company.
     *
     * @param Confidence|value-of<Confidence> $confidence
     */
    public function withConfidence(Confidence|string $confidence): self
    {
        $self = clone $this;
        $self['confidence'] = $confidence;

        return $self;
    }

    /**
     * Title of the SIC code.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Two-digit major group, from the first two digits of the code. Only with `original_sic`.
     */
    public function withMajorGroup(string $majorGroup): self
    {
        $self = clone $this;
        $self['majorGroup'] = $majorGroup;

        return $self;
    }

    /**
     * Name of the major group. Only with `original_sic`.
     */
    public function withMajorGroupName(string $majorGroupName): self
    {
        $self = clone $this;
        $self['majorGroupName'] = $majorGroupName;

        return $self;
    }

    /**
     * SEC office that reviews filings under this code. Only with `latest_sec`.
     */
    public function withOffice(string $office): self
    {
        $self = clone $this;
        $self['office'] = $office;

        return $self;
    }
}
