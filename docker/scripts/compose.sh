#!/bin/bash

set -euo pipefail

main() {
    local scriptDir
    scriptDir=$(dirname -- "$(readlink -f -- "${BASH_SOURCE[0]}")")

    local composeFilePath
    composeFilePath=$(dirname -- "$scriptDir")/deployment/$ENV.yml

    if [ ! -f "$composeFilePath" ]
    then
        echo "env $ENV is not supported" >&2
        exit 1
    fi

    local composeArgs=(-f "$composeFilePath")

    if [ "${CI:-}" == true ]
    then
        composeArgs+=("-f" "$(dirname -- "$scriptDir")/deployment/base.ci.yml")
    fi

    docker compose "${composeArgs[@]}" "$@"
}

main "$@"
