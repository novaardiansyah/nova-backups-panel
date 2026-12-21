#!/bin/sh
set -eu

# Nova Backups Agent installer for Linux (amd64 / arm64)
# Usage:
#   curl -fsSL https://nova-backups.novaardiansyah.id/install-linux.sh | sh
#   curl -fsSL https://nova-backups.novaardiansyah.id/install-linux.sh | sh -s -- --api-key=YOUR_API_KEY

VERSION="${NOVA_BACKUPS_VERSION:-1.2.0}"
BASE_URL="${NOVA_BACKUPS_BASE_URL:-https://files.novaardiansyah.id/release/nova-backups}"
INSTALL_PATH="/usr/local/bin/nova-backups"
API_KEY="${NOVA_BACKUPS_API_KEY:-}"
PANEL_URL="${NOVA_BACKUPS_PANEL_URL:-}"

usage() {
  cat <<'EOF'
Nova Backups Agent Linux Installer

Usage:
  install-linux.sh [options]

Options:
  --api-key=KEY      Agent API key from Nova Backups Panel (skips prompt)
  --panel-url=URL    Override panel URL (default: https://nova-backups.novaardiansyah.id)
  --version=VER      Agent version to install (default: 1.2.0)
  -h, --help         Show this help message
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

OS="$(uname -s)"
case "$OS" in
  Linux)
    ;;
  Darwin)
    echo "Error: macOS is not supported. Nova Backups Agent supports Linux and Windows." >&2
    exit 1
    ;;
  MINGW*|MSYS*|CYGWIN*)
    echo "Error: Windows detected. Please use install-windows.sh instead:" >&2
    echo "  curl -fsSL https://nova-backups.novaardiansyah.id/install-windows.sh | sh" >&2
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

DOWNLOADER=""
if command -v curl >/dev/null 2>&1; then
  DOWNLOADER="curl"
elif command -v wget >/dev/null 2>&1; then
  DOWNLOADER="wget"
else
  echo "Error: curl or wget is required to download Nova Backups Agent." >&2
  exit 1
fi

TMP_DIR="$(mktemp -d)"
trap 'rm -rf "$TMP_DIR"' EXIT INT TERM
TMP_BIN="$TMP_DIR/nova-backups-agent"
DOWNLOAD_URL="${BASE_URL%/}/v${VERSION}/nova-backups-agent-linux-${ARCH}"

echo "Downloading Nova Backups Agent v${VERSION} (linux/${ARCH})..."
if [ "$DOWNLOADER" = "curl" ]; then
  curl -fsSL "$DOWNLOAD_URL" -o "$TMP_BIN"
else
  wget -qO "$TMP_BIN" "$DOWNLOAD_URL"
fi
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

if [ -z "$API_KEY" ] && [ -r /dev/tty ]; then
  printf "Enter your Agent API Key (leave blank to install binary only): " >/dev/tty
  read -r API_KEY </dev/tty || true
fi

if [ -n "$API_KEY" ]; then
  if [ -n "$PANEL_URL" ]; then
    $SUDO "$TMP_BIN" install --api-key="$API_KEY" --panel-url="$PANEL_URL"
  else
    $SUDO "$TMP_BIN" install --api-key="$API_KEY"
  fi
  echo ""
  echo "Nova Backups Agent v${VERSION} installed and service started."
  echo "Manage the service with: sudo nova-backups status | logs | restart | uninstall"
else
  $SUDO mkdir -p /usr/local/bin
  $SUDO install -m 0755 "$TMP_BIN" "$INSTALL_PATH"
  echo ""
  echo "Nova Backups Agent v${VERSION} installed to ${INSTALL_PATH}."
  echo "To connect your agent and start the background service, run:"
  echo "  sudo nova-backups install --api-key=YOUR_API_KEY"
fi
