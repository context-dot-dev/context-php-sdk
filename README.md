# [![Context.dev PHP SDK](https://raw.githubusercontent.com/context-dot-dev/context-php-sdk/main/assets/context-dev-php-sdk.png)](https://www.context.dev/)

<p>
  <a href="https://link.context.dev/xgh"><picture>
    <source media="(max-width: 500px)" srcset="https://shieldcn.dev/badge/Follow_us_on_X-000000.svg?size=xs&amp;fontSize=9.25&amp;font=roboto&amp;padX=3&amp;iconSize=9&amp;gap=2&amp;logoColor=fff&amp;logo=x">
    <img alt="Follow us on X" src="https://shieldcn.dev/badge/Follow_us_on_X-000000.svg?size=xs&amp;logoColor=fff&amp;logo=x">
  </picture></a>
  <a href="https://link.context.dev/linkedingh"><picture>
    <source media="(max-width: 500px)" srcset="https://shieldcn.dev/badge/Follow_us_on_LinkedIn-0A66C2.svg?size=xs&amp;fontSize=9.25&amp;font=roboto&amp;padX=3&amp;iconSize=9&amp;gap=2&amp;logoColor=fff&amp;logo=ri:FaLinkedin">
    <img alt="Follow us on LinkedIn" src="https://shieldcn.dev/badge/Follow_us_on_LinkedIn-0A66C2.svg?size=xs&amp;logoColor=fff&amp;logo=ri:FaLinkedin">
  </picture></a>
  <a href="https://link.context.dev/contextgh"><picture>
    <source media="(max-width: 500px)" srcset="https://shieldcn.dev/badge/Go_to_Context.dev-2563EB.svg?size=xs&amp;fontSize=9.25&amp;font=roboto&amp;padX=3&amp;iconSize=9&amp;gap=2&amp;logoColor=fff&amp;logo=data:image/svg%2Bxml;base64%2CPHN2ZyB2aWV3Qm94PSIwIDAgNzcyLjMyIDUzMS4yIj48cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0yODcuNTYsMEg3NDUuMjZBMjcuMDYsMjcuMDYsMCwwLDEsNzcyLjMyLDI3LjA2VjQ4NC43N0EyNy4wNiwyNy4wNiwwLDAsMSw3NDUuMjYsNTExLjgzSDI4NC41MUEyNC4wMSwyNC4wMSwwLDAsMSwyNjAuNSw0ODcuODJWMjcuMDZBMjcuMDYsMjcuMDYsMCwwLDEsMjg3LjU2LDBaTTI2MC41LDM1OC4yOGExNTMuNTUsMTUzLjU1LDAsMSwwLDMwNy4xLDBhMTUzLjU1LDE1My41NSwwLDEsMCwtMzA3LjEsMFoiLz48Y2lyY2xlIGN4PSIxNTMuNTUiIGN5PSIzNzcuNjQiIHI9IjE1My41NSIvPjwvc3ZnPg%3D%3D">
    <img alt="Go to Context.dev" src="https://shieldcn.dev/badge/Go_to_Context.dev-2563EB.svg?size=xs&amp;logoColor=fff&amp;logo=data:image/svg%2Bxml;base64%2CPHN2ZyB2aWV3Qm94PSIwIDAgNzcyLjMyIDUzMS4yIj48cGF0aCBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0yODcuNTYsMEg3NDUuMjZBMjcuMDYsMjcuMDYsMCwwLDEsNzcyLjMyLDI3LjA2VjQ4NC43N0EyNy4wNiwyNy4wNiwwLDAsMSw3NDUuMjYsNTExLjgzSDI4NC41MUEyNC4wMSwyNC4wMSwwLDAsMSwyNjAuNSw0ODcuODJWMjcuMDZBMjcuMDYsMjcuMDYsMCwwLDEsMjg3LjU2LDBaTTI2MC41LDM1OC4yOGExNTMuNTUsMTUzLjU1LDAsMSwwLDMwNy4xLDBhMTUzLjU1LDE1My41NSwwLDEsMCwtMzA3LjEsMFoiLz48Y2lyY2xlIGN4PSIxNTMuNTUiIGN5PSIzNzcuNjQiIHI9IjE1My41NSIvPjwvc3ZnPg%3D%3D">
  </picture></a>
</p>

Context.dev lets AI agents search the live web, read pages as Markdown, and get answers with sources. Every web page scrape includes JavaScript rendering, stealth mode, and automatic proxy selection at no extra charge. Context.dev reports a [99.96% scrape success rate](https://www.context.dev/).

This is the official PHP SDK. Use it to scrape a single page, map a site, look up brand assets, monitor changes, or crawl and scrape pages in batches.

## Installation

With PHP 8.1 or later and Composer, run this command in your project directory.

```sh
composer require "context-dev/context-dev-php:^2.65" guzzlehttp/guzzle
```

## Usage

You can try Scrape and Search without an API key. These requests are free and rate limited. For the other examples, [get an API key](https://www.context.dev/dashboard/api-keys) and set `CONTEXT_DEV_API_KEY` on your server. The SDK reads it automatically.

Save any example as `example.php` next to the `vendor` directory and run `php example.php`. Guzzle provides the HTTP client and message factories. If your project already provides a PSR-18 client and PSR-17 factories, you can omit `guzzlehttp/guzzle` from the install command.

Use named arguments for optional parameters. Nested options accept associative arrays or typed SDK objects.

### Scrape

[Read a page](https://docs.context.dev/api-reference/web-scraping/scrape) as Markdown. Replace `https://example.com` with the URL you want to read.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$page = $client->web->scrape(
    url: 'https://example.com',
    formats: ['markdown' => true],
);

if (!$page->markdown->success) {
    throw new RuntimeException($page->markdown->message ?? 'Markdown unavailable');
}
echo $page->markdown->data, PHP_EOL;
```

`$page->url` is the final URL after redirects. Each requested format has its own `success` flag. If `$page->isPartial` is true, check each format’s `errorCode` and `message` before using its data.

<details>
<summary>Typed value objects, HTTP headers, and exceptions</summary>

Use `Formats::with(markdown: true)` for a typed value object. Builder methods such as `$formats->withHTML(true)` return a new object. The `raw` service accepts a parameter array and gives you a PSR-7 response. Call `parse()` for the typed result.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;
use ContextDev\Core\Exceptions\APIConnectionException;
use ContextDev\Core\Exceptions\APIStatusException;
use ContextDev\Web\WebScrapeParams\Formats;

$client = new Client();

try {
    $response = $client->web->raw->scrape(
        params: [
            'url' => 'https://example.com',
            'formats' => Formats::with(markdown: true),
        ],
        requestOptions: ['timeout' => 30, 'maxRetries' => 0],
    );
    $page = $response->parse();
    if (!$page->markdown->success) {
        throw new RuntimeException($page->markdown->message ?? 'Markdown unavailable');
    }
    echo $response->getHeaderLine('X-Request-Id'), PHP_EOL;
    echo $page->markdown->data, PHP_EOL;
} catch (APIStatusException $error) {
    error_log("HTTP {$error->status}");
    throw $error;
} catch (APIConnectionException $error) {
    error_log('Could not reach Context.dev');
    throw $error;
}
```

Timeouts use seconds. The defaults are 120 seconds and two retries for transient failures. Pass `requestOptions` to `new Client()` for all calls or to the method for one request. Catch `ContextDev\Core\Exceptions\RateLimitException` before `APIStatusException` to handle HTTP 429 separately.

</details>

### Search

[Search the web](https://docs.context.dev/api-reference/web-scraping/search) for up to three pages on MDN. Without a key, you can request up to 10 web results.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$search = $client->search(
    query: 'MDN AbortController',
    index: ['id' => 'web', 'includeDomains' => ['developer.mozilla.org']],
    limit: 3,
);

foreach ($search->results as $result) {
    echo $result->title, ' ', $result->url, PHP_EOL;
}
```

Results are ranked by relevance. To verify a claim, pass `$result->url` to [Scrape](#scrape) and read the supporting passage.

### Map

[Discover URLs](https://docs.context.dev/api-reference/web-scraping/map) on one domain. Use `maxLinks` to limit the number of links returned.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$site = $client->web->mapUrls(domain: 'docs.context.dev', maxLinks: 10);
if ($site->partial ?? false) {
    echo 'The map is incomplete.', PHP_EOL;
}
foreach ($site->urls as $link) {
    echo $link->url, ' ', $link->title ?? '', PHP_EOL;
}
```

Page titles can be missing. To read selected URLs, pass them to [Batch scrape](#batch-scrape).

### Answer

[Research a question](https://docs.context.dev/api-reference/web-extraction/answers) across sources. Give `jsonFormat` an example of the output you want.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$answer = $client->web->answers(
    task: 'Which PHP versions does the Context.dev SDK support? Use docs.context.dev.',
    jsonFormat: ['minimum_php_version' => ''],
    mode: 'fast',
);

if ($answer->partial ?? false) {
    echo 'The answer is incomplete.', PHP_EOL;
}
print_r([$answer->jsonContent, $answer->sources]);
```

Missing values can be `null`. Check the listed sources before citing a specific claim.

### Brand

[Look up a company](https://docs.context.dev/api-reference/brand-intelligence/brand) by domain to get its name, logos, and colors.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$response = $client->request(
    method: 'post',
    path: 'brand',
    body: ['type' => 'by_domain', 'domain' => 'stripe.com'],
);
$result = json_decode((string) $response->getBody(), true, flags: JSON_THROW_ON_ERROR);

if ($result['partial'] ?? false) {
    echo 'Some brand fields may be missing.', PHP_EOL;
}
$brand = $result['brand'];
print_r([$brand['name'], $brand['logos'], $brand['colors']]);
```

The [PHP SDK guide](https://docs.context.dev/sdks/php) uses `request()` for single-identifier lookups. For a company name, use `['type' => 'by_name', 'name' => 'Stripe']` as the body.

### Monitor

[Watch a page](https://docs.context.dev/api-reference/monitors/create) for changes. **Running this example starts a recurring daily check that can consume credits.** The first run records a baseline.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$monitor = $client->monitors->create(
    name: 'Context.dev pricing',
    target: ['type' => 'page', 'url' => 'https://www.context.dev/pricing'],
    schedule: ['type' => 'interval', 'frequency' => 1, 'unit' => 'days'],
);
echo $monitor->id, ' ', $monitor->status, PHP_EOL;
```

Save `$monitor->id`. Read changes with `$client->monitors->listChanges($monitor->id)` or pause checks with `$client->monitors->update($monitor->id, status: 'paused')`.

### Batch crawl

Start with one URL and [follow links in the background](https://docs.context.dev/api-reference/batches/submit). This example fetches up to five pages, at most one link away from the starting page.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$batch = $client->batch->submit(input: [
    'mode' => 'crawl',
    'data' => [
        'source' => [
            'type' => 'start_url',
            'url' => 'https://docs.context.dev',
            'controls' => ['maxURLs' => 5, 'maxDepth' => 1],
        ],
        'formats' => ['markdown' => true],
    ],
]);
echo $batch->id, ' ', $batch->status, PHP_EOL;
```

`maxURLs` sets the page budget. Context.dev reserves credits for that many pages and refunds unused credits. Save `$batch->id` to [check progress and read results](https://docs.context.dev/batches/results.md#check-status).

### Batch scrape

[Queue a list of known URLs](https://docs.context.dev/api-reference/batches/submit). The batch processes only the pages you supply.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ContextDev\Client;

$client = new Client();
$batch = $client->batch->submit(input: [
    'mode' => 'scrape',
    'data' => [
        'urls' => [['url' => 'https://example.com'], ['url' => 'https://example.org']],
        'formats' => ['markdown' => true],
    ],
]);
echo $batch->id, ' ', $batch->status, PHP_EOL;
```

For either batch mode, check `$client->batch->retrieve($batch->id)`. When `status` is `completed`, call `$client->batch->getResults($batch->id)`. Read `data` for individual results and pass `nextCursor` as `cursor` to fetch the next page.

---

[MIT License](https://github.com/context-dot-dev/context-php-sdk/blob/main/LICENSE)
