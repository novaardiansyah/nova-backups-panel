#!/bin/sh
set -eu

# Nova Backups Agent installer for Windows (Git Bash / MSYS2 / Cygwin)
# Usage:
#   curl -fsSL https://nova-backups.novaardiansyah.id/install-windows.sh | sh
#   curl -fsSL https://nova-backups.novaardiansyah.id/install-windows.sh | sh -s -- --api-key=YOUR_API_KEY

VERSION="${NOVA_BACKUPS_VERSION:-1.2.0}"
BASE_URL="${NOVA_BACKUPS_BASE_URL:-https://files.novaardiansyah.id/release/nova-backups}"
API_KEY="${NOVA_BACKUPS_API_KEY:-}"
PANEL_URL="${NOVA_BACKUPS_PANEL_URL:-}"

usage() {
  cat <<'EOF'
Nova Backups Agent Windows Installer

Usage:
  install-windows.sh [options]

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
  MINGW*|MSYS*|CYGWIN*)
    ;;
  Linux)
    echo "Error: Linux detected. Please use install-linux.sh instead:" >&2
    echo "  curl -fsSL https://nova-backups.novaardiansyah.id/install-linux.sh | sh" >&2
    exit 1
    ;;
  *)
    echo "Error: Unsupported operating system: $OS" >&2
    exit 1
    ;;
esac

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
TMP_EXE="$TMP_DIR/nova-backups-agent-windows-amd64.exe"
DOWNLOAD_URL="${BASE_URL%/}/v${VERSION}/nova-backups-agent-windows-amd64.exe"

echo "Downloading Nova Backups Agent v${VERSION} (windows/amd64)..."
if [ "$DOWNLOADER" = "curl" ]; then
  curl -fsSL "$DOWNLOAD_URL" -o "$TMP_EXE"
else
  wget -qO "$TMP_EXE" "$DOWNLOAD_URL"
fi
chmod 0755 "$TMP_EXE"

if [ -z "$API_KEY" ] && [ -r /dev/tty ]; then
  printf "Enter your Agent API Key (leave blank to download binary only): " >/dev/tty
  read -r API_KEY </dev/tty || true
fi

if [ -n "$API_KEY" ]; then
  echo "Installing Windows Service (requires Administrator terminal)..."
  if [ -n "$PANEL_URL" ]; then
    "$TMP_EXE" install --api-key="$API_KEY" --panel-url="$PANEL_URL"
  else
    "$TMP_EXE" install --api-key="$API_KEY"
  fi
  echo ""
  echo "Nova Backups Agent v${VERSION} installed and service started."
  echo "Restart your terminal, then manage with: nova-backups status | logs | restart | uninstall"
else
  TARGET_EXE="./nova-backups-agent-windows-amd64.exe"
  cp "$TMP_EXE" "$TARGET_EXE"
  echo ""
  echo "Nova Backups Agent v${VERSION} downloaded to ${TARGET_EXE}."
  echo "Run in PowerShell as Administrator to install:"
  echo "  .\\nova-backups-agent-windows-amd64.exe --api-key=YOUR_API_KEY"
fi
