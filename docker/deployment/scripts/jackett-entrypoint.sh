#!/bin/bash

set -euo pipefail

cp -r /ro-config/. /config/Jackett

if [[ -n "${FLARESOLVERR_URL:-}" ]]
then
    sed -i "s|\"FlareSolverrUrl\": null|\"FlareSolverrUrl\": \"${FLARESOLVERR_URL}\"|" /config/Jackett/ServerConfig.json
    grep -Fq "\"FlareSolverrUrl\": \"${FLARESOLVERR_URL}\"" /config/Jackett/ServerConfig.json
fi

chown -R 1000:1000 /config
exec /init
