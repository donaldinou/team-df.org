#!/bin/sh
# HTTP check of a fresh deployment (deploy.yml, after `wrangler deploy`).
#
# Usage: scripts/post-deploy-check.sh <wrangler-output-file>
# The file is the NDJSON that wrangler writes when WRANGLER_OUTPUT_FILE_PATH is set; its
# `deploy` entry lists the URLs of the deployment. Needs curl and jq (both on the runners).
# Checks the first URL: home page answers 200 with the security headers, and
# /.well-known/security.txt is served (it is a dot directory that artifact upload drops
# unless include-hidden-files is set).
set -eu
output="${1:?usage: post-deploy-check.sh <wrangler-output-file>}"
if [ ! -s "$output" ]; then
  echo "::error::wrangler wrote no output file ($output): the deployment URL is unknown"
  exit 1
fi
url=$(jq -r 'select(.type == "deploy") | .targets[0] // empty' "$output" | head -n 1)
if [ -z "$url" ]; then
  echo "::error::no deployment URL in the wrangler output"
  exit 1
fi
url="${url%/}"
echo "Checking $url"
fetch() {
  # Cloudflare needs a few seconds before a new version answers everywhere.
  curl --silent --show-error --location --max-time 20 --retry 6 --retry-delay 5 \
    --retry-all-errors --output /dev/null --dump-header "$2" --write-out '%{http_code}' "$url$1"
}
headers=$(mktemp)
trap 'rm -f "$headers"' EXIT
status=$(fetch / "$headers")
if [ "$status" != "200" ]; then
  echo "::error::$url/ answered HTTP $status instead of 200"
  exit 1
fi
for name in content-security-policy x-content-type-options strict-transport-security; do
  if ! grep -qi "^$name:" "$headers"; then
    echo "::error::$url/ is missing the $name header (is dist/_headers deployed?)"
    exit 1
  fi
done
status=$(fetch /.well-known/security.txt "$headers")
if [ "$status" != "200" ]; then
  echo "::error::$url/.well-known/security.txt answered HTTP $status instead of 200"
  exit 1
fi
echo "Post-deploy check passed for $url"
