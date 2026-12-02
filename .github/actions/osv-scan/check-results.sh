#!/usr/bin/env bash
set -euo pipefail

if [ ! -f osv-results.json ]; then
    echo "No scan results found, skipping check"
    exit 0
fi

# Check for malicious packages (MAL-* IDs)
MALICIOUS_FINDINGS=$(jq -r '.results[].packages[] as $package |
  $package.vulnerabilities[]? |
  select((.id // "") | startswith("MAL-")) |
  [.id, $package.package.ecosystem, $package.package.name, $package.package.version] | @tsv' \
  osv-results.json 2>/dev/null | sort | uniq) || MALICIOUS_FINDINGS=""
MALICIOUS=$(printf '%s\n' "$MALICIOUS_FINDINGS" | awk 'NF { count++ } END { print count+0 }')

# Check critical vulnerabilities using their group's maximum CVSS score (>= 9.0).
CRITICAL_FINDINGS=$(jq -r '.results[].packages[] as $package |
  ($package.groups // [])[]? |
  select((try ((.max_severity // "0") | tonumber) catch 0) >= 9.0) |
  (.ids // [])[] as $crit_id |
  $package.vulnerabilities[]? |
  select(.id == $crit_id) |
  [.id, $package.package.ecosystem, $package.package.name, $package.package.version] | @tsv' \
  osv-results.json 2>/dev/null | sort | uniq) || CRITICAL_FINDINGS=""
CRITICAL=$(printf '%s\n' "$CRITICAL_FINDINGS" | awk 'NF { count++ } END { print count+0 }')

echo "Found $MALICIOUS malicious packages and $CRITICAL critical vulnerabilities"

if [ "$MALICIOUS" -gt 0 ] || [ "$CRITICAL" -gt 0 ]; then
    echo "::error::Found critical or malicious vulnerabilities"
    printf '%s\n' "$MALICIOUS_FINDINGS" | awk -F '\t' 'NF { printf "%s %s@%s\n", $1, $3, $4 }'
    printf '%s\n' "$CRITICAL_FINDINGS" | awk -F '\t' 'NF { printf "%s %s@%s\n", $1, $3, $4 }'
    exit 1
fi
