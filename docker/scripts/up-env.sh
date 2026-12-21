#!/bin/bash

set -euo pipefail

upEnv() {
    export ENV=${1:-dev}
    local scriptDir
    scriptDir=$(dirname -- "$(readlink -f -- "${BASH_SOURCE[0]}")")
    local repoRoot
    repoRoot=$(dirname -- "$(dirname -- "$scriptDir")")

    export APP_VERSION="${APP_VERSION:-$(git -C "$repoRoot" describe --tags --always --dirty)}"
    export GIT_REVISION="${GIT_REVISION:-$(git -C "$repoRoot" rev-parse HEAD)}"
    export IMAGE_CREATED="${IMAGE_CREATED:-$(date -u +%Y-%m-%dT%H:%M:%SZ)}"

    local createArgs=(create)

    if [ "${CI:-}" != true ]
    then
        createArgs+=(--build)
    fi

    "$scriptDir/compose.sh" "${createArgs[@]}"
    local initArgs=()

    if [ "$ENV" = test ]
    then
        initArgs+=(--reset=full)
    fi

    "$scriptDir/compose.sh" run --user www-data --rm php php bin/console app:init "${initArgs[@]}" -v

    "$scriptDir/compose.sh" up -d
}

upEnv "$@"
