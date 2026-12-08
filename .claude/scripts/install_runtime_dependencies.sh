#!/usr/bin/env bash
# Installs PHP 8.5 and Bun on Ubuntu 24.04, then the project dependencies.
# Run as root from any directory: bash .claude/scripts/install_runtime_dependencies.sh
# Network hosts needed: archive.ubuntu.com, api.launchpad.net, keyserver.ubuntu.com,
# ppa.launchpadcontent.net, github.com, repo.packagist.org, registry.npmjs.org.

set -euo pipefail

readonly PHP_VERSION="8.5"
readonly REPOSITORY_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
readonly BUN_VERSION="$(sed -n 's/.*"packageManager": "bun@\([0-9.]*\)".*/\1/p' "${REPOSITORY_ROOT}/package.json")"

if [[ "$(id -u)" -ne 0 ]]; then
  echo "Run this script as root." >&2
  exit 1
fi

if [[ -z "${BUN_VERSION}" ]]; then
  echo "Cannot read the Bun version from the packageManager field of package.json." >&2
  exit 1
fi

echo "Installing PHP ${PHP_VERSION} from the Ondrej Sury PPA."
export DEBIAN_FRONTEND=noninteractive
apt-get update --quiet=2
apt-get install --yes --quiet=2 ca-certificates curl git unzip software-properties-common
add-apt-repository --yes ppa:ondrej/php
apt-get update --quiet=2
apt-get install --yes --quiet=2 \
  "php${PHP_VERSION}-cli" \
  "php${PHP_VERSION}-bcmath" \
  "php${PHP_VERSION}-curl" \
  "php${PHP_VERSION}-intl" \
  "php${PHP_VERSION}-mbstring" \
  "php${PHP_VERSION}-mysql" \
  "php${PHP_VERSION}-pgsql" \
  "php${PHP_VERSION}-sqlite3" \
  "php${PHP_VERSION}-xml" \
  "php${PHP_VERSION}-zip"
update-alternatives --set php "/usr/bin/php${PHP_VERSION}"
php -v

if [[ "$(bun --version 2>/dev/null || true)" == "${BUN_VERSION}" ]]; then
  echo "Bun ${BUN_VERSION} is already installed."
else
  echo "Installing Bun ${BUN_VERSION}."
  case "$(uname -m)" in
    x86_64) bun_architecture="x64" ;;
    aarch64) bun_architecture="aarch64" ;;
    *)
      echo "Unsupported architecture: $(uname -m)." >&2
      exit 1
      ;;
  esac
  temporary_directory="$(mktemp --directory)"
  curl --fail --silent --show-error --location \
    --output "${temporary_directory}/bun.zip" \
    "https://github.com/oven-sh/bun/releases/download/bun-v${BUN_VERSION}/bun-linux-${bun_architecture}.zip"
  unzip -q "${temporary_directory}/bun.zip" -d "${temporary_directory}"
  install --mode=0755 "${temporary_directory}/bun-linux-${bun_architecture}/bun" /usr/local/bin/bun
  rm -rf "${temporary_directory}"
fi
hash -r
bun --version

if ! command -v composer >/dev/null; then
  echo "Composer is not installed. Install it before running composer install." >&2
  exit 1
fi

echo "Installing the project dependencies."
cd "${REPOSITORY_ROOT}"
composer install --no-interaction --quiet
bun install --frozen-lockfile --silent

echo "PHP ${PHP_VERSION}, Bun ${BUN_VERSION} and the project dependencies are installed."
