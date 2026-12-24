& {
  $ErrorActionPreference = "Stop"

  $Version = if ($env:NOVA_BACKUPS_VERSION) { $env:NOVA_BACKUPS_VERSION } else { "1.2.6" }
  $BaseUrl = if ($env:NOVA_BACKUPS_BASE_URL) { $env:NOVA_BACKUPS_BASE_URL.TrimEnd("/") } else { "https://files.novaardiansyah.id/release/nova-backups" }
  $PanelUrl = if ($env:NOVA_BACKUPS_PANEL_URL) { $env:NOVA_BACKUPS_PANEL_URL.TrimEnd("/") } else { "https://nova-backups.novaardiansyah.id" }
  $ApiKey = if ($env:NOVA_BACKUPS_API_KEY) { $env:NOVA_BACKUPS_API_KEY.Trim() } else { "" }

  function Show-ApiKeyInstructions {
    Write-Host ""
    Write-Host "How to get a valid Agent API Key:" -ForegroundColor Yellow
    Write-Host "  1. Sign in to Nova Backups Panel ($PanelUrl)"
    Write-Host "  2. Open Infrastructure -> Agents and create or select an agent"
    Write-Host "  3. Open 'Manage API Key', reveal, and copy the active API Key"
    Write-Host "  4. Re-run this installer and enter the valid API Key when prompted."
  }

  function Find-RarExecutable {
    $cmd = Get-Command rar -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }

    $cmdExe = Get-Command Rar.exe -ErrorAction SilentlyContinue
    if ($cmdExe) { return $cmdExe.Source }

    $candidates = @(
      "C:\Program Files\WinRAR\Rar.exe",
      "C:\Program Files (x86)\WinRAR\Rar.exe",
      "C:\Nova Backups\Runner\Rar.exe"
    )
    foreach ($path in $candidates) {
      if (Test-Path $path) { return $path }
    }
    return $null
  }

  function Ensure-RarInstalled {
    if (Find-RarExecutable) {
      return $true
    }

    Write-Host "Required dependency 'WinRAR (Rar.exe)' not found. Attempting automatic installation..." -ForegroundColor Yellow

    $winget = Get-Command winget -ErrorAction SilentlyContinue
    if ($winget) {
      try {
        & $winget.Source install --id RARLab.WinRAR --exact --silent --accept-package-agreements --accept-source-agreements
        if (Find-RarExecutable) { return $true }
      } catch {
        # Fall through to other package managers or manual error
      }
    }

    $choco = Get-Command choco -ErrorAction SilentlyContinue
    if ($choco) {
      try {
        & $choco.Source install winrar -y
        if (Find-RarExecutable) { return $true }
      } catch {
        # Fall through to other package managers or manual error
      }
    }

    $scoop = Get-Command scoop -ErrorAction SilentlyContinue
    if ($scoop) {
      try {
        & $scoop.Source install winrar
        if (Find-RarExecutable) { return $true }
      } catch {
        # Fall through to manual error
      }
    }

    return [bool](Find-RarExecutable)
  }

  $isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)
  if (-not $isAdmin) {
    Write-Host "Error: Administrator privileges are required. Installation aborted." -ForegroundColor Red
    Write-Host "Please open Command Prompt (cmd) or PowerShell as Administrator and re-run this command."
    return
  }

  if (-not (Ensure-RarInstalled)) {
    Write-Host "Error: Required dependency 'WinRAR (Rar.exe)' is not installed and could not be installed automatically." -ForegroundColor Red
    Write-Host "Please install WinRAR manually from https://www.win-rar.com/download.html (or run 'winget install RARLab.WinRAR'), then re-run this installer."
    return
  }

  if ([string]::IsNullOrWhiteSpace($ApiKey)) {
    $ApiKey = (Read-Host "Enter your Agent API Key").Trim()
  }

  if ([string]::IsNullOrWhiteSpace($ApiKey)) {
    Write-Host "Error: Agent API Key is required. Installation aborted." -ForegroundColor Red
    Show-ApiKeyInstructions
    return
  }

  Write-Host "Validating Agent API Key against $PanelUrl..."
  try {
    [Net.ServicePointManager]::SecurityProtocol = [Net.ServicePointManager]::SecurityProtocol -bor 3072 -bor 12288
  } catch {
    [Net.ServicePointManager]::SecurityProtocol = [Net.ServicePointManager]::SecurityProtocol -bor 3072
  }
  $VerifyUrl = "$PanelUrl/api/v1/agent/heartbeat"
  $Headers = @{
    "Authorization" = "Bearer $ApiKey"
    "Accept"        = "application/json"
  }
  $Body = @{
    hostname = $env:COMPUTERNAME
    status   = "online"
  } | ConvertTo-Json -Compress

  try {
    $null = Invoke-RestMethod -Uri $VerifyUrl -Method Post -Headers $Headers -Body $Body -ContentType "application/json" -TimeoutSec 15
  } catch {
    $StatusCode = $null
    if ($_.Exception.Response) {
      $StatusCode = [int]$_.Exception.Response.StatusCode
    }
    if ($StatusCode -eq 401 -or $StatusCode -eq 403) {
      Write-Host "Error: Invalid or revoked Agent API Key (HTTP $StatusCode). Installation aborted." -ForegroundColor Red
      Show-ApiKeyInstructions
    } else {
      Write-Host "Error: Failed to validate API Key against $PanelUrl. Installation aborted." -ForegroundColor Red
      Write-Host "Details: $($_.Exception.Message)"
      Write-Host "Please verify your internet connection and that $PanelUrl is reachable, then re-run this installer."
    }
    return
  }

  Write-Host "API Key verified." -ForegroundColor Green

  $DownloadUrl = "$BaseUrl/v$Version/nova-backups-agent-windows-amd64.exe"
  $TmpExe = Join-Path $env:TEMP ("nova-backups-agent-" + [guid]::NewGuid().ToString("N") + ".exe")

  try {
    Write-Host "Downloading Nova Backups Agent v$Version (windows/amd64)..."
    $CurlExe = Get-Command curl.exe -ErrorAction SilentlyContinue
    if ($CurlExe) {
      & $CurlExe.Source -fsSL $DownloadUrl -o $TmpExe
      if ($LASTEXITCODE -ne 0) {
        throw "curl.exe failed with exit code $LASTEXITCODE"
      }
    } else {
      Invoke-WebRequest -Uri $DownloadUrl -OutFile $TmpExe -UseBasicParsing
    }

    Write-Host "Installing Windows Service..."
    & $TmpExe install --api-key="$ApiKey" --panel-url="$PanelUrl"
    if ($LASTEXITCODE -ne 0) {
      Write-Host "Error: Agent service installation failed with exit code $LASTEXITCODE." -ForegroundColor Red
      return
    }

    Write-Host ""
    Write-Host "Nova Backups Agent v$Version installed and service started." -ForegroundColor Green
    Write-Host "Restart your terminal, then manage with: nova-backups status | logs | restart | uninstall"
  } finally {
    if (Test-Path $TmpExe) {
      Remove-Item -Path $TmpExe -Force -ErrorAction SilentlyContinue
    }
  }
}
