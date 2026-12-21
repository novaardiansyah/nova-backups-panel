# Nova Backups Panel

Hi Future Developer,

Welcome to **Nova Backups Panel**, a modern web management interface built with **Laravel 13**, **Inertia.js v3**, and **Svelte 5** for organizing backup schedules, storage destinations, and cloud storage providers. It serves as the central control plane where you define what needs to be backed up, how often it runs, and where archives should be stored ready to be picked up and executed by your **Backup Agent** system.

Nova Backups Panel is designed for developers and system administrators who want a clean, calm workspace to manage automated directory backups without wrestling with scattered config files. Once a backup run is executed by the agent, encrypted `.rar` archives can be retained locally or uploaded directly to **Google Drive**.

> **Note:** Nova Backups Panel acts as the management UI and schedule/storage registry. Actual archive creation, compression, retention pruning, and cloud uploads (e.g., S3 Storage or Google Drive) are carried out by the companion Backup Agent reading the configured schedules and storage targets.

---

## Backup Agent Setup (Pre-Built Binary)

End-users do **not** need source code or Go to run the companion **Nova Backups Agent**. Simply download the pre-built binary from the provided **Releases** page and connect it with your `API_KEY`.

### 1. Prerequisites

- **RAR CLI**:
  - **Windows**: Install [WinRAR](https://www.win-rar.com/) (`winget install RARLab.WinRAR`).
  - **Linux (Ubuntu / Debian)**:
    ```bash
    sudo apt update && sudo apt install -y rar
    ```

### 2. Download the Agent Binary

Download the binary for your operating system from the **Releases** page:
- **Windows**: `nova-backups-agent-windows-amd64.exe`
- **Linux**: `nova-backups-agent-linux-amd64` (or `arm64`), then make it executable:
  ```bash
  chmod +x nova-backups-agent-linux-amd64
  ```

### 3. Get Your API Key

1. Sign in to **Nova Backups Panel** (`https://nova-backups.novaardiansyah.id`).
2. Open **Infrastructure → Agents** and click **New Agent**.
3. Open **Manage API Key** from the agent's action menu, reveal, and copy your `API_KEY`.

### 4. Install as a Background Service (Recommended)

Run the downloaded binary once with `install` and `--api-key`. This automatically:
- Copies and renames the binary to `C:\Nova Backups\Runner\nova-backups.exe` (Windows, added to System `PATH`) or `/usr/local/bin/nova-backups` (Linux).
- Saves `API_KEY` into `.env` in the service folder (`C:\Nova Backups\Runner\.env` on Windows, `/etc/nova-backups/.env` on Linux).
- Registers and starts the background service (**Windows Service** / **Linux `systemd`**).

**Windows (One-Line Installer via Git Bash as Administrator):**

```bash
curl -fsSL https://nova-backups.novaardiansyah.id/install-windows.sh | sh
```

Or run the downloaded `.exe` manually in PowerShell as Administrator:

```powershell
.\nova-backups-agent-windows-amd64.exe --api-key=YOUR_API_KEY
```

**Linux (One-Line Installer — Recommended):**

```bash
curl -fsSL https://nova-backups.novaardiansyah.id/install-linux.sh | sh
```

The installer will prompt for your `API_KEY` interactively (or you can pass `--api-key=YOUR_API_KEY` via `sh -s --`).

**Linux (Manual Binary):**

```bash
sudo ./nova-backups-agent-linux-amd64 --api-key=YOUR_API_KEY
```

> **Optional Flags:**
> - `--panel-url=URL` — Override the panel URL (defaults to `https://nova-backups.novaardiansyah.id`).
> - `--env=PATH` — Load configuration from a custom `.env` file path.

### 5. Manage & Monitor the Service

After installation completes, **restart your terminal** (close and reopen PowerShell / terminal so `PATH` is refreshed). The agent runs automatically in the background, and you can manage it from anywhere using `nova-backups` (with Administrator / `sudo` privileges):

```bash
nova-backups status
nova-backups logs
nova-backups start
nova-backups stop
nova-backups uninstall
```

Monitor the agent's heartbeat within 1 minute either in **Nova Backups Panel → Infrastructure → Agents** (status switches from `offline` to `online`) or directly via live logs (`nova-backups logs`).

### 6. Local Backup & Working Directories

The agent archives directly from your source directories without copying source files first:
- **Windows**: Archives are built in `C:\Nova Backups\Working` and cleaned up automatically after each run. If **Keep Local Archive** is enabled, the finished `.rar` is moved to `C:\Nova Backups`.
- **Linux**: Archives are built in `/var/lib/nova-backups/Working` (or `~/nova-backups/Working` when running without root) and cleaned up automatically after each run. If **Keep Local Archive** is enabled, the finished `.rar` is moved to `/var/lib/nova-backups` (or `~/nova-backups`).

---

## Screenshots

Every screenshot below illustrates Nova Backups Panel running live across authentication, email verification, backup management, storage configuration, and user preferences.

### Passwordless & Password Authentication

Sign in cleanly with your email and password or request a one-time verification code (OTP) delivered to your inbox.

![Login Page](./public/demo/login-page.png)

### Account Registration

Create a new account with email verification and guided onboarding to set up your workspace quickly.

![Register Page](./public/demo/register-page.png)

### Monitor Backup Executions

Review recorded backup runs with execution status badges (`completed`, `running`, `failed`), trigger types (`scheduled`, `manual`), timestamps, and slide-over details.

![Client Area Backups](./public/demo/client-area-backups.png)

### Configure Automated Backup Schedules

Define directory-only backup schedules with glob exclusion patterns, custom filename prefixes, **Next Backup** estimates, and Google Drive destinations.

![Client Area Backup Schedules](./public/demo/client-area-backup-schedules.png)

### Inspect Encrypted Backup Files

View completed `.rar` archives, SHA-256 checksums, local retention status, and direct Google Drive file links.

![Client Area Backup Files](./public/demo/client-area-backup-files.png)

### Manage Native Backup Agents

Monitor connected Windows and Linux agents (`online` / `offline`), host metadata, and reveal, copy, or rotate keys in **Manage API Key**.

![Client Area Agents](./public/demo/client-area-agents.png)

### Manage Google Drive Storage Accounts

Connect Google Drive accounts via OAuth and manage target cloud destinations with encrypted credential storage.

![Client Area Backup Storage](./public/demo/client-area-backup-storage.png)

### Personalize Themes, Language & Encryption

Switch seamlessly between **Light**, **Dark**, and **System** themes, toggle **English (`en`)** and **Indonesian (`id`)**, and configure RAR encryption settings.

![Client Area Preferences](./public/demo/client-area-preference.png)

---

## Dazzling Tech Stack

- [Laravel 13](https://laravel.com/) - Backend framework, authentication, validation, and database persistence
- [Inertia.js v3](https://inertiajs.com/) - Modern monolith bridge connecting Laravel controllers with Svelte 5 pages
- [Svelte 5](https://svelte.dev/) - Reactive UI built with runes (`$state`, `$derived`, `$effect`)
- [TypeScript](https://www.typescriptlang.org/) - Strict frontend type checking via `svelte-check`
- [Tailwind CSS v4](https://tailwindcss.com/) - Semantic design tokens with light and dark theme support
- [Vite+](https://viteplus.dev/) - Fast frontend bundling and project checks
- [Laravel Wayfinder](https://github.com/laravel/wayfinder) - Typed route and controller action generation

---

## What You Can Do

- **Backup Schedule Management**: Create, inspect (`Detail`), edit, and delete automated directory backup schedules (source paths, glob exclusion rules) with configurable intervals and retention limits.
- **Storage Providers & Destinations**: Define reusable provider templates (e.g., S3-compatible storage, Google Drive) and attach concrete storage destinations with custom key-value configurations.
- **Backup Execution Tracking**: View backup history with status badges, type badges, file sizes, timestamps, and right-click context menus.
- **Persistent URL Navigation & Actions**: Active tabs (`?tab=...`) and open dialogs (`?action=create|detail|edit|delete&id=<uuid_v7>`) are synchronized with URL query parameters so page refreshes preserve your exact view.
- **UUID v7 Public Identifiers**: Every table stores a generated UUID v7 `uid` for safe URL and UI identification while keeping numeric primary keys internal.
- **OTP & Password Authentication**: Supports email OTP sign-in, password sign-in, registration verification, and password resets.
- **Themes & Bilingual UI**: Supports Light, Dark, and System themes along with English and Indonesian interface translations.

---

## Good to Know

- **Control Plane Architecture**: This panel prepares and stores backup schedules, storage targets, and provider configurations; your external **Backup Agent** executes the jobs and uploads resulting archives to local paths or cloud providers like **S3 Storage** and **Google Drive**.
- **Contextual Actions Everywhere**: All backup tabs share consistent icon-only action buttons, right-click context menus, confirmation dialogs, and compact status badges.
- **Read-Only Schedule Inspection**: Use the **Detail** action on any schedule to review full source, retention, and cloud destination settings without risking accidental edits.

---

## Let's Connect

Need to chat? Feel free to drop me a line via [Email](mailto:novaardiansyah78@gmail.com) or hit me up on [WhatsApp](https://wa.me/6289506668480). I'm just a message away, ready to groove with you!

---

## Project Status

![stages](https://img.shields.io/badge/stages-production-informational)
![Laravel](https://img.shields.io/badge/Laravel-13-red)
![Svelte](https://img.shields.io/badge/Svelte-5-orange)
![Inertia](https://img.shields.io/badge/Inertia.js-v3-purple)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-v4-blue)

---

**Happy coding and collaborating!**  
- Nova Ardiansyah
