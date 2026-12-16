<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Brand\BrandLookupResponse\Brand\Font\Face;
use ContextDev\Brand\BrandLookupResponse\Brand\Font\Source;
use ContextDev\Brand\BrandLookupResponse\Brand\Font\UsedFor;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type FaceShape from \ContextDev\Brand\BrandLookupResponse\Brand\Font\Face
 *
 * @phpstan-type FontShape = array{
 *   faces: list<Face|FaceShape>,
 *   family: string,
 *   source: null|Source|value-of<Source>,
 *   usedFor: list<UsedFor|value-of<UsedFor>>,
 * }
 */
final class Font implements BaseModel
{
    /** @use SdkModel<FontShape> */
    use SdkModel;

    /**
     * Font files, ready for `@font-face`.
     *
     * @var list<Face> $faces
     */
    #[Required(list: Face::class)]
    public array $faces;

    /**
     * Font family name, as it appears in `font_family`.
     */
    #[Required]
    public string $family;

    /**
     * `google` for Google Fonts, `custom` for any other font file. `null` when the font has no file, such as a system font.
     *
     * @var value-of<Source>|null $source
     */
    #[Required(enum: Source::class)]
    public ?string $source;

    /**
     * Where the website uses the font.
     *
     * @var list<value-of<UsedFor>> $usedFor
     */
    #[Required('used_for', list: UsedFor::class)]
    public array $usedFor;

    /**
     * `new Font()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Font::with(faces: ..., family: ..., source: ..., usedFor: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Font)->withFaces(...)->withFamily(...)->withSource(...)->withUsedFor(...)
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
     * @param list<Face|FaceShape> $faces
     * @param Source|value-of<Source>|null $source
     * @param list<UsedFor|value-of<UsedFor>> $usedFor
     */
    public static function with(
        array $faces,
        string $family,
        Source|string|null $source,
        array $usedFor
    ): self {
        $self = new self;

        $self['faces'] = $faces;
        $self['family'] = $family;
        $self['source'] = $source;
        $self['usedFor'] = $usedFor;

        return $self;
    }

    /**
     * Font files, ready for `@font-face`.
     *
     * @param list<Face|FaceShape> $faces
     */
    public function withFaces(array $faces): self
    {
        $self = clone $this;
        $self['faces'] = $faces;

        return $self;
    }

    /**
     * Font family name, as it appears in `font_family`.
     */
    public function withFamily(string $family): self
    {
        $self = clone $this;
        $self['family'] = $family;

        return $self;
    }

    /**
     * `google` for Google Fonts, `custom` for any other font file. `null` when the font has no file, such as a system font.
     *
     * @param Source|value-of<Source>|null $source
     */
    public function withSource(Source|string|null $source): self
    {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }

    /**
     * Where the website uses the font.
     *
     * @param list<UsedFor|value-of<UsedFor>> $usedFor
     */
    public function withUsedFor(array $usedFor): self
    {
        $self = clone $this;
        $self['usedFor'] = $usedFor;

        return $self;
    }
}
