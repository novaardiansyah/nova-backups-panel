# Nova Backups Panel

Hi Future Developer,

Welcome to **Nova Backups Panel**, a modern web management interface built with **Laravel 13**, **Inertia.js v3**, and **Svelte 5** for organizing backup schedules, storage destinations, and cloud storage providers. It serves as the central control plane where you define what needs to be backed up, how often it runs, and where archives should be stored ready to be picked up and executed by your **Backup Agent** system.

Nova Backups Panel is designed for developers and system administrators who want a clean, calm workspace to manage automated directory backups without wrestling with scattered config files. Once a backup run is executed by the agent, encrypted `.rar` archives can be retained locally or uploaded directly to **Google Drive**.

> **Note:** Nova Backups Panel acts as the management UI and schedule/storage registry. Actual archive creation, compression, retention pruning, and cloud uploads (e.g., S3 Storage or Google Drive) are carried out by the companion Backup Agent reading the configured schedules and storage targets.

---

## Backup Agent Setup (Pre-Built Binary)

End-users do **not** need source code, Go, or Docker to run the companion **Nova Backups Agent**. Simply download the pre-built binary from the provided **Releases** page and connect it with your `API_KEY`.

### 1. Prerequisites

- **RAR CLI**:
  - **Windows**: Install [WinRAR](https://www.win-rar.com/) (`C:\Program Files\WinRAR\Rar.exe`) or place `Rar.exe` in the same folder as the agent binary.
  - **Linux**: Install `rar` or place the `rar` binary in the same folder as the agent binary.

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

Run the binary with `install` and the `--api-key` flag (this automatically saves `API_KEY` into a `.env` file next to the binary and starts it as a background service):

**Windows (Run PowerShell as Administrator):**

```powershell
.\nova-backups-agent-windows-amd64.exe install --api-key=YOUR_API_KEY
```

**Linux (`sudo`):**

```bash
sudo ./nova-backups-agent-linux-amd64 install --api-key=YOUR_API_KEY
```

> **Optional Flags:**
> - `--panel-url=URL` — Override the panel URL (defaults to `https://nova-backups.novaardiansyah.id`).
> - `--env=PATH` — Load configuration from a custom `.env` file path.

### 5. Or Run in Foreground

```powershell
# Windows
.\nova-backups-agent-windows-amd64.exe --api-key=YOUR_API_KEY
```

```bash
# Linux
./nova-backups-agent-linux-amd64 --api-key=YOUR_API_KEY
```

### 6. Manage the Service

```bash
nova-backups-agent status
nova-backups-agent start
nova-backups-agent stop
nova-backups-agent uninstall
```

Within 1 minute, the agent sends its initial heartbeat and its status in **Infrastructure → Agents** switches from `offline` to `online`.

### 7. Local Backup & Working Directories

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

### Email Verification with OTP

Verify new accounts using a time-limited 6-digit OTP code with rate-limited resend support.

![Verify Email Page](./public/demo/verify-email-page.png)

### Manage Profile & Account Security

Update your display name and configure or rotate your account password from the Profile panel, while keeping your sign-in email clearly displayed.

![Client Area Profile](./public/demo/client-area-profile.png)

### Monitor Backup Executions

Review recorded backup runs with execution status badges (`success`, `failed`, `pending`), backup type tags (`files`, `database`, `full`, `incremental`), file sizes, timestamps, and contextual actions.

![Client Area Backups](./public/demo/client-area-backups.png)

### Configure Automated Backup Schedules

Define file or database backup schedules with custom filename patterns, include/exclude paths, database drivers, intervals, retention counts, and local or cloud sync destinations plus a read-only **Detail** dialog with one-click `UID` copy.

![Client Area Backup Schedules](./public/demo/client-area-backup-schedules.png)

### Manage Backup Storage Targets

Configure storage destinations linked to your providers, toggle active/inactive status, and manage destination-specific credentials and keys.

![Client Area Backup Storage](./public/demo/client-area-backup-storage.png)

### Define Storage Providers

Register reusable storage provider templates (such as **S3 Storage** or **Google Drive**) along with their required configuration key-value pairs, accessible via right-click context menus or icon action buttons.

![Client Area Backup Storage Providers](./public/demo/client-area-backup-storage-providers.png)

### Personalize Themes & Language

Switch seamlessly between **Light**, **Dark**, and **System** themes and toggle between **English (`en`)** and **Indonesian (`id`)** localization.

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
