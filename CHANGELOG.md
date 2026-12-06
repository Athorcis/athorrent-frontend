# Changelog

All notable changes to this project will be documented in this file. See [commit-and-tag-version](https://github.com/absolute-version/commit-and-tag-version) for commit guidelines.

## [3.1.1](https://github.com/athorcis/athorrent-frontend/compare/v3.1.0...v3.1.1) (2026-12-06)

### Bug Fixes

* allow to query /healthz without the secret key ([df16b56](https://github.com/athorcis/athorrent-frontend/commit/df16b56fffc0694e9bd86f894d52cb8922232954))

## [3.1.0](https://github.com/athorcis/athorrent-frontend/compare/v3.0.2...v3.1.0) (2026-12-06)

### Features

* customize login page for reauthentification ([c6a3dd4](https://github.com/athorcis/athorrent-frontend/commit/c6a3dd42bf8a76b582c0cc6110f0c7d751ae9747))
* updating the reset password icon ([f5fefb8](https://github.com/athorcis/athorrent-frontend/commit/f5fefb82a69109f2360b8424c950343dc4b4efb5))

### Security

* enable csrf on logout & impersonnation ([262b4d3](https://github.com/athorcis/athorrent-frontend/commit/262b4d3439318b43ccdb2255811fb9c17d525807))
* enable sudo mode on admin ([1efd737](https://github.com/athorcis/athorrent-frontend/commit/1efd737bf5e05291bb58cbfdc8a62277e7c70837))
* protect backend manager with a key ([2e91212](https://github.com/athorcis/athorrent-frontend/commit/2e9121203d9d6726356fdd46591de4c4df227506))
* trying to prevent malicious packages to being added to the project ([502453a](https://github.com/athorcis/athorrent-frontend/commit/502453ab6551954a25da73ecb6276ed35b0c004f))
* upgrade vulnerable transitive deps ([8a2bfbc](https://github.com/athorcis/athorrent-frontend/commit/8a2bfbc7935f77e44203dce7577434cd56d3cd47))

### Bug Fixes

* add AsCommand to BackendManagerCommand ([fb72f54](https://github.com/athorcis/athorrent-frontend/commit/fb72f54e5c602a2d034cb1f51ff25975741304d0))
* fix login_throttling config ([58dea7e](https://github.com/athorcis/athorrent-frontend/commit/58dea7ebdadf9b4aa1a9ace23ee6029bb6620315))

### Code Refactoring

* drop useless app.locales ([32e8657](https://github.com/athorcis/athorrent-frontend/commit/32e8657feb9a0f94de560cd52f563990a5088cdf))
* dropping $_ENV usage ([22adc91](https://github.com/athorcis/athorrent-frontend/commit/22adc918a0eacdb0ac28458f504bfadea530efbf))
* move config away from services.yaml ([4f2da88](https://github.com/athorcis/athorrent-frontend/commit/4f2da88d38e9970435491265d256badfeeeb3578))
* removing User::as method usage when possible ([227a6e7](https://github.com/athorcis/athorrent-frontend/commit/227a6e7876147be015273ef3d99776845616605c))
* using scoped http client where applicable ([7db97fc](https://github.com/athorcis/athorrent-frontend/commit/7db97fc2e0b2ec2ed223be97c0bd1a2de43cfb4f))
* using ux-translator ([a9487ec](https://github.com/athorcis/athorrent-frontend/commit/a9487ecbc9b683c7f5c69f18c9d9b5242ac86226))

### Chores

* bump php to 8.5.13 ([beb4c89](https://github.com/athorcis/athorrent-frontend/commit/beb4c892cbe62bfed1fd92f779610bb7b76ca09a))
* **deps:** bump composer from 2.11.2 to 2.11.3 in /docker ([0e6e7e3](https://github.com/athorcis/athorrent-frontend/commit/0e6e7e33bd3f81624c310644303121b16f55bb19))
* **deps:** bump mlocati/php-extension-installer in /docker ([e292ff5](https://github.com/athorcis/athorrent-frontend/commit/e292ff5a950ac9349c5ec76c71e95bd4ad2f7460))
* **deps:** bump nginx in /docker ([1d9e11a](https://github.com/athorcis/athorrent-frontend/commit/1d9e11a2645f09297b533654d57a073b6894534c))
* **deps:** bump node from `e6bedef` to `abe7e5a` in /docker ([ad0c25c](https://github.com/athorcis/athorrent-frontend/commit/ad0c25c593344770e50e13c507c02069280feb67))
* **deps:** bump oras-project/setup-oras from 2.0.3 to 2.0.4 ([58e428d](https://github.com/athorcis/athorrent-frontend/commit/58e428dcddf81402045d12b18b5026a739033b1c))
* disable automerge ([fcbda2f](https://github.com/athorcis/athorrent-frontend/commit/fcbda2fd42e8e843f66811981498356ebb5e1edb))
* disable indirect dependency update ([b386ef0](https://github.com/athorcis/athorrent-frontend/commit/b386ef00b5472395b83f19d0d4bcd5aad1a2a629))
* disable preload as it wasn't used by default ([42c0e18](https://github.com/athorcis/athorrent-frontend/commit/42c0e18a353de186009ebc8e9fef32a6e99b4091))
* don't upgrade to doctrine/orm 3.8 yet ([a47fd66](https://github.com/athorcis/athorrent-frontend/commit/a47fd6658b9d453920fb6742f32f574ff37708fd))
* enforce js/ts formatting ([9d5389d](https://github.com/athorcis/athorrent-frontend/commit/9d5389db8897c044efbbfa8c9b6423ba2ed76159))
* enforce js/ts/css formatting ([aabe561](https://github.com/athorcis/athorrent-frontend/commit/aabe561e0acfdb54a3b06e2807089020baf9215b))
* enforce non empty username ([875cc69](https://github.com/athorcis/athorrent-frontend/commit/875cc69f7f7d9194328dd0b2be83c64b52fa8940))
* fix duplicated changes in CHANGELOG.md ([cef91a4](https://github.com/athorcis/athorrent-frontend/commit/cef91a42743427fcb130d75d3ff2ce0742accc56))
* fix duplicates vuln printed after osv-scan ([139650d](https://github.com/athorcis/athorrent-frontend/commit/139650d5941f51a5bede7aef1d49fcf313b47733))
* fix osv-scanner sha ([a461142](https://github.com/athorcis/athorrent-frontend/commit/a461142f7e77353a828e1e99a0ce2f0ffc137eef))
* fix ovs-scanner sha ([0b034f0](https://github.com/athorcis/athorrent-frontend/commit/0b034f08f12a4e3c4d96e9c307db5484a430319d))
* only fail osv on critical or malicious packages ([5027f34](https://github.com/athorcis/athorrent-frontend/commit/5027f3492d73bf71deef9eb5b3705dfc60ab3d69))
* osv scanner doesn't support scanning Dockerfile ([9a96626](https://github.com/athorcis/athorrent-frontend/commit/9a966267e3dbbb81ca3587d84c4fb26ca8fd4ea9))
* prevent dependabot to upgrade direct deps to a major version ([d6677fb](https://github.com/athorcis/athorrent-frontend/commit/d6677fb6d9b3c6655ebd1b590d38680e12dbe744))
* remove pinning for ux-translator ([91b8ee4](https://github.com/athorcis/athorrent-frontend/commit/91b8ee45d331da1c7b44d9b121fa141ee7e47ab2))
* try to fix the launch of osv scanner ([90b5956](https://github.com/athorcis/athorrent-frontend/commit/90b595649df2be4df2395bae4e6f5deefd138a6c))
* try to fix the severity detection of CVEs ([e03fac1](https://github.com/athorcis/athorrent-frontend/commit/e03fac19fbe319e29d5d4380d737efab0eae2c1a))
* update the dependabot to only update major ([5238564](https://github.com/athorcis/athorrent-frontend/commit/52385647932825b683e0c9281a5ddc176c12f2d1))
* upgrade deps ([a7154d4](https://github.com/athorcis/athorrent-frontend/commit/a7154d465b510051aa77a0d0d3e934efeb3f803e))
* upgrade jackett ([208cb17](https://github.com/athorcis/athorrent-frontend/commit/208cb172b9eb87eb6028622681f97ad3ae32e531))
* upgrade mise tools ([7648717](https://github.com/athorcis/athorrent-frontend/commit/7648717d8c69e0c5f9f73ce41e7804d2f68a78b1))
* upgrade to symfony 8.2 ([d1f7ed9](https://github.com/athorcis/athorrent-frontend/commit/d1f7ed9f27309d4b7c7f096d1ef8039134c19163))

## [3.0.2](https://github.com/athorcis/athorrent-frontend/compare/v3.0.1...v3.0.2) (2026-11-21)

### Bug Fixes

* fix a doctrine deprecation ([90597ac](https://github.com/athorcis/athorrent-frontend/commit/90597acf4bd26f4423ff35c119950e365cf277c1))

### Performance Improvements

* enable cache for entrypoints.json ([86962ee](https://github.com/athorcis/athorrent-frontend/commit/86962ee2539d5a720e938396370259b40d57dbee))
* enable preload ([d885e41](https://github.com/athorcis/athorrent-frontend/commit/d885e417724f83955aea411b235941855fcc4ae4))

### Build System

* drop --pull always now that image are pinned ([9e93fb9](https://github.com/athorcis/athorrent-frontend/commit/9e93fb9fedb69d7d5f9dd168fa629889a6db6bc8))
* fix build ([e0b2bb2](https://github.com/athorcis/athorrent-frontend/commit/e0b2bb20d100debacf8e789a7bfd39798cc0044b))
* fix composer sha ([1ced122](https://github.com/athorcis/athorrent-frontend/commit/1ced122c7455bf2489461d8a56583f1a014de396))
* install unzip since we don't install composer through mlocati/php-extension-installer anymore ([a99d9c4](https://github.com/athorcis/athorrent-frontend/commit/a99d9c4b17b6ceafcb46b308c1fc2ff66b12313b))
* pin digest for github actions ([95cc59e](https://github.com/athorcis/athorrent-frontend/commit/95cc59eee5283a2d4c3943b1976feb897cb068e4))
* pin digest for node & yarn ([4334782](https://github.com/athorcis/athorrent-frontend/commit/43347824118a423633dbbe633b5dda84f19ba242))

### Chores

* **deps-dev:** bump eslint from 10.14.0 to 10.15.0 ([#101](https://github.com/athorcis/athorrent-frontend/issues/101)) ([debc40a](https://github.com/athorcis/athorrent-frontend/commit/debc40adcd3e128d2bf4104a6cd6ae95e31a0ff8))
* keep patch version in docker config ([3b47a23](https://github.com/athorcis/athorrent-frontend/commit/3b47a236ce3eaade5b65400d7b3f84691ce731f5))
* pinning all docker images ([517d1e4](https://github.com/athorcis/athorrent-frontend/commit/517d1e4a87b5e326dc7924c01e08ec365ce26d67))
* pinning also mlocati/php-extension-installer and composer ([5b543cd](https://github.com/athorcis/athorrent-frontend/commit/5b543cdb580ff3930aa2bfa5ea9d269dffb5b324))
* upgrade deps ([776b183](https://github.com/athorcis/athorrent-frontend/commit/776b18396595ab3040e9af7c6e67a1fc1e5bb10e))

## [3.0.1](https://github.com/athorcis/athorrent-frontend/compare/v3.0.0...v3.0.1) (2026-11-19)

### Security

* upgrade nginx to 1.31.9 ([302b9cb](https://github.com/athorcis/athorrent-frontend/commit/302b9cb74732277564dda7a106445bd52874b9b4))

### Build System

* don't create an anonymous volume for sessions in test ([3d23259](https://github.com/athorcis/athorrent-frontend/commit/3d232597dbdf2c112bc2d9cf1c438aa6c9ea70d2))

### Chores

* Update development dependencies: Babel 8.1.2, Symfony Encore 7.2.1, Cypress 16.3.0, Sass 1.108.2, and TypeScript ESLint 8.72.2 ([aa63775](https://github.com/athorcis/athorrent-frontend/commit/aa63775f1c551770112f22ad03e9ca048162fd0a), [612121c](https://github.com/athorcis/athorrent-frontend/commit/612121c9ce51755e7d0dfa87f592ce3856248c8c), [7ed78ac](https://github.com/athorcis/athorrent-frontend/commit/7ed78ac97ba2e172b53bdca04b38b7ec8c6df8e5), [97d4030](https://github.com/athorcis/athorrent-frontend/commit/97d4030fe0c622dd4f9aa2e76ac29129b98e006b), [9bf5337](https://github.com/athorcis/athorrent-frontend/commit/9bf53375f3ab29fd82e481afcd11a00bded4611d), [eee40e5](https://github.com/athorcis/athorrent-frontend/commit/eee40e5fdf6a7347f9f73e63d6e9eb8c4258f43e), [09dcaac](https://github.com/athorcis/athorrent-frontend/commit/09dcaac60f911bce85713dfba4b83701d47ff37e), [2796730](https://github.com/athorcis/athorrent-frontend/commit/2796730f38dfc1309ad15e9fea38d8227e16ce58))
* drop unused .dockerignore patterns ([43cf760](https://github.com/athorcis/athorrent-frontend/commit/43cf760413f87033e7e4c374dbd4c9123258e342))
* drop version from package.json ([ec3c760](https://github.com/athorcis/athorrent-frontend/commit/ec3c7609b55767a0c57af67e8509c20041c0e942))
* exclude CHANGELOG.md in .dockerignore ([9f5d508](https://github.com/athorcis/athorrent-frontend/commit/9f5d5085ac83796260cf5ee67a89c1fa55899043))
* switch from Volta to mise ([65fb5a3](https://github.com/athorcis/athorrent-frontend/commit/65fb5a36f45500e2b6767469df2574d49b8cc102))
* update commit-and-tag-version config ([217a25e](https://github.com/athorcis/athorrent-frontend/commit/217a25eb54fde42ffda9202e23d40512de578b96))
* Upgrade Composer, Node.js, PHP extension installer, and project dependencies ([09e1637](https://github.com/athorcis/athorrent-frontend/commit/09e16376c1f6be175347b96db20d1e30b35a55b9))

## [3.0.0](https://github.com/athorcis/athorrent-frontend/compare/v3.0.0...v2.0.1) (2026-11-11)
