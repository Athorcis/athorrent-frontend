# Changelog

All notable changes to this project will be documented in this file. See [commit-and-tag-version](https://github.com/absolute-version/commit-and-tag-version) for commit guidelines.

## [3.1.2](https://github.com/athorcis/athorrent-frontend/compare/v3.1.1...v3.1.2) (2026-12-22)

### Bug Fixes

* prevent cache from serving stale shared links ([d47b36e](https://github.com/athorcis/athorrent-frontend/commit/d47b36e77178ff315219380ef71c67b2c03f37f6))
* prevent twig cache from being reused between user files and shared files ([5717a39](https://github.com/athorcis/athorrent-frontend/commit/5717a39848d08d29b653154fa52e79234c1b6de6))
* we should not change semantics of ul ([ad3165a](https://github.com/athorcis/athorrent-frontend/commit/ad3165a82c827e6c4f8e695ef4087e5fc66325e7))

### Performance Improvements

* improve perf when detaching backend ([e570060](https://github.com/athorcis/athorrent-frontend/commit/e570060ccb02feee9557377be36180ba7f2c80d5))

### Styles

* drop an unwanted line ([b923d26](https://github.com/athorcis/athorrent-frontend/commit/b923d26a3787847c4de7ff0855c86bed72fd07f1))

### Code Refactoring

* share up-env.sh logic between up-env.sh and compose.sh ([a99e3ec](https://github.com/athorcis/athorrent-frontend/commit/a99e3ec466fb370b839a4184aa2732b4576fb4a0))
* small cleanup ([6d82bf5](https://github.com/athorcis/athorrent-frontend/commit/6d82bf58e93c4739212ce5619705598f5abece46))
* use DatePoint instead of DateTimeImmutable ([e07bfdc](https://github.com/athorcis/athorrent-frontend/commit/e07bfdc1b09d75aaacc3f3c4b1ea5b3d4d7c5bbf))

### Build System

* drop sbom support ([cc57ae1](https://github.com/athorcis/athorrent-frontend/commit/cc57ae1bd58ce9cf4bfc13f7cda7501b3df77f86))

### Chores

* add additionnal logs for qbittorrent daemons ([fbcac60](https://github.com/athorcis/athorrent-frontend/commit/fbcac6008d9eb15155a943e43248ade808c97467))
* add flaresolver to jackett ([badd905](https://github.com/athorcis/athorrent-frontend/commit/badd905e4d95f31bbef28192c6e8af9a2bf9a00d))
* bump php to 8.5.14 ([8491d50](https://github.com/athorcis/athorrent-frontend/commit/8491d50453f9ada2c63c8dbbd99ef6e7ed8e4de1))
* **deps-dev:** bump @babel/core from 8.1.5 to 8.1.7 ([bbce794](https://github.com/athorcis/athorrent-frontend/commit/bbce7942e1e1b3aa83188ac16eb30f256eec1465))
* **deps-dev:** bump @stylistic/eslint-plugin in /tests ([ca06a1c](https://github.com/athorcis/athorrent-frontend/commit/ca06a1c3b5312d4d7e3c913dd728b7b9ae3d6d4c))
* **deps-dev:** bump cypress from 16.4.0 to 16.5.0 in /tests ([0567ef6](https://github.com/athorcis/athorrent-frontend/commit/0567ef66de9987aae1279b1eba58b0c4230b9f09))
* **deps-dev:** bump eslint from 10.16.0 to 10.17.0 ([701cfe8](https://github.com/athorcis/athorrent-frontend/commit/701cfe844955bbbab650bdf7e123ff887b10dbe7))
* **deps-dev:** bump eslint from 10.16.0 to 10.17.0 in /tests ([8b750ed](https://github.com/athorcis/athorrent-frontend/commit/8b750edf5d8d4634e6e68e55e10542df2f02e8b4))
* **deps-dev:** bump globals from 17.14.0 to 17.15.0 in /tests ([1bf919f](https://github.com/athorcis/athorrent-frontend/commit/1bf919fb4ac830ec2104edfaf78ea7813e380586))
* **deps-dev:** bump postcss from 8.5.34 to 8.5.35 ([fc69ed5](https://github.com/athorcis/athorrent-frontend/commit/fc69ed509719a45989b72dd3ad2cf6d1dcffa53e))
* **deps-dev:** bump typescript-eslint from 8.75.0 to 8.76.0 ([9436f75](https://github.com/athorcis/athorrent-frontend/commit/9436f756ca03a1454621eb0d789862ab45a9e3b9))
* **deps-dev:** bump typescript-eslint from 8.75.0 to 8.76.0 in /tests ([f607430](https://github.com/athorcis/athorrent-frontend/commit/f607430e8d607f8f137928923a7fdd943c3e72cc))
* **deps:** bump composer from `5b2137f` to `7300b1d` in /docker ([7fe8a14](https://github.com/athorcis/athorrent-frontend/commit/7fe8a146ec2bcebc60741f24eb7f801c8ad3fbfa))
* **deps:** bump nginx in /docker ([b61057d](https://github.com/athorcis/athorrent-frontend/commit/b61057d4438d54c24505395e090a2d7bd7d858ed))
* **deps:** bump node from 26.13.1-slim to 26.14.0-slim in /docker ([fea922e](https://github.com/athorcis/athorrent-frontend/commit/fea922ec58ec25782cd53c2ec46e9796ee7b0e41))
* **deps:** bump node from 26.14.0-slim to 26.15.0-slim in /docker ([3870cd5](https://github.com/athorcis/athorrent-frontend/commit/3870cd58083b4cb824892b97dd554e85a61aea99))
* disable advisories blocking there is already a cooldown and osv scanning on github ([1716cef](https://github.com/athorcis/athorrent-frontend/commit/1716cefc9e2fffe646b02485983401d13174096e))
* disable package.json sync ([1c2b014](https://github.com/athorcis/athorrent-frontend/commit/1c2b0147b93d0f4b4bd7206fd6fb4822d70f1ab5))
* fix entrypoint chmod ([e12776d](https://github.com/athorcis/athorrent-frontend/commit/e12776db7ec26b810d238c1bbc62dc5c609ca83f))
* fix invalid dependabot syntax ([b6c4a3f](https://github.com/athorcis/athorrent-frontend/commit/b6c4a3f390f36e07f0f32af194060e2add5b92e6))
* install js package @symfony/ux-translator from npm instead of vendor dir ([f71e159](https://github.com/athorcis/athorrent-frontend/commit/f71e1594fb985d6e8792f9eec4913f97b814c854))
* replace package versions with known vulnerabilities ([4651c62](https://github.com/athorcis/athorrent-frontend/commit/4651c62cfd757fe3f06a3e55a92e2f6162cb1361))
* switch to mlocati/install-php-extensions ([91bc2f4](https://github.com/athorcis/athorrent-frontend/commit/91bc2f44c22e5ef380d720bd24d4dfbbc547bc36))
* try to surface more info when tests fail ([fd91369](https://github.com/athorcis/athorrent-frontend/commit/fd9136998e2fc9dae801b75ffae6140cfecec263))
* upgrade deps ([83d2dff](https://github.com/athorcis/athorrent-frontend/commit/83d2dfffe7a1f66682ca6bd2351bd01b7e3540bc))
* upgrade deps ([f00b143](https://github.com/athorcis/athorrent-frontend/commit/f00b143e84f2a5c76273aaa857f0f28b73af2507))
* upgrade php and js deps ([ac73194](https://github.com/athorcis/athorrent-frontend/commit/ac7319476ac27276e11008aa8565d1c7ded6c304))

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
