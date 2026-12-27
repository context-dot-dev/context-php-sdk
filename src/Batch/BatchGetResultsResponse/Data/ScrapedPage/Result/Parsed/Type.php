<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Parsed;

/**
 * Prebuilt parser that ran, or `custom` for custom rules or when `parse` was not requested.
 */
enum Type: string
{
    case CUSTOM = 'custom';

    case GOOGLE_MAPS = 'google-maps';

    case GOOGLE_MAPS_REVIEWS = 'google-maps-reviews';

    case GOOGLE_PLAY = 'google-play';

    case GOOGLE_PLAY_REVIEWS = 'google-play-reviews';

    case APP_STORE = 'app-store';

    case APP_STORE_REVIEWS = 'app-store-reviews';

    case G2_REVIEWS = 'g2-reviews';

    case INSTAGRAM_PROFILE = 'instagram-profile';

    case INSTAGRAM_POST = 'instagram-post';

    case INSTAGRAM_FEED = 'instagram-feed';

    case TIKTOK_PROFILE = 'tiktok-profile';

    case TIKTOK_VIDEO = 'tiktok-video';

    case TIKTOK_FEED = 'tiktok-feed';

    case TIKTOK_COMMENTS = 'tiktok-comments';

    case TIKTOK_FOLLOWERS = 'tiktok-followers';

    case TIKTOK_FOLLOWING = 'tiktok-following';

    case TIKTOK_USER_SEARCH = 'tiktok-user-search';

    case REDDIT_POST = 'reddit-post';

    case REDDIT_SEARCH = 'reddit-search';

    case REDDIT_SUBREDDIT = 'reddit-subreddit';

    case REDDIT_USER = 'reddit-user';

    case YELP_SEARCH = 'yelp-search';

    case YELP_REVIEWS = 'yelp-reviews';

    case TRIPADVISOR_REVIEWS = 'tripadvisor-reviews';

    case AMAZON_SEARCH = 'amazon-search';

    case AMAZON_PRODUCT = 'amazon-product';

    case AMAZON_PRICING = 'amazon-pricing';

    case AMAZON_BESTSELLERS = 'amazon-bestsellers';

    case AMAZON_SELLER = 'amazon-seller';

    case AMAZON_REVIEWS = 'amazon-reviews';

    case POSHMARK_LISTING = 'poshmark-listing';

    case POSHMARK_SEARCH = 'poshmark-search';

    case SHOPGOODWILL_ITEM = 'shopgoodwill-item';

    case SHOPGOODWILL_SEARCH = 'shopgoodwill-search';

    case GOAT_PRODUCT = 'goat-product';

    case GOAT_SEARCH = 'goat-search';

    case STOCKX_PRODUCT = 'stockx-product';

    case STOCKX_SEARCH = 'stockx-search';

    case FARFETCH_PRODUCT = 'farfetch-product';

    case FARFETCH_SEARCH = 'farfetch-search';

    case EBAY_LISTING = 'ebay-listing';

    case EBAY_SEARCH = 'ebay-search';

    case EMAILS = 'emails';

    case PHONE_NUMBERS = 'phone-numbers';

    case LINKS = 'links';
}
