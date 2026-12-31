# Changelog

## [2.72.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.71.2...v2.72.0) (2026-12-31)


### Features

* **scrape:** add opt-in Amazon product ad retries and a search keyword ([#5138](https://github.com/context-dot-dev/context-php-sdk/issues/5138)) ([83a1fd7](https://github.com/context-dot-dev/context-php-sdk/commit/83a1fd7dd8140eafad112160078527993d6eebe3))

## [2.71.2](https://github.com/context-dot-dev/context-php-sdk/compare/v2.71.1...v2.71.2) (2026-12-29)


### Bug Fixes

* **amazon:** fetch product pages on Amazon's mobile path and keep ZIP retries localized ([#4926](https://github.com/context-dot-dev/context-php-sdk/issues/4926)) ([dc418b6](https://github.com/context-dot-dev/context-php-sdk/commit/dc418b6207ec3203de405a2a2b13ff2b00d35043))

## [2.71.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.71.0...v2.71.1) (2026-12-28)


### Bug Fixes

* **scrape:** report ShopGoodwill shipping quoted at checkout as null ([8574cea](https://github.com/context-dot-dev/context-php-sdk/commit/8574cea03a54bae638eff61b43aa0997c9b441ab))


### Refactors

* **scrape:** reuse positiveOrNull for ShopGoodwill shipping ([8574cea](https://github.com/context-dot-dev/context-php-sdk/commit/8574cea03a54bae638eff61b43aa0997c9b441ab))

## [2.71.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.70.0...v2.71.0) (2026-12-28)


### Features

* **scrape:** return and bill requested captures after failed actions ([#4862](https://github.com/context-dot-dev/context-php-sdk/issues/4862)) ([7d47f8b](https://github.com/context-dot-dev/context-php-sdk/commit/7d47f8bdc5b05cbc8361bcdf44d91a08a2e8ab14))


### Bug Fixes

* **crawler:** apply split bandwidth bounds only to parallel Dev releases ([2d8ff26](https://github.com/context-dot-dev/context-php-sdk/commit/2d8ff268ef6569e88ff256ebca04d957715894c3))


### Chores

* **crawler:** integrate playback state changes from main ([2d8ff26](https://github.com/context-dot-dev/context-php-sdk/commit/2d8ff268ef6569e88ff256ebca04d957715894c3))

## [2.70.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.69.0...v2.70.0) (2026-12-27)


### Features

* **scrape:** add farfetch-product and farfetch-search prebuilt parsers ([73af9f4](https://github.com/context-dot-dev/context-php-sdk/commit/73af9f4cdcb72a72aa8ba71511899c7cbb1eaaec))
* **scrape:** add goat-product and goat-search prebuilt parsers ([0706e2d](https://github.com/context-dot-dev/context-php-sdk/commit/0706e2d3995e2e3e655b17a5c237e460ca01a3a0))
* **scrape:** add poshmark-listing and poshmark-search prebuilt parsers ([62f1706](https://github.com/context-dot-dev/context-php-sdk/commit/62f17061dc422ca90b7e9cebc13db850d147d91e))
* **scrape:** add shopgoodwill-item and shopgoodwill-search prebuilt parsers ([0706e2d](https://github.com/context-dot-dev/context-php-sdk/commit/0706e2d3995e2e3e655b17a5c237e460ca01a3a0))
* **scrape:** add stockx-product and stockx-search prebuilt parsers ([73af9f4](https://github.com/context-dot-dev/context-php-sdk/commit/73af9f4cdcb72a72aa8ba71511899c7cbb1eaaec))
* **scrape:** add the eBay listing parser after the other marketplace parsers ([73af9f4](https://github.com/context-dot-dev/context-php-sdk/commit/73af9f4cdcb72a72aa8ba71511899c7cbb1eaaec))
* **scrape:** add the ebay-search parser for eBay result pages ([ec0f3d4](https://github.com/context-dot-dev/context-php-sdk/commit/ec0f3d456196ecf9ef4dbf7213dea98596a8da06))
* **scrape:** support amazon.co.jp in the Amazon search and product parsers ([#4823](https://github.com/context-dot-dev/context-php-sdk/issues/4823)) ([ff87bce](https://github.com/context-dot-dev/context-php-sdk/commit/ff87bce39495e6a443f319768c80e6ff90fd97a3))


### Refactors

* **crawler:** preserve external link admission across scheduler partitions ([ff87bce](https://github.com/context-dot-dev/context-php-sdk/commit/ff87bce39495e6a443f319768c80e6ff90fd97a3))
* **crawler:** retain scheduler limits with playback transitions ([ff87bce](https://github.com/context-dot-dev/context-php-sdk/commit/ff87bce39495e6a443f319768c80e6ff90fd97a3))
* **infra:** integrate the crawler external link changes ([ff87bce](https://github.com/context-dot-dev/context-php-sdk/commit/ff87bce39495e6a443f319768c80e6ff90fd97a3))
* **infra:** read scheduler runs from the selected workload ([ff87bce](https://github.com/context-dot-dev/context-php-sdk/commit/ff87bce39495e6a443f319768c80e6ff90fd97a3))

## [2.69.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.68.1...v2.69.0) (2026-12-25)


### Features

* **web-search:** return each result's publication date as published_at ([#4468](https://github.com/context-dot-dev/context-php-sdk/issues/4468)) ([07ac790](https://github.com/context-dot-dev/context-php-sdk/commit/07ac790eb6d6347950cdc03af47a1b78205f60dc))


### Documentation

* **scholar:** name the sources searched by abstract only ([#4031](https://github.com/context-dot-dev/context-php-sdk/issues/4031)) ([7434246](https://github.com/context-dot-dev/context-php-sdk/commit/743424679053b7d01979701f7814166002d9b6bc))

## [2.68.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.68.0...v2.68.1) (2026-12-23)


### Performance Improvements

* avoid coercing model properties twice during hydration ([#99](https://github.com/context-dot-dev/context-php-sdk/issues/99)) ([0afea08](https://github.com/context-dot-dev/context-php-sdk/commit/0afea089701dd79c5e484fcc5a72d2ddd3446271))

## [2.68.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.67.0...v2.68.0) (2026-12-23)


### Features

* **swarm:** distribute search results and reuse equivalent scrapes across agents ([#4245](https://github.com/context-dot-dev/context-php-sdk/issues/4245)) ([9df6b5b](https://github.com/context-dot-dev/context-php-sdk/commit/9df6b5b5a3c5acf6b3ff94282b497952552074aa))

## [2.67.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.66.1...v2.67.0) (2026-12-22)


### Features

* **api:** allow browser actions, login profiles and prefetch on PAYG ([#4349](https://github.com/context-dot-dev/context-php-sdk/issues/4349)) ([e6a402c](https://github.com/context-dot-dev/context-php-sdk/commit/e6a402c8c411bc7eb05cdd676c17746d148d9ce5))
* **batch:** add scraped_at to every batch result row ([#4388](https://github.com/context-dot-dev/context-php-sdk/issues/4388)) ([e6a402c](https://github.com/context-dot-dev/context-php-sdk/commit/e6a402c8c411bc7eb05cdd676c17746d148d9ce5))
* **scrape:** return supported keyless formats on opt-in mixed requests ([a6c11fe](https://github.com/context-dot-dev/context-php-sdk/commit/a6c11fe14f73eca834fd7a89322541e7adca1c00))


### Bug Fixes

* **api:** keep keyless guidance additive for existing error clients ([a6c11fe](https://github.com/context-dot-dev/context-php-sdk/commit/a6c11fe14f73eca834fd7a89322541e7adca1c00))
* **client:** honor non-retryable responses and preserve rate limit errors ([419763c](https://github.com/context-dot-dev/context-php-sdk/commit/419763c2553b3ef6dcfcedebbbb490a85e62331b))
* **client:** honor retry instructions and preserve rate limit errors ([333a4d0](https://github.com/context-dot-dev/context-php-sdk/commit/333a4d0adebb7c1183930da97c37c2c9296ac925))
* **client:** preserve retry limits across generated service calls ([e6490c9](https://github.com/context-dot-dev/context-php-sdk/commit/e6490c90884bc474846cc9ee27276a00e5b4188f))
* **keyless:** distinguish daily exhaustion from temporary 429s across the API and edge ([a6c11fe](https://github.com/context-dot-dev/context-php-sdk/commit/a6c11fe14f73eca834fd7a89322541e7adca1c00))


### Chores

* **crawler:** reconcile worker writes with shared Parquet rules ([e6a402c](https://github.com/context-dot-dev/context-php-sdk/commit/e6a402c8c411bc7eb05cdd676c17746d148d9ce5))
* **php:** sync production retry handling into SDK staging ([189143c](https://github.com/context-dot-dev/context-php-sdk/commit/189143c46a920c9126cb08f2cf12a6be58c8e2bb))


### Refactors

* preserve gateway errors and respect the retry delay budget ([90d5a39](https://github.com/context-dot-dev/context-php-sdk/commit/90d5a3977984b0b30c06ade1f2a8e6dc5a0d09f2))

## [2.66.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.66.0...v2.66.1) (2026-12-19)


### Documentation

* add Context.dev and social badges to the README ([4f03b22](https://github.com/context-dot-dev/context-php-sdk/commit/4f03b22267229f827af72f4f047efe9bac328471))
* center README badges and reorder social links ([29a242a](https://github.com/context-dot-dev/context-php-sdk/commit/29a242a98fa3d29da14225eb2550339ba517ae7c))
* fit all three README links on narrow mobile screens ([fc17886](https://github.com/context-dot-dev/context-php-sdk/commit/fc178865d2757cc56bf5644a648543578f4c3b02))

## [2.66.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.65.2...v2.66.0) (2026-12-19)


### Features

* **batch:** support S3 delivery and organization defaults ([3f86453](https://github.com/context-dot-dev/context-php-sdk/commit/3f8645307badbe9cfaa68fc2450023a2fd38af23))

## [2.65.2](https://github.com/context-dot-dev/context-php-sdk/compare/v2.65.1...v2.65.2) (2026-12-19)


### Documentation

* adopt the TypeScript README format and license the SDK under MIT ([3c963b3](https://github.com/context-dot-dev/context-php-sdk/commit/3c963b3a4fe26eda1e8a206690a9134a81fd3b69))
* direct security reports to security@context.dev ([1342c4a](https://github.com/context-dot-dev/context-php-sdk/commit/1342c4acc5bd5fdb58d0f2f38a3ff65fda98e7a1))
* show PHP value objects, PSR-7 responses and exceptions ([2a1c56a](https://github.com/context-dot-dev/context-php-sdk/commit/2a1c56a5322153d39cacfb1b977bca3bc537f16a))

## [2.65.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.65.0...v2.65.1) (2026-12-19)


### Documentation

* update the Context.dev PHP SDK README banner ([cd879ea](https://github.com/context-dot-dev/context-php-sdk/commit/cd879ea900c8e03577c14919b571470ce55c0ec0))

## [2.65.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.64.1...v2.65.0) (2026-12-19)


### Features

* **api:** enable burst concurrency at signup and charge 2× for burst requests ([#4243](https://github.com/context-dot-dev/context-php-sdk/issues/4243)) ([8bdecd1](https://github.com/context-dot-dev/context-php-sdk/commit/8bdecd19d265750c755143a6e33ef9341a644d1b))
* **scrape:** support amazon.ca, amazon.co.uk, and amazon.de on amazon-bestsellers ([#4170](https://github.com/context-dot-dev/context-php-sdk/issues/4170)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))
* **scrape:** support amazon.ca, amazon.co.uk, and amazon.de on amazon-pricing ([#4167](https://github.com/context-dot-dev/context-php-sdk/issues/4167)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))
* **scrape:** support amazon.ca, amazon.co.uk, and amazon.de on amazon-product ([#4161](https://github.com/context-dot-dev/context-php-sdk/issues/4161)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))
* **scrape:** support amazon.ca, amazon.co.uk, and amazon.de on amazon-reviews ([#4171](https://github.com/context-dot-dev/context-php-sdk/issues/4171)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))
* **scrape:** support amazon.ca, amazon.co.uk, and amazon.de on amazon-search ([#4160](https://github.com/context-dot-dev/context-php-sdk/issues/4160)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))
* **scrape:** support amazon.ca, amazon.co.uk, and amazon.de on amazon-seller ([#4172](https://github.com/context-dot-dev/context-php-sdk/issues/4172)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))


### Bug Fixes

* **reddit:** build reddit-user profiles without the about endpoint Reddit now refuses ([#4155](https://github.com/context-dot-dev/context-php-sdk/issues/4155)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))
* **scrape:** read google play apps missing from the requested storefront from another one ([#4156](https://github.com/context-dot-dev/context-php-sdk/issues/4156)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))
* **scrape:** return amazon search html, report ads from paid results, and rotate checkpointed sessions ([#4148](https://github.com/context-dot-dev/context-php-sdk/issues/4148)) ([96e3d60](https://github.com/context-dot-dev/context-php-sdk/commit/96e3d60e40a01fe244232e0b160dd309be875af1))

## [2.64.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.64.0...v2.64.1) (2026-12-18)


### Bug Fixes

* **search:** improve quoted and OR queries, publication dates and company news ([#4190](https://github.com/context-dot-dev/context-php-sdk/issues/4190)) ([04a7b74](https://github.com/context-dot-dev/context-php-sdk/commit/04a7b74f2a13bbc53c9a7df1725f247f51754e4d))

## [2.64.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.63.1...v2.64.0) (2026-12-17)


### Features

* **news:** allow seven more publisher countries in search ([#4134](https://github.com/context-dot-dev/context-php-sdk/issues/4134)) ([8698fd4](https://github.com/context-dot-dev/context-php-sdk/commit/8698fd437537e8df57ad81ff00ac304c2e73d086))


### Chores

* **ml:** merge main and use shared TEI authentication for Modal ingestion ([8698fd4](https://github.com/context-dot-dev/context-php-sdk/commit/8698fd437537e8df57ad81ff00ac304c2e73d086))


### Refactors

* **scholar:** keep the ingestion deployment separate in the shared Modal script ([8698fd4](https://github.com/context-dot-dev/context-php-sdk/commit/8698fd437537e8df57ad81ff00ac304c2e73d086))

## [2.63.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.63.0...v2.63.1) (2026-12-17)


### Bug Fixes

* **scrape:** compare short Doxygen pages beside large menus ([#4126](https://github.com/context-dot-dev/context-php-sdk/issues/4126)) ([f63b035](https://github.com/context-dot-dev/context-php-sdk/commit/f63b035c9010cd2405ca419942cc7cb68c54efed))

## [2.63.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.62.0...v2.63.0) (2026-12-17)


### Features

* **scrape:** add amazon-bestsellers parser for ranked category lists ([#4108](https://github.com/context-dot-dev/context-php-sdk/issues/4108)) ([4e90520](https://github.com/context-dot-dev/context-php-sdk/commit/4e90520d86ac59aefecb49a54b004135c4a8a521))
* **scrape:** add amazon-pricing parser for every seller offer on a product ([#4087](https://github.com/context-dot-dev/context-php-sdk/issues/4087)) ([4e90520](https://github.com/context-dot-dev/context-php-sdk/commit/4e90520d86ac59aefecb49a54b004135c4a8a521))
* **scrape:** add amazon-product parser with ZIP-localized delivery ([#4084](https://github.com/context-dot-dev/context-php-sdk/issues/4084)) ([4e90520](https://github.com/context-dot-dev/context-php-sdk/commit/4e90520d86ac59aefecb49a54b004135c4a8a521))
* **scrape:** add amazon-reviews parser for rating histogram and review insights ([#4110](https://github.com/context-dot-dev/context-php-sdk/issues/4110)) ([4e90520](https://github.com/context-dot-dev/context-php-sdk/commit/4e90520d86ac59aefecb49a54b004135c4a8a521))
* **scrape:** add amazon-search parser with ZIP targeting and full sponsored results ([#4083](https://github.com/context-dot-dev/context-php-sdk/issues/4083)) ([4e90520](https://github.com/context-dot-dev/context-php-sdk/commit/4e90520d86ac59aefecb49a54b004135c4a8a521))
* **scrape:** add amazon-seller parser for seller profiles ([#4109](https://github.com/context-dot-dev/context-php-sdk/issues/4109)) ([4e90520](https://github.com/context-dot-dev/context-php-sdk/commit/4e90520d86ac59aefecb49a54b004135c4a8a521))

## [2.62.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.61.0...v2.62.0) (2026-12-17)


### Features

* **brand:** return the site's favicon from POST /v1/brand ([#4088](https://github.com/context-dot-dev/context-php-sdk/issues/4088)) ([ec6d819](https://github.com/context-dot-dev/context-php-sdk/commit/ec6d81997c7be7b4364b937bc54568b6baea8a94))


### Documentation

* **openapi:** rewrite public API descriptions for customers ([#4092](https://github.com/context-dot-dev/context-php-sdk/issues/4092)) ([f5db6bd](https://github.com/context-dot-dev/context-php-sdk/commit/f5db6bd4c4c8c0e0201f4a8fc85f9377dfdb0848))

## [2.61.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.60.0...v2.61.0) (2026-12-16)


### Features

* **brand:** add POST /brand returning a brand with its styleguide ([#4038](https://github.com/context-dot-dev/context-php-sdk/issues/4038)) ([e1f07cc](https://github.com/context-dot-dev/context-php-sdk/commit/e1f07ccdce5b35d3a5b4eeaa33115ea6f3e7b7d9))

## [2.60.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.59.1...v2.60.0) (2026-12-15)


### Features

* **search:** add POST /search for web, news, scholar, people and companies ([#4024](https://github.com/context-dot-dev/context-php-sdk/issues/4024)) ([215074f](https://github.com/context-dot-dev/context-php-sdk/commit/215074fda75f6f33176c2cc65fb7ac5b652847ac))

## [2.59.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.59.0...v2.59.1) (2026-12-15)


### Refactors

* **parse:** declare each parse format once and derive the extension, MIME and response-type tables from it ([#4007](https://github.com/context-dot-dev/context-php-sdk/issues/4007)) ([860ec72](https://github.com/context-dot-dev/context-php-sdk/commit/860ec722e7349221f9eb561737421eabdfdbbbce))

## [2.59.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.58.2...v2.59.0) (2026-12-14)


### Features

* **web-urls:** serve a site's URL list from a shared cache with maxAgeMs ([#3965](https://github.com/context-dot-dev/context-php-sdk/issues/3965)) ([20e1b8a](https://github.com/context-dot-dev/context-php-sdk/commit/20e1b8a4540ce2e40f489b17084f3276d0d14dbe))

## [2.58.2](https://github.com/context-dot-dev/context-php-sdk/compare/v2.58.1...v2.58.2) (2026-12-13)


### Bug Fixes

* **news:** reject probable epoch-second date filters ([#3912](https://github.com/context-dot-dev/context-php-sdk/issues/3912)) ([7511b10](https://github.com/context-dot-dev/context-php-sdk/commit/7511b1063f30e2346b5588a303ab92a994586001))


### Documentation

* **web-search:** clarify highlights use the search query ([#3925](https://github.com/context-dot-dev/context-php-sdk/issues/3925)) ([58f1eb8](https://github.com/context-dot-dev/context-php-sdk/commit/58f1eb85268db83e04e5eb2791aa2c8fba65288a))

## [2.58.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.58.0...v2.58.1) (2026-12-12)


### Bug Fixes

* **web-extract:** fetch crawled pages with their trailing slash and default to return-partial ([#3901](https://github.com/context-dot-dev/context-php-sdk/issues/3901)) ([f8b438b](https://github.com/context-dot-dev/context-php-sdk/commit/f8b438b4a0ba3ae567744e4cfc2a5ae49ac6fd04))

## [2.58.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.57.0...v2.58.0) (2026-12-12)


### Features

* **scrape:** choose which checks decide whether a page changed ([#3891](https://github.com/context-dot-dev/context-php-sdk/issues/3891)) ([9d4b226](https://github.com/context-dot-dev/context-php-sdk/commit/9d4b22672f535023c122ce3353bffc71fa445adf))

## [2.57.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.56.0...v2.57.0) (2026-12-11)


### Features

* **scrape:** report whether a page changed since the last scrape ([#3867](https://github.com/context-dot-dev/context-php-sdk/issues/3867)) ([76fec0c](https://github.com/context-dot-dev/context-php-sdk/commit/76fec0cf96ab786da0a1eb483ee3c8e02c21600f))

## [2.56.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.55.0...v2.56.0) (2026-12-11)


### Features

* **scrape:** return background network responses matching URL patterns ([#3859](https://github.com/context-dot-dev/context-php-sdk/issues/3859)) ([cc56a0f](https://github.com/context-dot-dev/context-php-sdk/commit/cc56a0f97e7a98e03432184a13808c539547700b))

## [2.55.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.54.0...v2.55.0) (2026-12-11)


### Features

* **scrape:** report whether markdown was published by the site or converted from html ([#3819](https://github.com/context-dot-dev/context-php-sdk/issues/3819)) ([358fa1f](https://github.com/context-dot-dev/context-php-sdk/commit/358fa1fbc67ca49b5e034ccbcba892c759cab08f))

## [2.54.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.53.2...v2.54.0) (2026-12-09)


### Features

* **parse:** describe pdf charts, diagrams and pictures with a vision model on request ([#3806](https://github.com/context-dot-dev/context-php-sdk/issues/3806)) ([f0f27e2](https://github.com/context-dot-dev/context-php-sdk/commit/f0f27e277eb1f4b1ea706ed930274b16abb715b6))

## [2.53.2](https://github.com/context-dot-dev/context-php-sdk/compare/v2.53.1...v2.53.2) (2026-12-09)


### Bug Fixes

* **parse:** ocr pdf pages whose text layer is garbage and add forceOcr ([#3766](https://github.com/context-dot-dev/context-php-sdk/issues/3766)) ([19c88df](https://github.com/context-dot-dev/context-php-sdk/commit/19c88df514e023441e9224839de15fe3802df8c7))

## [2.53.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.53.0...v2.53.1) (2026-12-08)


### Bug Fixes

* **scrape:** fail and stop billing scrapes whose browser actions did not apply ([#3721](https://github.com/context-dot-dev/context-php-sdk/issues/3721)) ([f62718b](https://github.com/context-dot-dev/context-php-sdk/commit/f62718bc09d35121714bccdf0aa3491766625c32))

## [2.53.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.52.0...v2.53.0) (2026-12-07)


### Features

* agent-friendly keyless refusals, default scrape formats, optional auth in the spec ([#3529](https://github.com/context-dot-dev/context-php-sdk/issues/3529)) ([0f75b85](https://github.com/context-dot-dev/context-php-sdk/commit/0f75b859e4de70dc8f72d043389a0bbb7954db3d))
* **answers:** limit research to listed sources with controls ([#3252](https://github.com/context-dot-dev/context-php-sdk/issues/3252)) ([8cce45f](https://github.com/context-dot-dev/context-php-sdk/commit/8cce45fc194aa92e77e83cf4a3fa041bc702366b))
* **batch:** add follow, scrape and exclude crawl rules ([#3244](https://github.com/context-dot-dev/context-php-sdk/issues/3244)) ([20fa936](https://github.com/context-dot-dev/context-php-sdk/commit/20fa9365d3784e25278cad74c9e883215373c4a7))
* **crawl:** say why a crawled page failed ([#3130](https://github.com/context-dot-dev/context-php-sdk/issues/3130)) ([ebdf5eb](https://github.com/context-dot-dev/context-php-sdk/commit/ebdf5eb0f754e0223f92b69b1bf46914488f8701))
* **feedback:** add bad_brand feedback category ([#3136](https://github.com/context-dot-dev/context-php-sdk/issues/3136)) ([2dea04d](https://github.com/context-dot-dev/context-php-sdk/commit/2dea04dff7b06e37bda60979852f39af3155c28e))
* **monitors:** filter monitor credit usage by tag ([#3077](https://github.com/context-dot-dev/context-php-sdk/issues/3077)) ([ccf46ce](https://github.com/context-dot-dev/context-php-sdk/commit/ccf46ce576a5f41fd002329c54654930cfbbe2b5))
* **people:** add explicit filter search to people search ([#3354](https://github.com/context-dot-dev/context-php-sdk/issues/3354)) ([4e78959](https://github.com/context-dot-dev/context-php-sdk/commit/4e789594abe59da4e20c851e283128d5d59fe66e))
* **scholar:** add POST /scholar/search endpoint ([#2997](https://github.com/context-dot-dev/context-php-sdk/issues/2997)) ([27a3385](https://github.com/context-dot-dev/context-php-sdk/commit/27a3385ba3256fd5941a10eeaac2abb835b42c3d))
* **scrape:** accept includeFrames auto and make it the default ([#3280](https://github.com/context-dot-dev/context-php-sdk/issues/3280)) ([606591e](https://github.com/context-dot-dev/context-php-sdk/commit/606591e5a7d030f03ef471410c130357d656c177))
* **scrape:** accept the caller's own proxy as customProxy ([#3356](https://github.com/context-dot-dev/context-php-sdk/issues/3356)) ([88be5e8](https://github.com/context-dot-dev/context-php-sdk/commit/88be5e8c9e39cd891beb84cec93e6a3306ed2d85))
* **scrape:** add a car-rental-locations parser for avis and budget branches ([#3021](https://github.com/context-dot-dev/context-php-sdk/issues/3021)) ([4a2f0d4](https://github.com/context-dot-dev/context-php-sdk/commit/4a2f0d4b146dec90c4779e591485b34f20b58a9b))
* **scrape:** default /web/scrape and SDK timeouts to 2 minutes ([#3513](https://github.com/context-dot-dev/context-php-sdk/issues/3513)) ([2f3e91d](https://github.com/context-dot-dev/context-php-sdk/commit/2f3e91d34949463bb3ed1f1a6392025cb93dba78))
* **scrape:** fetch through customProxy on map URLs, crawl and unified batches ([#3407](https://github.com/context-dot-dev/context-php-sdk/issues/3407)) ([ecff044](https://github.com/context-dot-dev/context-php-sdk/commit/ecff044b640a11cf70897ab7b0e42b6a5d90cbdb))
* **scrape:** include price and availability on product variants ([#3113](https://github.com/context-dot-dev/context-php-sdk/issues/3113)) ([ebdf5eb](https://github.com/context-dot-dev/context-php-sdk/commit/ebdf5eb0f754e0223f92b69b1bf46914488f8701))
* **scrape:** return the URL a blocked scrape reached ([#3365](https://github.com/context-dot-dev/context-php-sdk/issues/3365)) ([412320c](https://github.com/context-dot-dev/context-php-sdk/commit/412320c48a7400043758e14c7977ad5a8c2c556b))


### Bug Fixes

* **access-policies:** tell callers to drop `policies` when the feature is off ([#3090](https://github.com/context-dot-dev/context-php-sdk/issues/3090)) ([764376f](https://github.com/context-dot-dev/context-php-sdk/commit/764376fda38acb0265f80e28f22bed2d0a6202ef))
* **answers:** flag list items that came back unresearched and send incomplete answers back once ([#3145](https://github.com/context-dot-dev/context-php-sdk/issues/3145)) ([e12058f](https://github.com/context-dot-dev/context-php-sdk/commit/e12058feace43e5262a0b992d5167393a713145a))
* **batch:** list every batch and remove shouldIncludeUnified ([#3322](https://github.com/context-dot-dev/context-php-sdk/issues/3322)) ([fe521c6](https://github.com/context-dot-dev/context-php-sdk/commit/fe521c62cd0be3a1993f10debe9b3ba4980e55b2))
* **brand:** rename country_gl to country and CountryGL to LowercaseCountryCode ([#3326](https://github.com/context-dot-dev/context-php-sdk/issues/3326)) ([636bb39](https://github.com/context-dot-dev/context-php-sdk/commit/636bb395e19da819609f36e266ab875e304cefcb))
* **google-maps:** search from the URL's country, merge two draws, and read the real primary category ([#3158](https://github.com/context-dot-dev/context-php-sdk/issues/3158)) ([7e62ce4](https://github.com/context-dot-dev/context-php-sdk/commit/7e62ce4be2abd6178ec00a6ca8eb532472386ddd))
* **instagram:** stop reporting the embed's view count as a reel's plays ([#3638](https://github.com/context-dot-dev/context-php-sdk/issues/3638)) ([cbc8b6d](https://github.com/context-dot-dev/context-php-sdk/commit/cbc8b6d362ee497bf164f4fe62d855212dcb3fd5))
* **monitors:** report when an extract baseline's data was extracted as its captured_at ([#3617](https://github.com/context-dot-dev/context-php-sdk/issues/3617)) ([47a482a](https://github.com/context-dot-dev/context-php-sdk/commit/47a482a8b9e3ead05da3d033452092647b3e4f46))
* **scrape:** read google play ratings from the storefront that offers the app ([#3084](https://github.com/context-dot-dev/context-php-sdk/issues/3084)) ([ccf46ce](https://github.com/context-dot-dev/context-php-sdk/commit/ccf46ce576a5f41fd002329c54654930cfbbe2b5))
* **scrape:** stop publishing parser-specific sort and limit defaults ([#3598](https://github.com/context-dot-dev/context-php-sdk/issues/3598)) ([357d417](https://github.com/context-dot-dev/context-php-sdk/commit/357d417c159d0b48c6f539f39187a9ebdfcdef8e))
* **web-search:** explain why a result's page content is missing ([#3074](https://github.com/context-dot-dev/context-php-sdk/issues/3074)) ([9cd4a86](https://github.com/context-dot-dev/context-php-sdk/commit/9cd4a86af2ca77e3ea96d7caa350f6ebe3b89691))


### Chores

* **scrape:** describe customProxy port, username and password ([#3375](https://github.com/context-dot-dev/context-php-sdk/issues/3375)) ([29bc18d](https://github.com/context-dot-dev/context-php-sdk/commit/29bc18d306b943636594d010eaf876a07242a08c))
* **scrape:** remove the car-rental parsers ([#3681](https://github.com/context-dot-dev/context-php-sdk/issues/3681)) ([537f771](https://github.com/context-dot-dev/context-php-sdk/commit/537f7711827f2546c1bc237410081afd0b30247d))
* **stlc:** stop generating the PHP SDK's Packagist publish workflow ([#2952](https://github.com/context-dot-dev/context-php-sdk/issues/2952)) ([6b2639f](https://github.com/context-dot-dev/context-php-sdk/commit/6b2639f5bcd2e4704fdd0c55934d51e48d5044b5))


### Documentation

* **answers:** state the 2000-character task limit in its description ([#3137](https://github.com/context-dot-dev/context-php-sdk/issues/3137)) ([2dea04d](https://github.com/context-dot-dev/context-php-sdk/commit/2dea04dff7b06e37bda60979852f39af3155c28e))
* **openapi:** hide superseded inputs and document missing 403 and 402 responses ([#3323](https://github.com/context-dot-dev/context-php-sdk/issues/3323)) ([bd2f4ba](https://github.com/context-dot-dev/context-php-sdk/commit/bd2f4baf7092b823bd5be57aa51e760c4a9bf148))
* **openapi:** rewrite public reference copy and normalize field order ([#3325](https://github.com/context-dot-dev/context-php-sdk/issues/3325)) ([8333ff2](https://github.com/context-dot-dev/context-php-sdk/commit/8333ff2ab3dabe2252e6c4a9b9f70e4f81b02882))
* **scrape:** describe how many places a google-maps search returns ([#3603](https://github.com/context-dot-dev/context-php-sdk/issues/3603)) ([176d924](https://github.com/context-dot-dev/context-php-sdk/commit/176d92427f0001b36f9f94485b6b10eedce85d77))
* **scrape:** describe late scrape outputs as per-output REQUEST_TIMEOUT in a 200 ([#3080](https://github.com/context-dot-dev/context-php-sdk/issues/3080)) ([5a543dc](https://github.com/context-dot-dev/context-php-sdk/commit/5a543dc845fc449606e63ef629ea215cb4852abc))
* **scrape:** say instagram-profile business fields are null signed out ([#3640](https://github.com/context-dot-dev/context-php-sdk/issues/3640)) ([7c64c0a](https://github.com/context-dot-dev/context-php-sdk/commit/7c64c0a880d10f904fdb5d02ee9c2114a86f67b8))
* **scrape:** stop promising tiktok-feed search URLs and exact video counts ([#3633](https://github.com/context-dot-dev/context-php-sdk/issues/3633)) ([cea4fb0](https://github.com/context-dot-dev/context-php-sdk/commit/cea4fb0739265ec2b598c080cc0e75968dfff661))

## [2.52.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.51.0...v2.52.0) (2026-11-17)


### Features

* **billing:** report plan facts in usage and limit errors ([#2897](https://github.com/context-dot-dev/context-php-sdk/issues/2897)) ([d32ba63](https://github.com/context-dot-dev/context-php-sdk/commit/d32ba632c67eb562692e3672537551a9cc6d390f))


### Chores

* run release-please centrally from brand-dev-server ([68c92a6](https://github.com/context-dot-dev/context-php-sdk/commit/68c92a687c4e13d55b5d011b8fbb1af3a1b89424))


### Documentation

* **scrape:** mention transcripts on the Markdown format ([#2903](https://github.com/context-dot-dev/context-php-sdk/issues/2903)) ([d32ba63](https://github.com/context-dot-dev/context-php-sdk/commit/d32ba632c67eb562692e3672537551a9cc6d390f))

## [2.51.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.50.0...v2.51.0) (2026-11-12)


### Features

* **zdr:** accept zero data retention on people search and company search ([#2852](https://github.com/context-dot-dev/context-php-sdk/issues/2852)) ([d7ffafd](https://github.com/context-dot-dev/context-php-sdk/commit/d7ffafd9c7bacceda8c6fd5d3ff5426580579a05))

## [2.50.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.49.0...v2.50.0) (2026-11-09)


### Features

* **parse:** support WARC archives in parsing and scraping ([#2761](https://github.com/context-dot-dev/context-php-sdk/issues/2761)) ([4acd4a2](https://github.com/context-dot-dev/context-php-sdk/commit/4acd4a27641c6f75678d8c3e1530e4bb3f0fc65b))

## [2.49.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.48.0...v2.49.0) (2026-11-09)


### Features

* **batches:** let sitemap crawls choose which paths count as non-pages ([#2796](https://github.com/context-dot-dev/context-php-sdk/issues/2796)) ([47eb27a](https://github.com/context-dot-dev/context-php-sdk/commit/47eb27a854b0b7f7648b8ae52251db062c848149))

## [2.48.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.47.0...v2.48.0) (2026-11-08)


### Features

* **batch:** raise batch submissions to 2,500 per minute per organization ([#2734](https://github.com/context-dot-dev/context-php-sdk/issues/2734)) ([2c52960](https://github.com/context-dot-dev/context-php-sdk/commit/2c529609ebe21ade8a63f1a5498a8ac7ca007c0c))

## [2.47.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.46.1...v2.47.0) (2026-11-07)


### Features

* **batch:** accept lightweight submissions and queue pending work ([#2683](https://github.com/context-dot-dev/context-php-sdk/issues/2683)) ([e324430](https://github.com/context-dot-dev/context-php-sdk/commit/e324430a6da7b3a56e28458fa55115e6009e3545))

## [2.46.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.46.0...v2.46.1) (2026-11-05)


### Documentation

* **logs:** say that a request log appears a few seconds after the request ([#2564](https://github.com/context-dot-dev/context-php-sdk/issues/2564)) ([2f0e17e](https://github.com/context-dot-dev/context-php-sdk/commit/2f0e17e164754a317bc29b923672bdad6723a1b4))

## [2.46.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.45.1...v2.46.0) (2026-11-05)


### Features

* **scrape:** add Tripadvisor reviews parser ([#2508](https://github.com/context-dot-dev/context-php-sdk/issues/2508)) ([8041997](https://github.com/context-dot-dev/context-php-sdk/commit/80419970aee9eaa03d2d36c6fa4ba0e26f057635))

## [2.45.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.45.0...v2.45.1) (2026-11-04)


### Refactors

* **fonts:** share font link schemas and inferred types ([fee470e](https://github.com/context-dot-dev/context-php-sdk/commit/fee470e1d55b02e22831f5f37c0d4a397f7e59a6))

## [2.45.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.44.0...v2.45.0) (2026-11-02)


### Features

* **scrape:** read framework-embedded page data in the json format ([#2405](https://github.com/context-dot-dev/context-php-sdk/issues/2405)) ([be39e63](https://github.com/context-dot-dev/context-php-sdk/commit/be39e63ec9c8327f9f640f841d831c1ac1c95604))

## [2.44.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.43.0...v2.44.0) (2026-11-01)


### Features

* **scrape:** return Yelp reviewer id and profile url in yelp-reviews ([#2402](https://github.com/context-dot-dev/context-php-sdk/issues/2402)) ([eeb4604](https://github.com/context-dot-dev/context-php-sdk/commit/eeb4604555c76ed3eed189382c8da61c034aad01))

## [2.43.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.42.0...v2.43.0) (2026-10-31)


### Features

* **scrape:** add reddit-post prebuilt parser with full comment trees ([#2217](https://github.com/context-dot-dev/context-php-sdk/issues/2217)) ([8eaf806](https://github.com/context-dot-dev/context-php-sdk/commit/8eaf806817ea969e1bdf0a849bd9d9d6ba493b60))

## [2.42.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.41.1...v2.42.0) (2026-10-30)


### Features

* **scrape:** add Yelp reviews parser ([e2b3779](https://github.com/context-dot-dev/context-php-sdk/commit/e2b3779918f70f47761c70bbd8e8839af0b79b62))
* **scrape:** add Yelp search parser ([1f47a8e](https://github.com/context-dot-dev/context-php-sdk/commit/1f47a8e518bc9016c397974a73dd3af98434916b))

## [2.41.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.41.0...v2.41.1) (2026-10-29)


### Bug Fixes

* **scrape:** derive the /web/scrape request spec from its zod schema ([#2044](https://github.com/context-dot-dev/context-php-sdk/issues/2044)) ([9b6bd56](https://github.com/context-dot-dev/context-php-sdk/commit/9b6bd563b11311b30db9187612eeda0133753501))

## [2.41.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.40.0...v2.41.0) (2026-10-28)


### Features

* **access-policies:** limit which websites API requests can reach ([#2213](https://github.com/context-dot-dev/context-php-sdk/issues/2213)) ([7888dfa](https://github.com/context-dot-dev/context-php-sdk/commit/7888dfa7edea785d0b23dbd19a8b7beddf0349eb))
* **access-policies:** limit which websites API requests can reach ([#2213](https://github.com/context-dot-dev/context-php-sdk/issues/2213)) ([c76f7ab](https://github.com/context-dot-dev/context-php-sdk/commit/c76f7abbfc492c17dd190f1ce81f9907927c571d))
* **access-policies:** limit which websites API requests can reach ([#2213](https://github.com/context-dot-dev/context-php-sdk/issues/2213)) ([eeff179](https://github.com/context-dot-dev/context-php-sdk/commit/eeff17952718f06835ce0212a205b65f1ca33738))
* **access-policies:** limit which websites API requests can reach ([#2213](https://github.com/context-dot-dev/context-php-sdk/issues/2213)) ([14c81c8](https://github.com/context-dot-dev/context-php-sdk/commit/14c81c865790fc9edc1e971f82a12aa116b69127))
* **access-policies:** limit which websites API requests can reach ([#2213](https://github.com/context-dot-dev/context-php-sdk/issues/2213)) ([3a7c4ab](https://github.com/context-dot-dev/context-php-sdk/commit/3a7c4abcd634475d901b7c8ed4db8ba7880715b4))
* **access-policies:** limit which websites API requests can reach ([#2213](https://github.com/context-dot-dev/context-php-sdk/issues/2213)) ([0625fbf](https://github.com/context-dot-dev/context-php-sdk/commit/0625fbf32051b0a4725c8880fe7699ba8a0082c8))
* **brand:** support log-free brand and styleguide requests ([#2231](https://github.com/context-dot-dev/context-php-sdk/issues/2231)) ([7888dfa](https://github.com/context-dot-dev/context-php-sdk/commit/7888dfa7edea785d0b23dbd19a8b7beddf0349eb))
* **brand:** support log-free brand and styleguide requests ([#2231](https://github.com/context-dot-dev/context-php-sdk/issues/2231)) ([c76f7ab](https://github.com/context-dot-dev/context-php-sdk/commit/c76f7abbfc492c17dd190f1ce81f9907927c571d))
* **brand:** support log-free brand and styleguide requests ([#2231](https://github.com/context-dot-dev/context-php-sdk/issues/2231)) ([eeff179](https://github.com/context-dot-dev/context-php-sdk/commit/eeff17952718f06835ce0212a205b65f1ca33738))
* **brand:** support log-free brand and styleguide requests ([#2231](https://github.com/context-dot-dev/context-php-sdk/issues/2231)) ([14c81c8](https://github.com/context-dot-dev/context-php-sdk/commit/14c81c865790fc9edc1e971f82a12aa116b69127))
* **brand:** support log-free brand and styleguide requests ([#2231](https://github.com/context-dot-dev/context-php-sdk/issues/2231)) ([3a7c4ab](https://github.com/context-dot-dev/context-php-sdk/commit/3a7c4abcd634475d901b7c8ed4db8ba7880715b4))
* **monitors:** add search target to watch the web for new developments ([#2215](https://github.com/context-dot-dev/context-php-sdk/issues/2215)) ([7888dfa](https://github.com/context-dot-dev/context-php-sdk/commit/7888dfa7edea785d0b23dbd19a8b7beddf0349eb))
* **monitors:** add search target to watch the web for new developments ([#2215](https://github.com/context-dot-dev/context-php-sdk/issues/2215)) ([c76f7ab](https://github.com/context-dot-dev/context-php-sdk/commit/c76f7abbfc492c17dd190f1ce81f9907927c571d))
* **monitors:** add search target to watch the web for new developments ([#2215](https://github.com/context-dot-dev/context-php-sdk/issues/2215)) ([eeff179](https://github.com/context-dot-dev/context-php-sdk/commit/eeff17952718f06835ce0212a205b65f1ca33738))


### Bug Fixes

* **brand:** keep metadata-only usage logs for ZDR brand requests ([#2234](https://github.com/context-dot-dev/context-php-sdk/issues/2234)) ([7888dfa](https://github.com/context-dot-dev/context-php-sdk/commit/7888dfa7edea785d0b23dbd19a8b7beddf0349eb))
* **brand:** keep metadata-only usage logs for ZDR brand requests ([#2234](https://github.com/context-dot-dev/context-php-sdk/issues/2234)) ([c76f7ab](https://github.com/context-dot-dev/context-php-sdk/commit/c76f7abbfc492c17dd190f1ce81f9907927c571d))
* **brand:** keep metadata-only usage logs for ZDR brand requests ([#2234](https://github.com/context-dot-dev/context-php-sdk/issues/2234)) ([eeff179](https://github.com/context-dot-dev/context-php-sdk/commit/eeff17952718f06835ce0212a205b65f1ca33738))
* **brand:** keep metadata-only usage logs for ZDR brand requests ([#2234](https://github.com/context-dot-dev/context-php-sdk/issues/2234)) ([14c81c8](https://github.com/context-dot-dev/context-php-sdk/commit/14c81c865790fc9edc1e971f82a12aa116b69127))
* **openapi:** keep legacy batch inputs in the spec as deprecated ([#2225](https://github.com/context-dot-dev/context-php-sdk/issues/2225)) ([7888dfa](https://github.com/context-dot-dev/context-php-sdk/commit/7888dfa7edea785d0b23dbd19a8b7beddf0349eb))
* **openapi:** keep legacy batch inputs in the spec as deprecated ([#2225](https://github.com/context-dot-dev/context-php-sdk/issues/2225)) ([c76f7ab](https://github.com/context-dot-dev/context-php-sdk/commit/c76f7abbfc492c17dd190f1ce81f9907927c571d))
* **openapi:** keep legacy batch inputs in the spec as deprecated ([#2225](https://github.com/context-dot-dev/context-php-sdk/issues/2225)) ([eeff179](https://github.com/context-dot-dev/context-php-sdk/commit/eeff17952718f06835ce0212a205b65f1ca33738))
* **openapi:** keep legacy batch inputs in the spec as deprecated ([#2225](https://github.com/context-dot-dev/context-php-sdk/issues/2225)) ([14c81c8](https://github.com/context-dot-dev/context-php-sdk/commit/14c81c865790fc9edc1e971f82a12aa116b69127))
* **openapi:** keep legacy batch inputs in the spec as deprecated ([#2225](https://github.com/context-dot-dev/context-php-sdk/issues/2225)) ([3a7c4ab](https://github.com/context-dot-dev/context-php-sdk/commit/3a7c4abcd634475d901b7c8ed4db8ba7880715b4))
* **openapi:** keep legacy batch inputs in the spec as deprecated ([#2225](https://github.com/context-dot-dev/context-php-sdk/issues/2225)) ([0625fbf](https://github.com/context-dot-dev/context-php-sdk/commit/0625fbf32051b0a4725c8880fe7699ba8a0082c8))
* **openapi:** keep legacy batch inputs in the spec as deprecated ([#2225](https://github.com/context-dot-dev/context-php-sdk/issues/2225)) ([a1dc01d](https://github.com/context-dot-dev/context-php-sdk/commit/a1dc01d933927507c6d580372a221017af9a7093))
* **scrape:** restore Instagram profile posts from public pages ([#2233](https://github.com/context-dot-dev/context-php-sdk/issues/2233)) ([7888dfa](https://github.com/context-dot-dev/context-php-sdk/commit/7888dfa7edea785d0b23dbd19a8b7beddf0349eb))
* **scrape:** restore Instagram profile posts from public pages ([#2233](https://github.com/context-dot-dev/context-php-sdk/issues/2233)) ([c76f7ab](https://github.com/context-dot-dev/context-php-sdk/commit/c76f7abbfc492c17dd190f1ce81f9907927c571d))


### Chores

* unblock SDK generation, docs OpenAPI sync, and worker pool tests ([#2235](https://github.com/context-dot-dev/context-php-sdk/issues/2235)) ([7888dfa](https://github.com/context-dot-dev/context-php-sdk/commit/7888dfa7edea785d0b23dbd19a8b7beddf0349eb))

## [2.40.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.39.1...v2.40.0) (2026-10-27)


### Features

* **parse:** mark PDF page numbers inline in Markdown with includeNumberedPages ([#2110](https://github.com/context-dot-dev/context-php-sdk/issues/2110)) ([21cf9b5](https://github.com/context-dot-dev/context-php-sdk/commit/21cf9b51b8382cff82bf4b645bd46fdbff7ea864))


### Bug Fixes

* **people:** split ultra people ranking on its strongest phrase signals ([#2209](https://github.com/context-dot-dev/context-php-sdk/issues/2209)) ([dc0dd88](https://github.com/context-dot-dev/context-php-sdk/commit/dc0dd88ce9991454b3dd3a273a8cefb7edfc9cdb))

## [2.39.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.39.0...v2.39.1) (2026-10-27)


### Documentation

* **people:** note that complex ultra people searches can take up to 60 seconds ([#2206](https://github.com/context-dot-dev/context-php-sdk/issues/2206)) ([f16c723](https://github.com/context-dot-dev/context-php-sdk/commit/f16c723052656178e45071eeeba48c6a23e9658c))

## [2.39.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.38.0...v2.39.0) (2026-10-27)


### Features

* **people:** add ultra mode to people search ([#2149](https://github.com/context-dot-dev/context-php-sdk/issues/2149)) ([18acd98](https://github.com/context-dot-dev/context-php-sdk/commit/18acd98d1832c148e13eed33cbf535e1ef73b74d))

## [2.38.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.37.0...v2.38.0) (2026-10-27)


### Features

* **api:** serve a public OpenAPI spec and generate the SDKs from it ([#2075](https://github.com/context-dot-dev/context-php-sdk/issues/2075)) ([8d273b2](https://github.com/context-dot-dev/context-php-sdk/commit/8d273b2a9f61e81d7abea729803dd3b83ac87180))

## [2.37.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.36.1...v2.37.0) (2026-10-23)


### Features

* **people:** publish people search in the API specification ([#2094](https://github.com/context-dot-dev/context-php-sdk/issues/2094)) ([0e713b9](https://github.com/context-dot-dev/context-php-sdk/commit/0e713b90b6e03dc1912e2de9923b62cfa287b605))

## [2.36.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.36.0...v2.36.1) (2026-10-21)


### Documentation

* **openapi:** unify regex wording and shorten sourcePreference descriptions ([#2051](https://github.com/context-dot-dev/context-php-sdk/issues/2051)) ([2121f7a](https://github.com/context-dot-dev/context-php-sdk/commit/2121f7ae944cd93a6d4964dc3fb62c14954f9f42))

## [2.36.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.35.0...v2.36.0) (2026-10-21)


### Features

* **scrape:** add sourcePreference to choose between HTML conversion and published Markdown ([#2010](https://github.com/context-dot-dev/context-php-sdk/issues/2010)) ([52b290f](https://github.com/context-dot-dev/context-php-sdk/commit/52b290ff3a9bf6f3322a5b03de6036d9c60ca515))

## [2.35.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.34.2...v2.35.0) (2026-10-21)


### Features

* **batch:** follow only chosen languages in start_url crawls ([#2003](https://github.com/context-dot-dev/context-php-sdk/issues/2003)) ([2989876](https://github.com/context-dot-dev/context-php-sdk/commit/2989876367c11e46d4016ce3725f2e42027df3a6))

## [2.34.2](https://github.com/context-dot-dev/context-php-sdk/compare/v2.34.1...v2.34.2) (2026-10-21)


### Bug Fixes

* **openapi:** document request_id and key_metadata on every response in one place ([#2042](https://github.com/context-dot-dev/context-php-sdk/issues/2042)) ([0781058](https://github.com/context-dot-dev/context-php-sdk/commit/07810581615f88121ff39ba96a3bc9c8878afb98))

## [2.34.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.34.0...v2.34.1) (2026-10-21)


### Bug Fixes

* **answers:** document request_id in the /web/answers response ([#2040](https://github.com/context-dot-dev/context-php-sdk/issues/2040)) ([300edb0](https://github.com/context-dot-dev/context-php-sdk/commit/300edb06b893294071d95002b9120771aaccd7cd))

## [2.34.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.33.0...v2.34.0) (2026-10-21)


### Features

* **web-search:** include Scholar papers for research queries ([#2009](https://github.com/context-dot-dev/context-php-sdk/issues/2009)) ([3153a09](https://github.com/context-dot-dev/context-php-sdk/commit/3153a0918cca6bdfd12cd9079c7f1fb43d32bc7f))

## [2.33.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.32.0...v2.33.0) (2026-10-21)


### Features

* **company-search:** charge two credits per request ([#2024](https://github.com/context-dot-dev/context-php-sdk/issues/2024)) ([538abd3](https://github.com/context-dot-dev/context-php-sdk/commit/538abd3d8730e3ffdb56d03152f4a9b9498a52d1))

## [2.32.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.31.1...v2.32.0) (2026-10-21)


### Features

* **company-search:** prepare public response contract ([#2021](https://github.com/context-dot-dev/context-php-sdk/issues/2021)) ([488348f](https://github.com/context-dot-dev/context-php-sdk/commit/488348f9fa4e05e4631e5f40d8c82487a53ffd7e))

## [2.31.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.31.0...v2.31.1) (2026-10-21)


### Bug Fixes

* **news:** return extended descriptions for index search ([#2019](https://github.com/context-dot-dev/context-php-sdk/issues/2019)) ([29d2873](https://github.com/context-dot-dev/context-php-sdk/commit/29d28730a1ceda4a1dbf1c9a94deddfd7ad14ade))

## [2.31.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.30.0...v2.31.0) (2026-10-19)


### Features

* **crawl:** add exclude URL regex to crawl and sitemap endpoints ([#1982](https://github.com/context-dot-dev/context-php-sdk/issues/1982)) ([6a9afb4](https://github.com/context-dot-dev/context-php-sdk/commit/6a9afb44d3e833667b27b636bcce8624745e911d))

## [2.30.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.29.0...v2.30.0) (2026-10-19)


### Features

* **news:** add natural-language search to POST /news/search ([#1975](https://github.com/context-dot-dev/context-php-sdk/issues/1975)) ([e8cd0cf](https://github.com/context-dot-dev/context-php-sdk/commit/e8cd0cf7491fbca4fde4d0606ece8de68b920508))

## [2.29.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.28.0...v2.29.0) (2026-10-18)


### Features

* **scrape:** add TikTok profile and video prebuilt parsers ([#1956](https://github.com/context-dot-dev/context-php-sdk/issues/1956)) ([2b42b0c](https://github.com/context-dot-dev/context-php-sdk/commit/2b42b0cf86511211412ff9d9c1de1b151c2aab9f))

## [2.28.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.27.0...v2.28.0) (2026-10-18)


### Features

* **people:** allow enrichment on free plans ([#1961](https://github.com/context-dot-dev/context-php-sdk/issues/1961)) ([936a219](https://github.com/context-dot-dev/context-php-sdk/commit/936a21990116b6a8310ec7bf2546b245c6e654ad))

## [2.27.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.26.0...v2.27.0) (2026-10-17)


### Features

* **brand:** add search metadata and country and language filters ([#1945](https://github.com/context-dot-dev/context-php-sdk/issues/1945)) ([76bbd8b](https://github.com/context-dot-dev/context-php-sdk/commit/76bbd8ba8b5ba759aaea91eabc56ff44b774ce59))
* **scrape:** add g2-reviews prebuilt parser ([#1933](https://github.com/context-dot-dev/context-php-sdk/issues/1933)) ([f89d1a6](https://github.com/context-dot-dev/context-php-sdk/commit/f89d1a69c980d13cc70fc9146ac35e7e77a79bfe))
* **scrape:** add google-maps-reviews prebuilt parser with oldest-first sort ([#1928](https://github.com/context-dot-dev/context-php-sdk/issues/1928)) ([5e12eee](https://github.com/context-dot-dev/context-php-sdk/commit/5e12eee2e3564ddca09cf67001442b0ac4d4dd2b))
* **scrape:** add Instagram profile, post, and feed prebuilt parsers ([#1905](https://github.com/context-dot-dev/context-php-sdk/issues/1905)) ([77f0f0c](https://github.com/context-dot-dev/context-php-sdk/commit/77f0f0c7134c933af728e00cf95251c15e9efa48))
* **search:** add languages filter to web search ([#1833](https://github.com/context-dot-dev/context-php-sdk/issues/1833)) ([9872164](https://github.com/context-dot-dev/context-php-sdk/commit/9872164db968b3ca28fd35b351b838dc5fd7c59d))

## [2.26.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.25.0...v2.26.0) (2026-10-16)


### Features

* **batch:** support Scrape Anything batches up to 100k URLs ([#1883](https://github.com/context-dot-dev/context-php-sdk/issues/1883)) ([bbcc4ce](https://github.com/context-dot-dev/context-php-sdk/commit/bbcc4ce7e4b76ee088e483c4f460a59f4abb030f))
* **scrape:** add App Store app and reviews prebuilt parsers ([#1859](https://github.com/context-dot-dev/context-php-sdk/issues/1859)) ([67f5f3f](https://github.com/context-dot-dev/context-php-sdk/commit/67f5f3fdc752160faeeaa9806e8d9ab82e2d8558))
* **scrape:** add emails prebuilt parser ([#1862](https://github.com/context-dot-dev/context-php-sdk/issues/1862)) ([67f5f3f](https://github.com/context-dot-dev/context-php-sdk/commit/67f5f3fdc752160faeeaa9806e8d9ab82e2d8558))
* **scrape:** add Google Play app and reviews prebuilt parsers ([#1857](https://github.com/context-dot-dev/context-php-sdk/issues/1857)) ([67f5f3f](https://github.com/context-dot-dev/context-php-sdk/commit/67f5f3fdc752160faeeaa9806e8d9ab82e2d8558))
* **scrape:** add links prebuilt parser ([#1865](https://github.com/context-dot-dev/context-php-sdk/issues/1865)) ([67f5f3f](https://github.com/context-dot-dev/context-php-sdk/commit/67f5f3fdc752160faeeaa9806e8d9ab82e2d8558))
* **scrape:** add phone-numbers prebuilt parser ([#1863](https://github.com/context-dot-dev/context-php-sdk/issues/1863)) ([67f5f3f](https://github.com/context-dot-dev/context-php-sdk/commit/67f5f3fdc752160faeeaa9806e8d9ab82e2d8558))
* **scrape:** list browser profiles and label them with descriptions ([#1914](https://github.com/context-dot-dev/context-php-sdk/issues/1914)) ([ebe345e](https://github.com/context-dot-dev/context-php-sdk/commit/ebe345e8bdf1e8dfee6cedf82266a0b63e5167b3))
* **search:** allow requesting a single result ([#1880](https://github.com/context-dot-dev/context-php-sdk/issues/1880)) ([ab8b5ad](https://github.com/context-dot-dev/context-php-sdk/commit/ab8b5ad1f7444e955682a684d3cfcad2bf56e890))

## [2.25.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.24.0...v2.25.0) (2026-10-14)


### Features

* **scrape:** add login profiles for authenticated scraping ([#1617](https://github.com/context-dot-dev/context-php-sdk/issues/1617)) ([7d15272](https://github.com/context-dot-dev/context-php-sdk/commit/7d1527244bfd65910ff1b5218a90f1a3fe10e7e9))
* **scrape:** add prebuilt Google Maps parsing ([#1824](https://github.com/context-dot-dev/context-php-sdk/issues/1824)) ([676935b](https://github.com/context-dot-dev/context-php-sdk/commit/676935bcfa53c6757e5f4a173eb564c5260cd91c))
* **web-search:** charge markdown per delivered page ([#1729](https://github.com/context-dot-dev/context-php-sdk/issues/1729)) ([7b5d377](https://github.com/context-dot-dev/context-php-sdk/commit/7b5d377f319e48f3f90bc25c5d241e8134a41e84))


### Documentation

* demonstrate scraping formats throughout README ([d9a2e77](https://github.com/context-dot-dev/context-php-sdk/commit/d9a2e77f6365f971cca2a2a4698d7a7b8d8e2df5))
* lead README with Context.dev capabilities ([9e2a320](https://github.com/context-dot-dev/context-php-sdk/commit/9e2a32094d3ec51fea384516f1bb3593bb50eaa4))
* reconcile custom scraping README with generated examples ([1eab959](https://github.com/context-dot-dev/context-php-sdk/commit/1eab9594826bb7af902afe6991d141c1057406f1))
* remove Stainless README attribution ([d8aad0e](https://github.com/context-dot-dev/context-php-sdk/commit/d8aad0e6868885592d5fa8f6a06d499420c9046e))

## [2.24.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.23.0...v2.24.0) (2026-10-07)


### Features

* **batches:** keep batch result files for 180 days ([#1638](https://github.com/context-dot-dev/context-php-sdk/issues/1638)) ([e405389](https://github.com/context-dot-dev/context-php-sdk/commit/e405389254ff8d8e1dcaba84bf8cc87ded0e8b47))
* **news:** add Google News sitemap feeds for 52 sites from the NEEDLE 4-star gaps ([#1612](https://github.com/context-dot-dev/context-php-sdk/issues/1612)) ([60a4cda](https://github.com/context-dot-dev/context-php-sdk/commit/60a4cdad3b34d083109fd5f3d12f4c9f768a2860))
* **search:** /web/search - for news results extend description with matching passages from article. ([96a96bc](https://github.com/context-dot-dev/context-php-sdk/commit/96a96bca0483734029eb7944eb5fa86806125517))


### Bug Fixes

* **answers:** keep page links for the agent and only cite URLs it actually saw ([#1571](https://github.com/context-dot-dev/context-php-sdk/issues/1571)) ([7bb0fb6](https://github.com/context-dot-dev/context-php-sdk/commit/7bb0fb6d1fe74ee3167bebe25e080adc4dccbeb9))
* **scrape:** keep the relevant sections of long pages for JSON extraction ([#1582](https://github.com/context-dot-dev/context-php-sdk/issues/1582)) ([94d4e26](https://github.com/context-dot-dev/context-php-sdk/commit/94d4e2614b2aa90d383f4d433314cc42c28ae47c))
* **search:** shorter default page-read budget and blocked-page codes for search results ([#1573](https://github.com/context-dot-dev/context-php-sdk/issues/1573)) ([f273525](https://github.com/context-dot-dev/context-php-sdk/commit/f273525a031a4ee125a1735407156c1d669518ec))

## [2.23.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.22.0...v2.23.0) (2026-09-30)


### Features

* **logs:** serve request logs at /org/logs ([#1442](https://github.com/context-dot-dev/context-php-sdk/issues/1442)) ([05a31c0](https://github.com/context-dot-dev/context-php-sdk/commit/05a31c05ede4f893574363d63c53ceef6158ff42))
* **scrape:** accept documents up to 50 MB ([#1436](https://github.com/context-dot-dev/context-php-sdk/issues/1436)) ([03bdf33](https://github.com/context-dot-dev/context-php-sdk/commit/03bdf33ebdb935dd91970b830df8afefe8515afd))
* **scrape:** add productParams.dedupeImages, always run product AI fallback ([#1423](https://github.com/context-dot-dev/context-php-sdk/issues/1423)) ([9230c1f](https://github.com/context-dot-dev/context-php-sdk/commit/9230c1f04bf72130184d957b5cb193bda1f196fe))
* **scrape:** default POST /web/scrape deadline to 90s ([#1428](https://github.com/context-dot-dev/context-php-sdk/issues/1428)) ([794c2b8](https://github.com/context-dot-dev/context-php-sdk/commit/794c2b8513610713eaa3e41da6dbe853911a0fca))


### Bug Fixes

* **api:** derive OpenAPI request docs from runtime Zod schemas ([#1421](https://github.com/context-dot-dev/context-php-sdk/issues/1421)) ([5f5c90c](https://github.com/context-dot-dev/context-php-sdk/commit/5f5c90c6fd9a9c697389a4bd81fb49c47f796a1c))

## [2.22.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.21.0...v2.22.0) (2026-09-29)


### Features

* **answers:** route people and company research with faster answers ([#1336](https://github.com/context-dot-dev/context-php-sdk/issues/1336)) ([866978e](https://github.com/context-dot-dev/context-php-sdk/commit/866978e892740f9ca0745fc5917b56434eac9c31))
* **api:** explain failed scrape outputs and fix agent-reported bugs ([#1360](https://github.com/context-dot-dev/context-php-sdk/issues/1360)) ([8fba002](https://github.com/context-dot-dev/context-php-sdk/commit/8fba002126972e9a3fc90d72c75f74c86c164b72))
* **monitors:** support browser actions on page monitors ([#1365](https://github.com/context-dot-dev/context-php-sdk/issues/1365)) ([32384cc](https://github.com/context-dot-dev/context-php-sdk/commit/32384cc00b8cb09fb1c58e3f92c9111ad51f21f2))
* **scrape:** default cache age to three days and allow one year ([#1339](https://github.com/context-dot-dev/context-php-sdk/issues/1339)) ([134cfc3](https://github.com/context-dot-dev/context-php-sdk/commit/134cfc320ecda323052695e7143a1aaa7d68e02f))
* **search:** add highlights to web search and bill page reads per 10 results ([#1387](https://github.com/context-dot-dev/context-php-sdk/issues/1387)) ([88cf8ce](https://github.com/context-dot-dev/context-php-sdk/commit/88cf8ce6703a899fe85fa1ad3c5bdfee647f2d46))
* **web-search:** extend page cache defaults ([#1408](https://github.com/context-dot-dev/context-php-sdk/issues/1408)) ([d945187](https://github.com/context-dot-dev/context-php-sdk/commit/d945187741c1f3e3d56ca622444689181d4e04d5))


### Bug Fixes

* **api:** document search domain limits and clarify scrape parameter errors ([#1388](https://github.com/context-dot-dev/context-php-sdk/issues/1388)) ([902c4b8](https://github.com/context-dot-dev/context-php-sdk/commit/902c4b8fedf7ca4b5325729db86f10c0392c82ac))
* **scrape:** resolve extracted URLs from source references ([#1333](https://github.com/context-dot-dev/context-php-sdk/issues/1333)) ([1851497](https://github.com/context-dot-dev/context-php-sdk/commit/18514975a28f662852ae1e2d3f8b8974fec7b382))


### Documentation

* **openapi:** complete concise API reference metadata ([#1329](https://github.com/context-dot-dev/context-php-sdk/issues/1329)) ([8369026](https://github.com/context-dot-dev/context-php-sdk/commit/8369026451b92d42ea23d034f4d8b8b12fd9cfcb))
* **scrape:** rename endpoint to Scrape Anything ([#1341](https://github.com/context-dot-dev/context-php-sdk/issues/1341)) ([cfcbe9a](https://github.com/context-dot-dev/context-php-sdk/commit/cfcbe9a6cea2d498b18fb02b51f079f2917f2eab))

## [2.21.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.20.0...v2.21.0) (2026-09-27)


### Features

* **feedback:** add agent feedback endpoint ([#1322](https://github.com/context-dot-dev/context-php-sdk/issues/1322)) ([8bb51de](https://github.com/context-dot-dev/context-php-sdk/commit/8bb51de6f9456d075f6e03062c25843331bf5552))
* **highlights:** preserve Markdown structure in scrape excerpts ([#1236](https://github.com/context-dot-dev/context-php-sdk/issues/1236)) ([7457b0c](https://github.com/context-dot-dev/context-php-sdk/commit/7457b0cad906fb8ce71390c83ea7ae2134787e85))
* **scrape:** enable highlights with zero data retention ([#1246](https://github.com/context-dot-dev/context-php-sdk/issues/1246)) ([f6d33eb](https://github.com/context-dot-dev/context-php-sdk/commit/f6d33eb0bd87669ad4f473b45e034272756aa734))


### Bug Fixes

* **openapi:** document exclusive news filters ([#1265](https://github.com/context-dot-dev/context-php-sdk/issues/1265)) ([241eb97](https://github.com/context-dot-dev/context-php-sdk/commit/241eb97cbf38427274921825c3c8155e144a269f))
* **scrape:** only flag partial success when a requested format succeeds ([#1325](https://github.com/context-dot-dev/context-php-sdk/issues/1325)) ([11abd66](https://github.com/context-dot-dev/context-php-sdk/commit/11abd66d9e1ed2a73bc37fe888b2102c6970b8bd))
* **scrape:** preserve successful formats when other outputs fail ([#1263](https://github.com/context-dot-dev/context-php-sdk/issues/1263)) ([d98ef55](https://github.com/context-dot-dev/context-php-sdk/commit/d98ef55227a0fa6bb383588bfdfd1453538be5dd))
* **scrape:** retain highlight headings only when needed ([#1245](https://github.com/context-dot-dev/context-php-sdk/issues/1245)) ([c6b0b8c](https://github.com/context-dot-dev/context-php-sdk/commit/c6b0b8c00d780d5204c650f8a21a6de9f3057472))

## [2.20.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.19.0...v2.20.0) (2026-09-23)


### Features

* **answers:** add live web research with fast and ultra modes ([#954](https://github.com/context-dot-dev/context-php-sdk/issues/954)) ([5f7df63](https://github.com/context-dot-dev/context-php-sdk/commit/5f7df635b6dec3bf018860d5581f142079a43900))
* **api-keys:** enforce scoped API key permissions ([#1038](https://github.com/context-dot-dev/context-php-sdk/issues/1038)) ([22e1313](https://github.com/context-dot-dev/context-php-sdk/commit/22e13131155ea56eaf966856266bffdfd5c9f5bd))
* **api:** api update ([b782fd5](https://github.com/context-dot-dev/context-php-sdk/commit/b782fd576bf2d36a999c25d99c37c2ed5ffde217))
* **api:** api update ([251478e](https://github.com/context-dot-dev/context-php-sdk/commit/251478ecc8e0ea5db2ce136aa9c78b84b775543c))
* **api:** api update ([84e2387](https://github.com/context-dot-dev/context-php-sdk/commit/84e23875b946b62c378ddd8f4f3c70c76e3bba47))
* **api:** api update ([3dbbac2](https://github.com/context-dot-dev/context-php-sdk/commit/3dbbac273b81d666b1dc7584e125bd5ce0ba3d9a))
* **api:** api update ([6884bcc](https://github.com/context-dot-dev/context-php-sdk/commit/6884bccdb59931c30a1778e0ce6dfe8566eac781))
* **api:** api update ([12c8df5](https://github.com/context-dot-dev/context-php-sdk/commit/12c8df51b59e9fefe8ebf3dd17ee2ddbc8ef3af7))
* **api:** api update ([5f91017](https://github.com/context-dot-dev/context-php-sdk/commit/5f910173f3c49527bd7d5408a198885b11c4fd29))
* **api:** api update ([d3850f6](https://github.com/context-dot-dev/context-php-sdk/commit/d3850f664710af378454958f6b35c3512dd1be5d))
* **api:** api update ([4da1136](https://github.com/context-dot-dev/context-php-sdk/commit/4da11366e88ecc0fb25ecc230ce91927c969dd50))
* **api:** api update ([9c6bfd1](https://github.com/context-dot-dev/context-php-sdk/commit/9c6bfd1c14cdb0394a17f4d26c005c902b365a1e))
* **api:** api update ([0e1448d](https://github.com/context-dot-dev/context-php-sdk/commit/0e1448d609afec7df8d16031c39922d6b8cc5cba))
* **api:** api update ([2f3a923](https://github.com/context-dot-dev/context-php-sdk/commit/2f3a923880a205a86d61f10d2aad236496f56144))
* **api:** api update ([ff6e987](https://github.com/context-dot-dev/context-php-sdk/commit/ff6e9870b85a7e2c9b6f88928ae9fd3ab0af5d4b))
* **api:** api update ([1b83bad](https://github.com/context-dot-dev/context-php-sdk/commit/1b83bad5cc2fec1d3659f6109fc6b7ce30446add))
* **api:** api update ([5932741](https://github.com/context-dot-dev/context-php-sdk/commit/5932741da1376f8eba94cb6736f356efc8d9e455))
* **api:** api update ([985cbbd](https://github.com/context-dot-dev/context-php-sdk/commit/985cbbd5032c78418d6235faf14641dfe3782cb4))
* **api:** api update ([dd60dca](https://github.com/context-dot-dev/context-php-sdk/commit/dd60dca30260506e86c70a674f10e9892788109b))
* **api:** api update ([841bd43](https://github.com/context-dot-dev/context-php-sdk/commit/841bd435edb55d3539afb1162993ac28c427fcd0))
* **api:** api update ([3797497](https://github.com/context-dot-dev/context-php-sdk/commit/3797497dd171a1b3b6ca8260ea34c0e6bccda217))
* **api:** api update ([1d85418](https://github.com/context-dot-dev/context-php-sdk/commit/1d8541856e8aab69cf19e207dbb8984aea0bf686))
* **api:** api update ([76e2e1a](https://github.com/context-dot-dev/context-php-sdk/commit/76e2e1ac2a08536679a582f8cd5807a1eab8349a))
* **api:** api update ([c244d40](https://github.com/context-dot-dev/context-php-sdk/commit/c244d408ae90844b902d0efd9bca304e115f4880))
* **api:** api update ([b59e9c6](https://github.com/context-dot-dev/context-php-sdk/commit/b59e9c6dc3fcfd6009c0446923fd637f4f061cc6))
* **api:** api update ([dfc48ee](https://github.com/context-dot-dev/context-php-sdk/commit/dfc48eeff2f2d8bcbdbe8943c50fa60621196e30))
* **api:** api update ([dd8d83a](https://github.com/context-dot-dev/context-php-sdk/commit/dd8d83aebc6aad41b51ce8781ac6608d6ac1c017))
* **api:** api update ([ead89a6](https://github.com/context-dot-dev/context-php-sdk/commit/ead89a68d802e28bce49e8fbbecd9afbd064abfc))
* **api:** api update ([61f098d](https://github.com/context-dot-dev/context-php-sdk/commit/61f098d3e54db1a7ed6e927cfd0a4b036ceb97c9))
* **api:** api update ([010f4c0](https://github.com/context-dot-dev/context-php-sdk/commit/010f4c0c535137516b46f722b1d768422d4107b8))
* **api:** api update ([b81393a](https://github.com/context-dot-dev/context-php-sdk/commit/b81393a0e2ad8b2e184555a4cbefff55c9f78085))
* **api:** api update ([31e96ec](https://github.com/context-dot-dev/context-php-sdk/commit/31e96ec38f5746807e2d0bb2a58d5fee86e628c9))
* **api:** api update ([c0beeca](https://github.com/context-dot-dev/context-php-sdk/commit/c0beecafa76546b693bc4fc21ba2a5d866c3a800))
* **api:** api update ([4545026](https://github.com/context-dot-dev/context-php-sdk/commit/454502638c42c3f616a4b05182ccfadbedc4094e))
* **api:** api update ([ea009c4](https://github.com/context-dot-dev/context-php-sdk/commit/ea009c4ebae36d4f2fbe2bf2bccce55f0148dfe8))
* **api:** api update ([8e18458](https://github.com/context-dot-dev/context-php-sdk/commit/8e18458a35402f1b085547b472601a563c77ae5b))
* **api:** api update ([1399297](https://github.com/context-dot-dev/context-php-sdk/commit/13992978b08998d403e9dada6abf5df6b44841c3))
* **api:** api update ([5f6925d](https://github.com/context-dot-dev/context-php-sdk/commit/5f6925d87d9adf3fa204e2707429b82905196549))
* **api:** api update ([0b9b38e](https://github.com/context-dot-dev/context-php-sdk/commit/0b9b38e55a8c52f6aca3b191fdc59d5856a6de32))
* **api:** api update ([5889365](https://github.com/context-dot-dev/context-php-sdk/commit/588936589a271abf52be663cd4e6c94f0e4a6255))
* **api:** api update ([70de3e2](https://github.com/context-dot-dev/context-php-sdk/commit/70de3e2d6f801f5f91b2c6eac2d49ab758d56a4c))
* **api:** api update ([4379e97](https://github.com/context-dot-dev/context-php-sdk/commit/4379e97f952247e5c473b0c8bba5790ea2b352f9))
* **api:** api update ([50c3528](https://github.com/context-dot-dev/context-php-sdk/commit/50c35289242fd7e81f8a60614506fe5fc9984b6d))
* **api:** api update ([14b65ba](https://github.com/context-dot-dev/context-php-sdk/commit/14b65ba7875c717bb23af5a2e980218b3ad93161))
* **api:** api update ([7638330](https://github.com/context-dot-dev/context-php-sdk/commit/7638330d9020cc4ba1326845700619d110dffe54))
* **api:** api update ([efb4692](https://github.com/context-dot-dev/context-php-sdk/commit/efb469262cfa86a8b362131a90c0ccacabf3e7c9))
* **api:** api update ([5e090db](https://github.com/context-dot-dev/context-php-sdk/commit/5e090db2c8b5430cf5818984c928831952dcbb32))
* **api:** api update ([3503b7b](https://github.com/context-dot-dev/context-php-sdk/commit/3503b7b911e5e6992406040ecb82c6d8f7711243))
* **api:** api update ([5b92377](https://github.com/context-dot-dev/context-php-sdk/commit/5b9237711f3ad827a51e6166d71e69fab8fd37dd))
* **api:** api update ([a109b94](https://github.com/context-dot-dev/context-php-sdk/commit/a109b94c372f554a6f9d6c669dd01fc3afe37c85))
* **api:** api update ([fc46359](https://github.com/context-dot-dev/context-php-sdk/commit/fc4635910c2035f4edffb817e4a7259b82e1c39c))
* **api:** api update ([b6570c0](https://github.com/context-dot-dev/context-php-sdk/commit/b6570c0cad69d665d2cce99f57c2b85fb6ff408e))
* **api:** api update ([61d8ed4](https://github.com/context-dot-dev/context-php-sdk/commit/61d8ed4cb6be1d1c2caad265f97987b5e93f620d))
* **api:** api update ([16b3c1e](https://github.com/context-dot-dev/context-php-sdk/commit/16b3c1efb31c9d1da12ab3a2a5e65f4bfcd74247))
* **api:** api update ([b96c262](https://github.com/context-dot-dev/context-php-sdk/commit/b96c26218eb833e9227dee9551ee9eb2b94b9abd))
* **api:** api update ([4589097](https://github.com/context-dot-dev/context-php-sdk/commit/45890973be2637f7e69fb82cc5b5e52840420ca1))
* **api:** api update ([b635a05](https://github.com/context-dot-dev/context-php-sdk/commit/b635a0588edc056550fbf1ddce2a239f4b4b29b2))
* **api:** api update ([f7a3ee5](https://github.com/context-dot-dev/context-php-sdk/commit/f7a3ee5f797c5bd286293a69db0b50cd402d56fe))
* **api:** api update ([787f92f](https://github.com/context-dot-dev/context-php-sdk/commit/787f92feb6e1fb84d0661b5ae60cf12981b4f558))
* **api:** api update ([e99ca05](https://github.com/context-dot-dev/context-php-sdk/commit/e99ca05a38a1c1ceaf20a572a306d2ac550498d2))
* **api:** api update ([df50f08](https://github.com/context-dot-dev/context-php-sdk/commit/df50f08fb5e0eb21378598088d745bc3ebd6b1dd))
* **api:** api update ([8d1b848](https://github.com/context-dot-dev/context-php-sdk/commit/8d1b84827184cc37a49fa3c532e21c16fa7dbc47))
* **api:** api update ([e984607](https://github.com/context-dot-dev/context-php-sdk/commit/e984607de54b77c8cd7991636bc1c5d95ca42e1e))
* **api:** enable ZDR on remaining AI endpoints via OpenAI ([#1099](https://github.com/context-dot-dev/context-php-sdk/issues/1099)) ([133be34](https://github.com/context-dot-dev/context-php-sdk/commit/133be34fbabf9ee38341369a40c49fb9e6ea042f))
* **api:** manual updates ([3771cd3](https://github.com/context-dot-dev/context-php-sdk/commit/3771cd3b5c34b4fc205ae37d4e97f5696e4bef34))
* **api:** manual updates ([7de1574](https://github.com/context-dot-dev/context-php-sdk/commit/7de1574a2177b6842269fdd4f453f4e5829557fb))
* **api:** manual updates ([5a35e94](https://github.com/context-dot-dev/context-php-sdk/commit/5a35e9456fbed83f7a6b96ee69c1443974246d2c))
* **api:** manual updates ([899b0c9](https://github.com/context-dot-dev/context-php-sdk/commit/899b0c946eb9d92294f5d0b5d3ef2d1c50f8ac20))
* **api:** manual updates ([e6af5a4](https://github.com/context-dot-dev/context-php-sdk/commit/e6af5a4a974d252d12b03fa44e0e4258dd217412))
* **api:** manual updates ([9e19712](https://github.com/context-dot-dev/context-php-sdk/commit/9e19712ccb456f95249e56ed34f3c7369536192d))
* **api:** manual updates ([33c37e5](https://github.com/context-dot-dev/context-php-sdk/commit/33c37e56e87ef187161361879db3cc25c12e663e))
* **api:** manual updates ([d3c55dc](https://github.com/context-dot-dev/context-php-sdk/commit/d3c55dc909d9431595788c4e140a608e7cea5c5d))
* **api:** manual updates ([d1b85dd](https://github.com/context-dot-dev/context-php-sdk/commit/d1b85ddef694ea143f27b352a9bca54f77b07512))
* **api:** manual updates ([af06555](https://github.com/context-dot-dev/context-php-sdk/commit/af065558a8581b19ce46dd87f3e2809d436216e4))
* **api:** manual updates ([ccdd487](https://github.com/context-dot-dev/context-php-sdk/commit/ccdd487df0a216fc3a1aa25d636e14883c9b3331))
* **api:** return request_id on every response ([ad2cd5c](https://github.com/context-dot-dev/context-php-sdk/commit/ad2cd5c05480b70e58f9f60685adeac3028aa410))
* **api:** unify timeout configuration and return partial results ([#1030](https://github.com/context-dot-dev/context-php-sdk/issues/1030)) ([65009da](https://github.com/context-dot-dev/context-php-sdk/commit/65009da2a653b2e4fd9f8fb1f2606d6ce6ecd58f))
* **billing:** charge for 404s and skip fraud accounting ([#1152](https://github.com/context-dot-dev/context-php-sdk/issues/1152)) ([780b335](https://github.com/context-dot-dev/context-php-sdk/commit/780b335c451883490d44a76e67f1aebad4cd1596))
* initial stlc build ([c21c1eb](https://github.com/context-dot-dev/context-php-sdk/commit/c21c1ebf2ab3db0e2b8eae00a518a4fb5eb90106))
* **logs:** expose request log endpoints in SDKs ([#1025](https://github.com/context-dot-dev/context-php-sdk/issues/1025)) ([222b53a](https://github.com/context-dot-dev/context-php-sdk/commit/222b53a1f02d7b5e30a82fa3d27082c07a831ed5))
* **monitors:** add page selector filters ([#1037](https://github.com/context-dot-dev/context-php-sdk/issues/1037)) ([ba3ef54](https://github.com/context-dot-dev/context-php-sdk/commit/ba3ef54919ec64356568d4c6e16a2838a8cb3ebb))
* **products:** extract ProductGroup variants with images ([#1124](https://github.com/context-dot-dev/context-php-sdk/issues/1124)) ([eae00ad](https://github.com/context-dot-dev/context-php-sdk/commit/eae00ad91bb3dd7cd87f3c739598ee1c9f6c72dc))
* **scrape:** add cache age support to byte downloads ([#1171](https://github.com/context-dot-dev/context-php-sdk/issues/1171)) ([c8c9ed3](https://github.com/context-dot-dev/context-php-sdk/commit/c8c9ed3873fa84a4c61e1f8748f9009377aeeb76))
* **scrape:** add CSS extraction rules to HTML scraping ([#1146](https://github.com/context-dot-dev/context-php-sdk/issues/1146)) ([3f110e4](https://github.com/context-dot-dev/context-php-sdk/commit/3f110e410162d35f640adae429851852633eb603))
* **scrape:** add highlights format to POST /web/scrape ([#1210](https://github.com/context-dot-dev/context-php-sdk/issues/1210)) ([89485cb](https://github.com/context-dot-dev/context-php-sdk/commit/89485cb5b736a6f5f898ac8a5ec1b9fa9e23b776))
* **scrape:** add json output format to POST /web/scrape ([#1213](https://github.com/context-dot-dev/context-php-sdk/issues/1213)) ([babaf1d](https://github.com/context-dot-dev/context-php-sdk/commit/babaf1d3dbf107b12b63008391ddc5e2a3288011))
* **scrape:** add product extraction format to POST /web/scrape ([#1212](https://github.com/context-dot-dev/context-php-sdk/issues/1212)) ([d4ad692](https://github.com/context-dot-dev/context-php-sdk/commit/d4ad6928e878f0259daac8bb4598b01124195693))
* **scrape:** add unified scrape API ([#1182](https://github.com/context-dot-dev/context-php-sdk/issues/1182)) ([7de59fc](https://github.com/context-dot-dev/context-php-sdk/commit/7de59fc620ff26f9ba6373bbdb62a69521d2ff57))
* **scrape:** align timeout options and public SDK methods ([#1207](https://github.com/context-dot-dev/context-php-sdk/issues/1207)) ([42e8a3d](https://github.com/context-dot-dev/context-php-sdk/commit/42e8a3d0a05191157857741f8df4b7b4bdb13d92))
* **scrape:** support country for image scraping ([#1172](https://github.com/context-dot-dev/context-php-sdk/issues/1172)) ([c8c9ed3](https://github.com/context-dot-dev/context-php-sdk/commit/c8c9ed3873fa84a4c61e1f8748f9009377aeeb76))
* **scrape:** support custom screenshot headers ([#1169](https://github.com/context-dot-dev/context-php-sdk/issues/1169)) ([ac70e57](https://github.com/context-dot-dev/context-php-sdk/commit/ac70e57b21323850343b2711be98c5c046afa648))
* **scrape:** support waitForMs for byte downloads ([#1170](https://github.com/context-dot-dev/context-php-sdk/issues/1170)) ([a270ff4](https://github.com/context-dot-dev/context-php-sdk/commit/a270ff4334781f06ccdd227ca2d2978287eb66f7))
* **sitemap:** add subdomain discovery ([4c7527b](https://github.com/context-dot-dev/context-php-sdk/commit/4c7527bb1078312bf9ccb96905fa2145e6e6b062))
* **stlc:** configurable CI runner and private-production-repo support in workflow templates ([ffd1499](https://github.com/context-dot-dev/context-php-sdk/commit/ffd14997114f4bfc701996334a6d39a479f17b2f))
* **web:** add raw bytes scraping endpoint ([#1081](https://github.com/context-dot-dev/context-php-sdk/issues/1081)) ([c9949f9](https://github.com/context-dot-dev/context-php-sdk/commit/c9949f9cb164200882e44e73ed80dff9ccfe7884))
* **web:** add URL-based scrape screenshot endpoint ([#1150](https://github.com/context-dot-dev/context-php-sdk/issues/1150)) ([25b9c1c](https://github.com/context-dot-dev/context-php-sdk/commit/25b9c1c2d6e48ff938a57342a7a9550366300991))
* **webhooks:** add configurable retries and manual replay ([aa77746](https://github.com/context-dot-dev/context-php-sdk/commit/aa777466766153ec04c4e70c4a82b0278bd49f81))
* **webhooks:** simplify delivery APIs ([8b4861b](https://github.com/context-dot-dev/context-php-sdk/commit/8b4861b53f95a3822b7f3178b53610677dc9d393))


### Bug Fixes

* **api:** guarantee search descriptions and align response types ([#1089](https://github.com/context-dot-dev/context-php-sdk/issues/1089)) ([a12acad](https://github.com/context-dot-dev/context-php-sdk/commit/a12acadba0f6ee2651313d772b1b45e85dfeb6aa))
* **api:** honour maxAgeMs=0 on brand retrieve, styleguide and fonts endpoints ([#998](https://github.com/context-dot-dev/context-php-sdk/issues/998)) ([2854d7c](https://github.com/context-dot-dev/context-php-sdk/commit/2854d7cfeb81a801717099b3d9e5e04d80dadb2e))
* **api:** lower partial scrape timeout minimum to five seconds ([#1118](https://github.com/context-dot-dev/context-php-sdk/issues/1118)) ([c6c30a3](https://github.com/context-dot-dev/context-php-sdk/commit/c6c30a34d8c6d1f64d65306d17ec5214812c2c94))
* **api:** reject timeoutMS too short for waitForMs ([f48fa21](https://github.com/context-dot-dev/context-php-sdk/commit/f48fa21836c263354e256d157304f321fb70104b))
* **scrape:** reuse legacy caches across all output formats ([#1197](https://github.com/context-dot-dev/context-php-sdk/issues/1197)) ([424354f](https://github.com/context-dot-dev/context-php-sdk/commit/424354f8c9b4fff8316c20f1a345ffca269831af))
* **webhooks:** format Slack webhook notifications ([#1045](https://github.com/context-dot-dev/context-php-sdk/issues/1045)) ([b936e81](https://github.com/context-dot-dev/context-php-sdk/commit/b936e8167831ae89856fc1cdb2f17343a7401ca0))


### Chores

* configure new SDK language ([99718fc](https://github.com/context-dot-dev/context-php-sdk/commit/99718fc516e6729428e569fa4bcfa8383ab1e298))
* **internal:** codegen related update ([dc83cc4](https://github.com/context-dot-dev/context-php-sdk/commit/dc83cc446beff270d9352e6962eec7541219a691))
* **internal:** codegen related update ([a1ec0f0](https://github.com/context-dot-dev/context-php-sdk/commit/a1ec0f0938eef801f1d08821904a5c2dba617583))
* release 2.17.1 ([3d1d54e](https://github.com/context-dot-dev/context-php-sdk/commit/3d1d54e3502d0a6ad110b978cc7a3b764abe6536))
* update SDK settings ([f2a0d39](https://github.com/context-dot-dev/context-php-sdk/commit/f2a0d3925603e5877bf5e628b5e9a6228abb25fe))

## [2.19.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.18.0...v2.19.0) (2026-09-22)


### Features

* **billing:** charge for 404s and skip fraud accounting ([#1152](https://github.com/context-dot-dev/context-php-sdk/issues/1152)) ([780b335](https://github.com/context-dot-dev/context-php-sdk/commit/780b335c451883490d44a76e67f1aebad4cd1596))
* **scrape:** add cache age support to byte downloads ([#1171](https://github.com/context-dot-dev/context-php-sdk/issues/1171)) ([c8c9ed3](https://github.com/context-dot-dev/context-php-sdk/commit/c8c9ed3873fa84a4c61e1f8748f9009377aeeb76))
* **scrape:** add unified scrape API ([#1182](https://github.com/context-dot-dev/context-php-sdk/issues/1182)) ([7de59fc](https://github.com/context-dot-dev/context-php-sdk/commit/7de59fc620ff26f9ba6373bbdb62a69521d2ff57))
* **scrape:** align timeout options and public SDK methods ([#1207](https://github.com/context-dot-dev/context-php-sdk/issues/1207)) ([42e8a3d](https://github.com/context-dot-dev/context-php-sdk/commit/42e8a3d0a05191157857741f8df4b7b4bdb13d92))
* **scrape:** support country for image scraping ([#1172](https://github.com/context-dot-dev/context-php-sdk/issues/1172)) ([c8c9ed3](https://github.com/context-dot-dev/context-php-sdk/commit/c8c9ed3873fa84a4c61e1f8748f9009377aeeb76))
* **scrape:** support custom screenshot headers ([#1169](https://github.com/context-dot-dev/context-php-sdk/issues/1169)) ([ac70e57](https://github.com/context-dot-dev/context-php-sdk/commit/ac70e57b21323850343b2711be98c5c046afa648))
* **scrape:** support waitForMs for byte downloads ([#1170](https://github.com/context-dot-dev/context-php-sdk/issues/1170)) ([a270ff4](https://github.com/context-dot-dev/context-php-sdk/commit/a270ff4334781f06ccdd227ca2d2978287eb66f7))


### Bug Fixes

* **scrape:** reuse legacy caches across all output formats ([#1197](https://github.com/context-dot-dev/context-php-sdk/issues/1197)) ([424354f](https://github.com/context-dot-dev/context-php-sdk/commit/424354f8c9b4fff8316c20f1a345ffca269831af))

## [2.18.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.17.1...v2.18.0) (2026-09-18)


### Features

* **api:** enable ZDR on remaining AI endpoints via OpenAI ([#1099](https://github.com/context-dot-dev/context-php-sdk/issues/1099)) ([133be34](https://github.com/context-dot-dev/context-php-sdk/commit/133be34fbabf9ee38341369a40c49fb9e6ea042f))
* **products:** extract ProductGroup variants with images ([#1124](https://github.com/context-dot-dev/context-php-sdk/issues/1124)) ([eae00ad](https://github.com/context-dot-dev/context-php-sdk/commit/eae00ad91bb3dd7cd87f3c739598ee1c9f6c72dc))
* **scrape:** add CSS extraction rules to HTML scraping ([#1146](https://github.com/context-dot-dev/context-php-sdk/issues/1146)) ([3f110e4](https://github.com/context-dot-dev/context-php-sdk/commit/3f110e410162d35f640adae429851852633eb603))
* **web:** add URL-based scrape screenshot endpoint ([#1150](https://github.com/context-dot-dev/context-php-sdk/issues/1150)) ([25b9c1c](https://github.com/context-dot-dev/context-php-sdk/commit/25b9c1c2d6e48ff938a57342a7a9550366300991))


### Bug Fixes

* **api:** lower partial scrape timeout minimum to five seconds ([#1118](https://github.com/context-dot-dev/context-php-sdk/issues/1118)) ([c6c30a3](https://github.com/context-dot-dev/context-php-sdk/commit/c6c30a34d8c6d1f64d65306d17ec5214812c2c94))

## [2.17.1](https://github.com/context-dot-dev/context-php-sdk/compare/v2.17.0...v2.17.1) (2026-09-15)


### Bug Fixes

* **api:** guarantee search descriptions and align response types ([#1089](https://github.com/context-dot-dev/context-php-sdk/issues/1089)) ([a12acad](https://github.com/context-dot-dev/context-php-sdk/commit/a12acadba0f6ee2651313d772b1b45e85dfeb6aa))

## [2.17.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.16.0...v2.17.0) (2026-09-15)


### Features

* **answers:** add live web research with fast and ultra modes ([#954](https://github.com/context-dot-dev/context-php-sdk/issues/954)) ([5f7df63](https://github.com/context-dot-dev/context-php-sdk/commit/5f7df635b6dec3bf018860d5581f142079a43900))
* **api-keys:** enforce scoped API key permissions ([#1038](https://github.com/context-dot-dev/context-php-sdk/issues/1038)) ([22e1313](https://github.com/context-dot-dev/context-php-sdk/commit/22e13131155ea56eaf966856266bffdfd5c9f5bd))
* **api:** unify timeout configuration and return partial results ([#1030](https://github.com/context-dot-dev/context-php-sdk/issues/1030)) ([65009da](https://github.com/context-dot-dev/context-php-sdk/commit/65009da2a653b2e4fd9f8fb1f2606d6ce6ecd58f))
* **monitors:** add page selector filters ([#1037](https://github.com/context-dot-dev/context-php-sdk/issues/1037)) ([ba3ef54](https://github.com/context-dot-dev/context-php-sdk/commit/ba3ef54919ec64356568d4c6e16a2838a8cb3ebb))
* **web:** add raw bytes scraping endpoint ([#1081](https://github.com/context-dot-dev/context-php-sdk/issues/1081)) ([c9949f9](https://github.com/context-dot-dev/context-php-sdk/commit/c9949f9cb164200882e44e73ed80dff9ccfe7884))


### Bug Fixes

* **api:** honour maxAgeMs=0 on brand retrieve, styleguide and fonts endpoints ([#998](https://github.com/context-dot-dev/context-php-sdk/issues/998)) ([2854d7c](https://github.com/context-dot-dev/context-php-sdk/commit/2854d7cfeb81a801717099b3d9e5e04d80dadb2e))
* **webhooks:** format Slack webhook notifications ([#1045](https://github.com/context-dot-dev/context-php-sdk/issues/1045)) ([b936e81](https://github.com/context-dot-dev/context-php-sdk/commit/b936e8167831ae89856fc1cdb2f17343a7401ca0))

## [2.16.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.15.0...v2.16.0) (2026-09-11)


### Features

* **api:** return request_id on every response ([ad2cd5c](https://github.com/context-dot-dev/context-php-sdk/commit/ad2cd5c05480b70e58f9f60685adeac3028aa410))
* **logs:** expose request log endpoints in SDKs ([#1025](https://github.com/context-dot-dev/context-php-sdk/issues/1025)) ([222b53a](https://github.com/context-dot-dev/context-php-sdk/commit/222b53a1f02d7b5e30a82fa3d27082c07a831ed5))


### Bug Fixes

* **api:** reject timeoutMS too short for waitForMs ([f48fa21](https://github.com/context-dot-dev/context-php-sdk/commit/f48fa21836c263354e256d157304f321fb70104b))

## [2.15.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.14.0...v2.15.0) (2026-09-08)


### Features

* **webhooks:** add configurable retries and manual replay ([aa77746](https://github.com/context-dot-dev/context-php-sdk/commit/aa777466766153ec04c4e70c4a82b0278bd49f81))
* **webhooks:** simplify delivery APIs ([8b4861b](https://github.com/context-dot-dev/context-php-sdk/commit/8b4861b53f95a3822b7f3178b53610677dc9d393))

## [2.14.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.13.0...v2.14.0) (2026-09-03)


### Features

* **sitemap:** add subdomain discovery ([4c7527b](https://github.com/context-dot-dev/context-php-sdk/commit/4c7527bb1078312bf9ccb96905fa2145e6e6b062))

## [2.13.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.12.0...v2.13.0) (2026-08-27)


### Features

* initial stlc build ([c21c1eb](https://github.com/context-dot-dev/context-php-sdk/commit/c21c1ebf2ab3db0e2b8eae00a518a4fb5eb90106))

## 2.12.0 (2026-08-23)

Full Changelog: [v2.11.0...v2.12.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.11.0...v2.12.0)

### Features

* **api:** api update ([b782fd5](https://github.com/context-dot-dev/context-php-sdk/commit/b782fd576bf2d36a999c25d99c37c2ed5ffde217))
* **api:** api update ([251478e](https://github.com/context-dot-dev/context-php-sdk/commit/251478ecc8e0ea5db2ce136aa9c78b84b775543c))
* **api:** api update ([84e2387](https://github.com/context-dot-dev/context-php-sdk/commit/84e23875b946b62c378ddd8f4f3c70c76e3bba47))
* **api:** api update ([3dbbac2](https://github.com/context-dot-dev/context-php-sdk/commit/3dbbac273b81d666b1dc7584e125bd5ce0ba3d9a))

## 2.11.0 (2026-08-18)

Full Changelog: [v2.10.0...v2.11.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.10.0...v2.11.0)

### Features

* **api:** api update ([6884bcc](https://github.com/context-dot-dev/context-php-sdk/commit/6884bccdb59931c30a1778e0ce6dfe8566eac781))
* **api:** api update ([12c8df5](https://github.com/context-dot-dev/context-php-sdk/commit/12c8df51b59e9fefe8ebf3dd17ee2ddbc8ef3af7))
* **api:** api update ([5f91017](https://github.com/context-dot-dev/context-php-sdk/commit/5f910173f3c49527bd7d5408a198885b11c4fd29))


### Chores

* **internal:** codegen related update ([dc83cc4](https://github.com/context-dot-dev/context-php-sdk/commit/dc83cc446beff270d9352e6962eec7541219a691))

## 2.10.0 (2026-08-17)

Full Changelog: [v2.9.0...v2.10.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.9.0...v2.10.0)

### Features

* **api:** api update ([d3850f6](https://github.com/context-dot-dev/context-php-sdk/commit/d3850f664710af378454958f6b35c3512dd1be5d))
* **api:** api update ([4da1136](https://github.com/context-dot-dev/context-php-sdk/commit/4da11366e88ecc0fb25ecc230ce91927c969dd50))
* **api:** api update ([9c6bfd1](https://github.com/context-dot-dev/context-php-sdk/commit/9c6bfd1c14cdb0394a17f4d26c005c902b365a1e))
* **api:** api update ([0e1448d](https://github.com/context-dot-dev/context-php-sdk/commit/0e1448d609afec7df8d16031c39922d6b8cc5cba))
* **api:** api update ([2f3a923](https://github.com/context-dot-dev/context-php-sdk/commit/2f3a923880a205a86d61f10d2aad236496f56144))
* **api:** manual updates ([3771cd3](https://github.com/context-dot-dev/context-php-sdk/commit/3771cd3b5c34b4fc205ae37d4e97f5696e4bef34))


### Chores

* **internal:** codegen related update ([a1ec0f0](https://github.com/context-dot-dev/context-php-sdk/commit/a1ec0f0938eef801f1d08821904a5c2dba617583))

## 2.9.0 (2026-08-07)

Full Changelog: [v2.8.0...v2.9.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.8.0...v2.9.0)

### Features

* **api:** api update ([ff6e987](https://github.com/context-dot-dev/context-php-sdk/commit/ff6e9870b85a7e2c9b6f88928ae9fd3ab0af5d4b))
* **api:** api update ([1b83bad](https://github.com/context-dot-dev/context-php-sdk/commit/1b83bad5cc2fec1d3659f6109fc6b7ce30446add))
* **api:** api update ([5932741](https://github.com/context-dot-dev/context-php-sdk/commit/5932741da1376f8eba94cb6736f356efc8d9e455))
* **api:** api update ([985cbbd](https://github.com/context-dot-dev/context-php-sdk/commit/985cbbd5032c78418d6235faf14641dfe3782cb4))
* **api:** api update ([dd60dca](https://github.com/context-dot-dev/context-php-sdk/commit/dd60dca30260506e86c70a674f10e9892788109b))
* **api:** api update ([841bd43](https://github.com/context-dot-dev/context-php-sdk/commit/841bd435edb55d3539afb1162993ac28c427fcd0))
* **api:** api update ([3797497](https://github.com/context-dot-dev/context-php-sdk/commit/3797497dd171a1b3b6ca8260ea34c0e6bccda217))
* **api:** manual updates ([7de1574](https://github.com/context-dot-dev/context-php-sdk/commit/7de1574a2177b6842269fdd4f453f4e5829557fb))

## 2.8.0 (2026-08-05)

Full Changelog: [v2.7.0...v2.8.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.7.0...v2.8.0)

### Features

* **api:** manual updates ([5a35e94](https://github.com/context-dot-dev/context-php-sdk/commit/5a35e9456fbed83f7a6b96ee69c1443974246d2c))

## 2.7.0 (2026-08-01)

Full Changelog: [v2.6.0...v2.7.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.6.0...v2.7.0)

### Features

* **api:** api update ([1d85418](https://github.com/context-dot-dev/context-php-sdk/commit/1d8541856e8aab69cf19e207dbb8984aea0bf686))
* **api:** api update ([76e2e1a](https://github.com/context-dot-dev/context-php-sdk/commit/76e2e1ac2a08536679a582f8cd5807a1eab8349a))
* **api:** api update ([c244d40](https://github.com/context-dot-dev/context-php-sdk/commit/c244d408ae90844b902d0efd9bca304e115f4880))

## 2.6.0 (2026-07-31)

Full Changelog: [v2.5.0...v2.6.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.5.0...v2.6.0)

### Features

* **api:** api update ([b59e9c6](https://github.com/context-dot-dev/context-php-sdk/commit/b59e9c6dc3fcfd6009c0446923fd637f4f061cc6))
* **api:** api update ([dfc48ee](https://github.com/context-dot-dev/context-php-sdk/commit/dfc48eeff2f2d8bcbdbe8943c50fa60621196e30))
* **api:** api update ([dd8d83a](https://github.com/context-dot-dev/context-php-sdk/commit/dd8d83aebc6aad41b51ce8781ac6608d6ac1c017))
* **api:** api update ([ead89a6](https://github.com/context-dot-dev/context-php-sdk/commit/ead89a68d802e28bce49e8fbbecd9afbd064abfc))
* **api:** api update ([61f098d](https://github.com/context-dot-dev/context-php-sdk/commit/61f098d3e54db1a7ed6e927cfd0a4b036ceb97c9))
* **api:** manual updates ([899b0c9](https://github.com/context-dot-dev/context-php-sdk/commit/899b0c946eb9d92294f5d0b5d3ef2d1c50f8ac20))

## 2.5.0 (2026-07-22)

Full Changelog: [v2.4.0...v2.5.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.4.0...v2.5.0)

### Features

* **api:** api update ([010f4c0](https://github.com/context-dot-dev/context-php-sdk/commit/010f4c0c535137516b46f722b1d768422d4107b8))
* **api:** api update ([b81393a](https://github.com/context-dot-dev/context-php-sdk/commit/b81393a0e2ad8b2e184555a4cbefff55c9f78085))
* **api:** api update ([31e96ec](https://github.com/context-dot-dev/context-php-sdk/commit/31e96ec38f5746807e2d0bb2a58d5fee86e628c9))
* **api:** api update ([c0beeca](https://github.com/context-dot-dev/context-php-sdk/commit/c0beecafa76546b693bc4fc21ba2a5d866c3a800))
* **api:** api update ([4545026](https://github.com/context-dot-dev/context-php-sdk/commit/454502638c42c3f616a4b05182ccfadbedc4094e))
* **api:** api update ([ea009c4](https://github.com/context-dot-dev/context-php-sdk/commit/ea009c4ebae36d4f2fbe2bf2bccce55f0148dfe8))
* **api:** api update ([8e18458](https://github.com/context-dot-dev/context-php-sdk/commit/8e18458a35402f1b085547b472601a563c77ae5b))
* **api:** manual updates ([e6af5a4](https://github.com/context-dot-dev/context-php-sdk/commit/e6af5a4a974d252d12b03fa44e0e4258dd217412))
* **stlc:** configurable CI runner and private-production-repo support in workflow templates ([ffd1499](https://github.com/context-dot-dev/context-php-sdk/commit/ffd14997114f4bfc701996334a6d39a479f17b2f))

## 2.4.0 (2026-07-12)

Full Changelog: [v2.3.0...v2.4.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.3.0...v2.4.0)

### Features

* **api:** api update ([1399297](https://github.com/context-dot-dev/context-php-sdk/commit/13992978b08998d403e9dada6abf5df6b44841c3))

## 2.3.0 (2026-07-12)

Full Changelog: [v2.2.0...v2.3.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.2.0...v2.3.0)

### Features

* **api:** api update ([5f6925d](https://github.com/context-dot-dev/context-php-sdk/commit/5f6925d87d9adf3fa204e2707429b82905196549))
* **api:** api update ([0b9b38e](https://github.com/context-dot-dev/context-php-sdk/commit/0b9b38e55a8c52f6aca3b191fdc59d5856a6de32))
* **api:** api update ([5889365](https://github.com/context-dot-dev/context-php-sdk/commit/588936589a271abf52be663cd4e6c94f0e4a6255))
* **api:** api update ([70de3e2](https://github.com/context-dot-dev/context-php-sdk/commit/70de3e2d6f801f5f91b2c6eac2d49ab758d56a4c))
* **api:** api update ([4379e97](https://github.com/context-dot-dev/context-php-sdk/commit/4379e97f952247e5c473b0c8bba5790ea2b352f9))
* **api:** api update ([50c3528](https://github.com/context-dot-dev/context-php-sdk/commit/50c35289242fd7e81f8a60614506fe5fc9984b6d))
* **api:** manual updates ([9e19712](https://github.com/context-dot-dev/context-php-sdk/commit/9e19712ccb456f95249e56ed34f3c7369536192d))

## 2.2.0 (2026-07-10)

Full Changelog: [v2.1.0...v2.2.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.1.0...v2.2.0)

### Features

* **api:** api update ([14b65ba](https://github.com/context-dot-dev/context-php-sdk/commit/14b65ba7875c717bb23af5a2e980218b3ad93161))
* **api:** api update ([7638330](https://github.com/context-dot-dev/context-php-sdk/commit/7638330d9020cc4ba1326845700619d110dffe54))

## 2.1.0 (2026-07-08)

Full Changelog: [v2.0.0...v2.1.0](https://github.com/context-dot-dev/context-php-sdk/compare/v2.0.0...v2.1.0)

### Features

* **api:** api update ([efb4692](https://github.com/context-dot-dev/context-php-sdk/commit/efb469262cfa86a8b362131a90c0ccacabf3e7c9))
* **api:** api update ([5e090db](https://github.com/context-dot-dev/context-php-sdk/commit/5e090db2c8b5430cf5818984c928831952dcbb32))
* **api:** api update ([3503b7b](https://github.com/context-dot-dev/context-php-sdk/commit/3503b7b911e5e6992406040ecb82c6d8f7711243))
* **api:** api update ([5b92377](https://github.com/context-dot-dev/context-php-sdk/commit/5b9237711f3ad827a51e6166d71e69fab8fd37dd))

## 2.0.0 (2026-07-06)

Full Changelog: [v1.3.0...v2.0.0](https://github.com/context-dot-dev/context-php-sdk/compare/v1.3.0...v2.0.0)

### Features

* **api:** api update ([a109b94](https://github.com/context-dot-dev/context-php-sdk/commit/a109b94c372f554a6f9d6c669dd01fc3afe37c85))
* **api:** api update ([fc46359](https://github.com/context-dot-dev/context-php-sdk/commit/fc4635910c2035f4edffb817e4a7259b82e1c39c))
* **api:** api update ([b6570c0](https://github.com/context-dot-dev/context-php-sdk/commit/b6570c0cad69d665d2cce99f57c2b85fb6ff408e))
* **api:** api update ([61d8ed4](https://github.com/context-dot-dev/context-php-sdk/commit/61d8ed4cb6be1d1c2caad265f97987b5e93f620d))
* **api:** api update ([16b3c1e](https://github.com/context-dot-dev/context-php-sdk/commit/16b3c1efb31c9d1da12ab3a2a5e65f4bfcd74247))
* **api:** api update ([b96c262](https://github.com/context-dot-dev/context-php-sdk/commit/b96c26218eb833e9227dee9551ee9eb2b94b9abd))
* **api:** api update ([4589097](https://github.com/context-dot-dev/context-php-sdk/commit/45890973be2637f7e69fb82cc5b5e52840420ca1))
* **api:** api update ([b635a05](https://github.com/context-dot-dev/context-php-sdk/commit/b635a0588edc056550fbf1ddce2a239f4b4b29b2))
* **api:** api update ([f7a3ee5](https://github.com/context-dot-dev/context-php-sdk/commit/f7a3ee5f797c5bd286293a69db0b50cd402d56fe))
* **api:** manual updates ([33c37e5](https://github.com/context-dot-dev/context-php-sdk/commit/33c37e56e87ef187161361879db3cc25c12e663e))
* **api:** manual updates ([d3c55dc](https://github.com/context-dot-dev/context-php-sdk/commit/d3c55dc909d9431595788c4e140a608e7cea5c5d))
* **api:** manual updates ([d1b85dd](https://github.com/context-dot-dev/context-php-sdk/commit/d1b85ddef694ea143f27b352a9bca54f77b07512))

## 1.3.0 (2026-06-27)

Full Changelog: [v1.2.0...v1.3.0](https://github.com/context-dot-dev/context-php-sdk/compare/v1.2.0...v1.3.0)

### Features

* **api:** api update ([787f92f](https://github.com/context-dot-dev/context-php-sdk/commit/787f92feb6e1fb84d0661b5ae60cf12981b4f558))
* **api:** api update ([e99ca05](https://github.com/context-dot-dev/context-php-sdk/commit/e99ca05a38a1c1ceaf20a572a306d2ac550498d2))
* **api:** api update ([df50f08](https://github.com/context-dot-dev/context-php-sdk/commit/df50f08fb5e0eb21378598088d745bc3ebd6b1dd))
* **api:** api update ([8d1b848](https://github.com/context-dot-dev/context-php-sdk/commit/8d1b84827184cc37a49fa3c532e21c16fa7dbc47))

## 1.2.0 (2026-06-25)

Full Changelog: [v1.1.0...v1.2.0](https://github.com/context-dot-dev/context-php-sdk/compare/v1.1.0...v1.2.0)

### Features

* **api:** api update ([e984607](https://github.com/context-dot-dev/context-php-sdk/commit/e984607de54b77c8cd7991636bc1c5d95ca42e1e))

## 1.1.0 (2026-06-22)

Full Changelog: [v1.0.0...v1.1.0](https://github.com/context-dot-dev/context-php-sdk/compare/v1.0.0...v1.1.0)

### Features

* **api:** manual updates ([af06555](https://github.com/context-dot-dev/context-php-sdk/commit/af065558a8581b19ce46dd87f3e2809d436216e4))

## 1.0.0 (2026-06-21)

Full Changelog: [v0.0.1...v1.0.0](https://github.com/context-dot-dev/context-php-sdk/compare/v0.0.1...v1.0.0)

### Features

* **api:** manual updates ([ccdd487](https://github.com/context-dot-dev/context-php-sdk/commit/ccdd487df0a216fc3a1aa25d636e14883c9b3331))


### Chores

* configure new SDK language ([99718fc](https://github.com/context-dot-dev/context-php-sdk/commit/99718fc516e6729428e569fa4bcfa8383ab1e298))
* update SDK settings ([f2a0d39](https://github.com/context-dot-dev/context-php-sdk/commit/f2a0d3925603e5877bf5e628b5e9a6228abb25fe))
