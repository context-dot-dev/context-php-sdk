<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Social profile URLs by platform. Only platforms the brand is on are present.
 *
 * @phpstan-type SocialsShape = array{
 *   appstore?: string|null,
 *   behance?: string|null,
 *   crunchbase?: string|null,
 *   discord?: string|null,
 *   dribbble?: string|null,
 *   facebook?: string|null,
 *   flickr?: string|null,
 *   giphy?: string|null,
 *   github?: string|null,
 *   imdb?: string|null,
 *   instagram?: string|null,
 *   line?: string|null,
 *   linkedin?: string|null,
 *   medium?: string|null,
 *   pinterest?: string|null,
 *   playstore?: string|null,
 *   producthunt?: string|null,
 *   reddit?: string|null,
 *   snapchat?: string|null,
 *   soundcloud?: string|null,
 *   spotify?: string|null,
 *   telegram?: string|null,
 *   tiktok?: string|null,
 *   tripadvisor?: string|null,
 *   tumblr?: string|null,
 *   twitch?: string|null,
 *   vimeo?: string|null,
 *   whatsapp?: string|null,
 *   x?: string|null,
 *   yelp?: string|null,
 *   youtube?: string|null,
 * }
 */
final class Socials implements BaseModel
{
    /** @use SdkModel<SocialsShape> */
    use SdkModel;

    #[Optional]
    public ?string $appstore;

    #[Optional]
    public ?string $behance;

    #[Optional]
    public ?string $crunchbase;

    #[Optional]
    public ?string $discord;

    #[Optional]
    public ?string $dribbble;

    #[Optional]
    public ?string $facebook;

    #[Optional]
    public ?string $flickr;

    #[Optional]
    public ?string $giphy;

    #[Optional]
    public ?string $github;

    #[Optional]
    public ?string $imdb;

    #[Optional]
    public ?string $instagram;

    #[Optional]
    public ?string $line;

    #[Optional]
    public ?string $linkedin;

    #[Optional]
    public ?string $medium;

    #[Optional]
    public ?string $pinterest;

    #[Optional]
    public ?string $playstore;

    #[Optional]
    public ?string $producthunt;

    #[Optional]
    public ?string $reddit;

    #[Optional]
    public ?string $snapchat;

    #[Optional]
    public ?string $soundcloud;

    #[Optional]
    public ?string $spotify;

    #[Optional]
    public ?string $telegram;

    #[Optional]
    public ?string $tiktok;

    #[Optional]
    public ?string $tripadvisor;

    #[Optional]
    public ?string $tumblr;

    #[Optional]
    public ?string $twitch;

    #[Optional]
    public ?string $vimeo;

    #[Optional]
    public ?string $whatsapp;

    #[Optional]
    public ?string $x;

    #[Optional]
    public ?string $yelp;

    #[Optional]
    public ?string $youtube;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?string $appstore = null,
        ?string $behance = null,
        ?string $crunchbase = null,
        ?string $discord = null,
        ?string $dribbble = null,
        ?string $facebook = null,
        ?string $flickr = null,
        ?string $giphy = null,
        ?string $github = null,
        ?string $imdb = null,
        ?string $instagram = null,
        ?string $line = null,
        ?string $linkedin = null,
        ?string $medium = null,
        ?string $pinterest = null,
        ?string $playstore = null,
        ?string $producthunt = null,
        ?string $reddit = null,
        ?string $snapchat = null,
        ?string $soundcloud = null,
        ?string $spotify = null,
        ?string $telegram = null,
        ?string $tiktok = null,
        ?string $tripadvisor = null,
        ?string $tumblr = null,
        ?string $twitch = null,
        ?string $vimeo = null,
        ?string $whatsapp = null,
        ?string $x = null,
        ?string $yelp = null,
        ?string $youtube = null,
    ): self {
        $self = new self;

        null !== $appstore && $self['appstore'] = $appstore;
        null !== $behance && $self['behance'] = $behance;
        null !== $crunchbase && $self['crunchbase'] = $crunchbase;
        null !== $discord && $self['discord'] = $discord;
        null !== $dribbble && $self['dribbble'] = $dribbble;
        null !== $facebook && $self['facebook'] = $facebook;
        null !== $flickr && $self['flickr'] = $flickr;
        null !== $giphy && $self['giphy'] = $giphy;
        null !== $github && $self['github'] = $github;
        null !== $imdb && $self['imdb'] = $imdb;
        null !== $instagram && $self['instagram'] = $instagram;
        null !== $line && $self['line'] = $line;
        null !== $linkedin && $self['linkedin'] = $linkedin;
        null !== $medium && $self['medium'] = $medium;
        null !== $pinterest && $self['pinterest'] = $pinterest;
        null !== $playstore && $self['playstore'] = $playstore;
        null !== $producthunt && $self['producthunt'] = $producthunt;
        null !== $reddit && $self['reddit'] = $reddit;
        null !== $snapchat && $self['snapchat'] = $snapchat;
        null !== $soundcloud && $self['soundcloud'] = $soundcloud;
        null !== $spotify && $self['spotify'] = $spotify;
        null !== $telegram && $self['telegram'] = $telegram;
        null !== $tiktok && $self['tiktok'] = $tiktok;
        null !== $tripadvisor && $self['tripadvisor'] = $tripadvisor;
        null !== $tumblr && $self['tumblr'] = $tumblr;
        null !== $twitch && $self['twitch'] = $twitch;
        null !== $vimeo && $self['vimeo'] = $vimeo;
        null !== $whatsapp && $self['whatsapp'] = $whatsapp;
        null !== $x && $self['x'] = $x;
        null !== $yelp && $self['yelp'] = $yelp;
        null !== $youtube && $self['youtube'] = $youtube;

        return $self;
    }

    public function withAppstore(string $appstore): self
    {
        $self = clone $this;
        $self['appstore'] = $appstore;

        return $self;
    }

    public function withBehance(string $behance): self
    {
        $self = clone $this;
        $self['behance'] = $behance;

        return $self;
    }

    public function withCrunchbase(string $crunchbase): self
    {
        $self = clone $this;
        $self['crunchbase'] = $crunchbase;

        return $self;
    }

    public function withDiscord(string $discord): self
    {
        $self = clone $this;
        $self['discord'] = $discord;

        return $self;
    }

    public function withDribbble(string $dribbble): self
    {
        $self = clone $this;
        $self['dribbble'] = $dribbble;

        return $self;
    }

    public function withFacebook(string $facebook): self
    {
        $self = clone $this;
        $self['facebook'] = $facebook;

        return $self;
    }

    public function withFlickr(string $flickr): self
    {
        $self = clone $this;
        $self['flickr'] = $flickr;

        return $self;
    }

    public function withGiphy(string $giphy): self
    {
        $self = clone $this;
        $self['giphy'] = $giphy;

        return $self;
    }

    public function withGitHub(string $github): self
    {
        $self = clone $this;
        $self['github'] = $github;

        return $self;
    }

    public function withImdb(string $imdb): self
    {
        $self = clone $this;
        $self['imdb'] = $imdb;

        return $self;
    }

    public function withInstagram(string $instagram): self
    {
        $self = clone $this;
        $self['instagram'] = $instagram;

        return $self;
    }

    public function withLine(string $line): self
    {
        $self = clone $this;
        $self['line'] = $line;

        return $self;
    }

    public function withLinkedin(string $linkedin): self
    {
        $self = clone $this;
        $self['linkedin'] = $linkedin;

        return $self;
    }

    public function withMedium(string $medium): self
    {
        $self = clone $this;
        $self['medium'] = $medium;

        return $self;
    }

    public function withPinterest(string $pinterest): self
    {
        $self = clone $this;
        $self['pinterest'] = $pinterest;

        return $self;
    }

    public function withPlaystore(string $playstore): self
    {
        $self = clone $this;
        $self['playstore'] = $playstore;

        return $self;
    }

    public function withProducthunt(string $producthunt): self
    {
        $self = clone $this;
        $self['producthunt'] = $producthunt;

        return $self;
    }

    public function withReddit(string $reddit): self
    {
        $self = clone $this;
        $self['reddit'] = $reddit;

        return $self;
    }

    public function withSnapchat(string $snapchat): self
    {
        $self = clone $this;
        $self['snapchat'] = $snapchat;

        return $self;
    }

    public function withSoundcloud(string $soundcloud): self
    {
        $self = clone $this;
        $self['soundcloud'] = $soundcloud;

        return $self;
    }

    public function withSpotify(string $spotify): self
    {
        $self = clone $this;
        $self['spotify'] = $spotify;

        return $self;
    }

    public function withTelegram(string $telegram): self
    {
        $self = clone $this;
        $self['telegram'] = $telegram;

        return $self;
    }

    public function withTiktok(string $tiktok): self
    {
        $self = clone $this;
        $self['tiktok'] = $tiktok;

        return $self;
    }

    public function withTripadvisor(string $tripadvisor): self
    {
        $self = clone $this;
        $self['tripadvisor'] = $tripadvisor;

        return $self;
    }

    public function withTumblr(string $tumblr): self
    {
        $self = clone $this;
        $self['tumblr'] = $tumblr;

        return $self;
    }

    public function withTwitch(string $twitch): self
    {
        $self = clone $this;
        $self['twitch'] = $twitch;

        return $self;
    }

    public function withVimeo(string $vimeo): self
    {
        $self = clone $this;
        $self['vimeo'] = $vimeo;

        return $self;
    }

    public function withWhatsapp(string $whatsapp): self
    {
        $self = clone $this;
        $self['whatsapp'] = $whatsapp;

        return $self;
    }

    public function withX(string $x): self
    {
        $self = clone $this;
        $self['x'] = $x;

        return $self;
    }

    public function withYelp(string $yelp): self
    {
        $self = clone $this;
        $self['yelp'] = $yelp;

        return $self;
    }

    public function withYoutube(string $youtube): self
    {
        $self = clone $this;
        $self['youtube'] = $youtube;

        return $self;
    }
}
