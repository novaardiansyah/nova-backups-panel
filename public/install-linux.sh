#!/bin/sh
set -eu

# Nova Backups Agent installer for Linux (amd64 / arm64)
# Usage:
#   curl -fsSL https://nova-backups.novaardiansyah.id/install-linux.sh | sh

VERSION="${NOVA_BACKUPS_VERSION:-1.2.3}"
BASE_URL="${NOVA_BACKUPS_BASE_URL:-https://files.novaardiansyah.id/release/nova-backups}"
PANEL_URL="${NOVA_BACKUPS_PANEL_URL:-https://nova-backups.novaardiansyah.id}"
API_KEY="${NOVA_BACKUPS_API_KEY:-}"

usage() {
  cat <<'EOF'
Nova Backups Agent Linux Installer

Usage:
  install-linux.sh [options]

Options:
  --api-key=KEY      Agent API key from Nova Backups Panel (skips prompt)
  --panel-url=URL    Override panel URL (default: https://nova-backups.novaardiansyah.id)
  --version=VER      Agent version to install (default: 1.2.3)
  -h, --help         Show this help message
EOF
}

show_api_key_instructions() {
  cat >&2 <<EOF

How to get a valid Agent API Key:
  1. Sign in to Nova Backups Panel (${PANEL_URL})
  2. Open Infrastructure -> Agents and create or select an agent
  3. Open "Manage API Key", reveal, and copy the active API Key
  4. Re-run this installer and enter the valid API Key when prompted.
EOF
}

while [ "$#" -gt 0 ]; do
  case "$1" in
    --api-key=*)
      API_KEY="${1#--api-key=}"
      shift
      ;;
    --api-key)
      [ "$#" -ge 2 ] || { echo "Error: --api-key requires a value" >&2; exit 1; }
      API_KEY="$2"
      shift 2
      ;;
    --panel-url=*)
      PANEL_URL="${1#--panel-url=}"
      shift
      ;;
    --panel-url)
      [ "$#" -ge 2 ] || { echo "Error: --panel-url requires a value" >&2; exit 1; }
      PANEL_URL="$2"
      shift 2
      ;;
    --version=*)
      VERSION="${1#--version=}"
      shift
      ;;
    --version)
      [ "$#" -ge 2 ] || { echo "Error: --version requires a value" >&2; exit 1; }
      VERSION="$2"
      shift 2
      ;;
    -h|--help)
      usage
      exit 0
      ;;
    *)
      echo "Error: Unknown option: $1" >&2
      usage >&2
      exit 1
      ;;
  esac
done

PANEL_URL="${PANEL_URL%/}"

OS="$(uname -s)"
case "$OS" in
  Linux)
    ;;
  Darwin)
    echo "Error: macOS is not supported. Nova Backups Agent supports Linux and Windows." >&2
    exit 1
    ;;
  MINGW*|MSYS*|CYGWIN*)
    echo "Error: Windows detected. Please run the Windows installer in cmd or PowerShell as Administrator:" >&2
    echo '  powershell -NoProfile -ExecutionPolicy Bypass -Command "irm https://nova-backups.novaardiansyah.id/install-windows.ps1 | iex"' >&2
    exit 1
    ;;
  *)
    echo "Error: Unsupported operating system: $OS" >&2
    exit 1
    ;;
esac

ARCH_RAW="$(uname -m)"
case "$ARCH_RAW" in
  x86_64|amd64)
    ARCH="amd64"
    ;;
  aarch64|arm64)
    ARCH="arm64"
    ;;
  *)
    echo "Error: Unsupported architecture: $ARCH_RAW (supported: x86_64/amd64, aarch64/arm64)" >&2
    exit 1
    ;;
esac

SUDO=""
if [ "$(id -u)" -ne 0 ]; then
  if command -v sudo >/dev/null 2>&1; then
    SUDO="sudo"
  else
    echo "Error: Root privileges or sudo are required to install Nova Backups Agent." >&2
    exit 1
  fi
fi

if ! command -v curl >/dev/null 2>&1; then
  echo "Error: curl is required to download and validate Nova Backups Agent." >&2
  exit 1
fi

if [ -z "$API_KEY" ] && [ -r /dev/tty ]; then
  printf "Enter your Agent API Key: " >/dev/tty
  read -r API_KEY </dev/tty || true
fi

API_KEY="$(printf '%s' "$API_KEY" | tr -d '[:space:]')"
if [ -z "$API_KEY" ]; then
  echo "Error: Agent API Key is required. Installation aborted." >&2
  show_api_key_instructions
  exit 1
fi

echo "Validating Agent API Key against ${PANEL_URL}..."
HOSTNAME_VAL="$(hostname 2>/dev/null || printf 'linux-host')"
VERIFY_URL="${PANEL_URL}/api/v1/agent/heartbeat"
HTTP_CODE="$(curl -sS -o /dev/null -w '%{http_code}' \
  -X POST "$VERIFY_URL" \
  -H "Authorization: Bearer ${API_KEY}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  --max-time 15 \
  -d "{\"hostname\":\"${HOSTNAME_VAL}\",\"status\":\"online\"}" || printf '000')"

case "$HTTP_CODE" in
  200)
    echo "API Key verified."
    ;;
  401|403)
    echo "Error: Invalid or revoked Agent API Key (HTTP ${HTTP_CODE}). Installation aborted." >&2
    show_api_key_instructions
    exit 1
    ;;
  *)
    echo "Error: Failed to validate API Key against ${PANEL_URL} (HTTP ${HTTP_CODE}). Installation aborted." >&2
    echo "Please verify your internet connection and that ${PANEL_URL} is reachable, then re-run this installer." >&2
    exit 1
    ;;
esac

TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT INT TERM
TMP_BIN="$TMP_DIR/nova-backups-agent"
DOWNLOAD_URL="${BASE_URL%/}/v${VERSION}/nova-backups-agent-linux-${ARCH}"

echo "Downloading Nova Backups Agent v${VERSION} (linux/${ARCH})..."
curl -fsSL "$DOWNLOAD_URL" -o "$TMP_BIN"
chmod 0755 "$TMP_BIN"

if ! command -v rar >/dev/null 2>&1; then
  if command -v apt-get >/dev/null 2>&1; then
    echo "Installing 'rar' prerequisite..."
    if ! DEBIAN_FRONTEND=noninteractive $SUDO apt-get install -y -qq rar >/dev/null 2>&1; then
      echo "Warning: Could not auto-install 'rar'. Install it manually (e.g. sudo apt update && sudo apt install -y rar) before running backups." >&2
    fi
  else
    echo "Warning: 'rar' CLI not found in PATH. Please install 'rar' before running backups." >&2
  fi
fi

$SUDO "$TMP_BIN" install --api-key="$API_KEY" --panel-url="$PANEL_URL"

echo ""
echo "Nova Backups Agent v${VERSION} installed and service started."
echo "Manage the service with: sudo nova-backups status | logs | restart | uninstall"
