import type { LocalePreference } from "@/lib/theme.js";

export interface ChangelogHighlight {
  title: string | null;
  description: string;
}

export interface ChangelogRelease {
  version: string;
  publishedAt: string;
  url: string;
  summary: string;
  highlights: ChangelogHighlight[];
}

export interface ChangelogCopy {
  eyebrow: string;
  title: string;
  description: string;
  releasesLink: string;
  downloadsCta: string;
  latest: string;
  highlights: string;
  releaseLink: string;
  downloadsTitle: string;
}

export const changelogContent: Record<LocalePreference, ChangelogCopy> = {
  en: {
    eyebrow: "Changelog",
    title: "Release history.",
    description:
      "Every release of Nova Backups Panel and Nova Backups Agent, including platform support, security updates, and workflow improvements.",
    releasesLink: "GitHub Releases",
    downloadsCta: "Download v1.2.7",
    latest: "Latest",
    highlights: "Highlights",
    releaseLink: "View release on GitHub",
    downloadsTitle: "Ready to run Nova Backups Agent?",
  },
  id: {
    eyebrow: "Changelog",
    title: "Riwayat rilis.",
    description:
      "Setiap rilis Nova Backups Panel dan Nova Backups Agent, termasuk dukungan platform, pembaruan keamanan, dan peningkatan alur kerja.",
    releasesLink: "GitHub Releases",
    downloadsCta: "Unduh v1.2.7",
    latest: "Terbaru",
    highlights: "Sorotan Rilis",
    releaseLink: "Lihat rilis di GitHub",
    downloadsTitle: "Siap menjalankan Nova Backups Agent?",
  },
};

export const changelogReleases: Record<LocalePreference, ChangelogRelease[]> = {
  en: [
    {
      version: "v1.2.7",
      publishedAt: "2026-12-25",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.7",
      summary:
        "Fails stale leased/running tasks when an agent reconnects so pending backups continue, and immediately cleans up local archives when Keep Local is disabled.",
      highlights: [
        {
          title: "Unblock Pending Tasks After Interrupted Runs",
          description:
            "Updated `claimTask` in `nova-backups-panel` to mark stale `leased` agent tasks and their `running` backup runs as `failed` when an agent reconnects, allowing subsequent `pending` tasks to proceed immediately.",
        },
        {
          title: "Clean Local Archive Cleanup",
          description:
            "Updated `nova-backups-agent` to immediately remove local archives and working run directories after upload when `Keep Local` is disabled, and to clean stale `Working` entries on startup.",
        },
      ],
    },
    {
      version: "v1.2.6",
      publishedAt: "2026-12-24",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.6",
      summary:
        "Skips symbolic links during backup scanning and archiving in the agent, and adds schedule filters and status tabs in the panel.",
      highlights: [
        {
          title: "Ignore Symbolic Links During Backup",
          description:
            "Updated `nova-backups-agent` directory scanning and pre-archive checks to skip symbolic links (`ModeSymlink`) so symlinks are never included in backup archives.",
        },
        {
          title: "Backup Schedules Filters & Backup Runs Status Tabs",
          description:
            "Added `Agent` and `Active` filters to `Backup Schedules`, and added `All`, `Pending`, `Running`, `Completed`, and `Failed` status tabs with badge counts on `Backup Runs`.",
        },
      ],
    },
    {
      version: "v1.2.5",
      publishedAt: "2026-12-23",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.5",
      summary:
        "Improves archive resilience for UTF-8 filenames and unreadable files, enforces installer prerequisites, persists panel login sessions for 30 days, and streamlines Backup Runs and Backup Schedules workflows.",
      highlights: [
        {
          title: "UTF-8 Filename & Unreadable File Resilience in Archive",
          description:
            "Updated `nova-backups-agent` to pass `-scfl` for UTF-8 `@listfile` parsing, skip unreadable or invalid child files during directory scanning and pre-archive checks, and treat RAR exit code `1` as non-fatal when an archive is produced.",
        },
        {
          title: "Prerequisite Enforcement in Installers",
          description:
            "Updated `install-linux.sh` and `install-windows.ps1` to validate `root`/`sudo` (or Administrator), `systemd`, and `rar`/`WinRAR`, auto-installing missing dependencies when possible and aborting with clear manual instructions otherwise.",
        },
        {
          title: "Unified Backup Runs, Filters & Schedule Shortcuts",
          description:
            "Merged `Backup Files` into `Backup Runs` with toggleable hidden-by-default file columns, added Trigger/Status/Agent filters, added an `Edit` shortcut to the linked schedule, and added `Replicate` on Backup Schedules.",
        },
        {
          title: "30-Day Persistent Panel Login Sessions",
          description:
            "Configured panel sessions to persist for 30 days (`43200` minutes) across browser restarts using `http-only` cookies.",
        },
      ],
    },
    {
      version: "v1.2.4",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.4",
      summary:
        "Improves Google Drive folder lookup reliability with paginated case-insensitive matching and adds a one-click Reconnect action in Storage Accounts.",
      highlights: [
        {
          title: "Case-Insensitive Paginated Google Drive Folder Lookup",
          description:
            "Updated the agent folder search to paginate all non-trashed subfolders in the target parent and match case-insensitively (preferring exact case) so folders like `/Backups` and `/backups` are never duplicated.",
        },
        {
          title: "One-Click Google Drive Reconnect",
          description:
            "Added a `Reconnect` row action in Storage Accounts so previously connected Google Drive accounts can easily re-authorize with the full `drive` scope.",
        },
      ],
    },
    {
      version: "v1.2.3",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.3",
      summary:
        "Adds {YmdHis} date pattern preview and runtime expansion for Google Drive paths and filenames, and prevents duplicate Google Drive folders on upload.",
      highlights: [
        {
          title: "Date Pattern Preview & Expansion ({YmdHis})",
          description:
            "Backup Schedule destinations now support `{YmdHis}` placeholders (e.g. `/backups/{Y-m-d}`) with live previews in the panel and automatic expansion by the agent, appending `-Ymd-His` to filenames only when no date pattern is provided.",
        },
        {
          title: "Duplicate-Free Google Drive Folder Resolution",
          description:
            "Updated Google Drive OAuth to request the `drive` scope so pre-existing folders are visible before upload, and ordered folder lookups by `createdTime` to deterministically reuse the oldest matching folder.",
        },
      ],
    },
    {
      version: "v1.2.2",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.2",
      summary:
        "Adds pre-filled Windows and Linux install/update commands inside the Manage API Key modal and introduces heartbeat-driven automatic agent updates.",
      highlights: [
        {
          title: "One-Click Install & Update Commands in Manage API Key",
          description:
            "Generated copyable Windows PowerShell and Linux shell commands pre-filled with the active API key directly inside the Agents Resource Manage API Key modal.",
        },
        {
          title: "Heartbeat-Driven Agent Auto-Update",
          description:
            "Panel heartbeats now advertise `latest_version` and `download_base_url`, allowing idle agents to automatically download updates and restart cleanly on Linux and Windows.",
        },
      ],
    },
    {
      version: "v1.2.1",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.1",
      summary:
        "Fixes nested folder preservation in RAR archives, attributes agent heartbeat activity logs to the owning user, and adds Backup Schedule pause, Backup Now, and Soft Delete bulk actions.",
      highlights: [
        {
          title: "Preserved Folder Structure in RAR Archives",
          description:
            "Updated `nova-backups-agent` to archive relative paths per source base directory without `-ep1`, preserving nested subdirectories and multi-source directory trees.",
        },
        {
          title: "Activity Log User Attribution for Heartbeats",
          description:
            "Resolved the owning user from the agent API key in `AuthenticateAgent` so heartbeat and agent activity logs record `causer_type`, `causer_id`, and user name instead of `System`.",
        },
        {
          title: "Backup Schedule Actions & Soft Delete Bulk Actions",
          description:
            "Added `Non-Active` and `Activate` record and bulk actions, renamed `Run Now` to `Backup Now` with a bulk action, and completed Filament Soft Delete bulk/header actions.",
        },
      ],
    },
    {
      version: "v1.2.0",
      publishedAt: "2026-12-21",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.0",
      summary:
        "Adds in-place agent API key rotation and service restart commands, cross-platform service management refinements, and dedicated Downloads, Documentation, and Changelog pages.",
      highlights: [
        {
          title: "In-Place API Key Rotation & Service Restart",
          description:
            "Added `nova-backups set-api-key` (`change-api-key`) and `nova-backups restart` commands so rotated API keys take effect without uninstalling or reinstalling the agent service.",
        },
        {
          title: "Cross-Platform Service & CLI Refinements",
          description:
            "Improved Windows Service and Linux systemd lifecycle handling, live log streaming, and streamlined no-Docker setup instructions.",
        },
        {
          title: "Downloads, Documentation & Changelog Pages",
          description:
            "Added dedicated responsive pages for agent binary downloads, CLI/service documentation, and release history across Light, Dark, and System themes.",
        },
      ],
    },
    {
      version: "v1.0.0",
      publishedAt: "2026-12-20",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.0.0",
      summary:
        "Initial public release of Nova Backups Panel and the standalone Go-based Nova Backups Agent for automated encrypted directory backups.",
      highlights: [
        {
          title: "Native Backup Agent (Windows & Linux)",
          description:
            "Pre-built standalone binaries for Windows x64, Linux x86_64, and Linux ARM64 with automatic Windows Service and systemd installation.",
        },
        {
          title: "Encrypted RAR & SHA-256 Verification",
          description:
            "Encrypts both archive contents and filenames using RAR CLI, generating SHA-256 checksums before uploading.",
        },
        {
          title: "Google Drive OAuth Integration",
          description:
            "Connect multiple Google Drive accounts via OAuth with encrypted token storage and per-schedule destination folders.",
        },
        {
          title: "Immutable Schedule Versioning & Exclusions",
          description:
            "Configure directory-only backup schedules, glob exclusion patterns, manual runs, and local archive retention.",
        },
        {
          title: "Bilingual Panel & Theme Support",
          description:
            "Full English and Indonesian localization with Light, Dark, and System themes across landing, auth, and client workspace.",
        },
      ],
    },
  ],
  id: [
    {
      version: "v1.2.7",
      publishedAt: "2026-12-25",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.7",
      summary:
        "Menggagalkan task leased/running yang macet saat agent terhubung kembali agar antrean pending tetap berjalan, serta langsung menghapus arsip lokal saat Keep Local tidak aktif.",
      highlights: [
        {
          title: "Lanjutkan Antrean Pending Setelah Run Terputus",
          description:
            "Memperbarui `claimTask` di `nova-backups-panel` untuk menandai task agent `leased` dan backup run `running` yang macet sebagai `failed` saat agent terhubung kembali, sehingga task `pending` berikutnya langsung diproses.",
        },
        {
          title: "Pembersihan Arsip Lokal Otomatis",
          description:
            "Memperbarui `nova-backups-agent` untuk langsung menghapus file arsip lokal dan direktori kerja setelah upload selesai saat `Keep Local` tidak aktif, serta membersihkan sisa direktori `Working` saat startup.",
        },
      ],
    },
    {
      version: "v1.2.6",
      publishedAt: "2026-12-24",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.6",
      summary:
        "Mengabaikan symbolic link saat pemindaian dan pengarsipan backup di agent, serta menambahkan filter jadwal dan tab status pada panel.",
      highlights: [
        {
          title: "Abaikan Symbolic Link Saat Backup",
          description:
            "Memperbarui pemindaian direktori dan pemeriksaan pra-arsip pada `nova-backups-agent` untuk melewati symbolic link (`ModeSymlink`) agar tidak pernah masuk ke dalam arsip backup.",
        },
        {
          title: "Filter Backup Schedules & Tab Status Backup Runs",
          description:
            "Menambahkan filter `Agent` dan `Active` pada `Backup Schedules`, serta tab status `All`, `Pending`, `Running`, `Completed`, dan `Failed` dengan badge jumlah pada `Backup Runs`.",
        },
      ],
    },
    {
      version: "v1.2.5",
      publishedAt: "2026-12-23",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.5",
      summary:
        "Meningkatkan ketahanan arsip untuk nama file UTF-8 dan file tidak terbaca, memastikan prasyarat installer terpenuhi, memperpanjang sesi login panel menjadi 30 hari, serta menyederhanakan alur Backup Runs dan Backup Schedules.",
      highlights: [
        {
          title: "Dukungan Nama File UTF-8 & Abaikan File Tidak Terbaca",
          description:
            "Memperbarui `nova-backups-agent` untuk mengirim `-scfl` agar `@listfile` dibaca sebagai UTF-8, melewati file/direktori anak yang tidak terbaca saat scan dan pra-arsip, serta menangani exit code RAR `1` secara non-fatal bila arsip berhasil dibuat.",
        },
        {
          title: "Validasi & Instalasi Otomatis Prasyarat Installer",
          description:
            "Memperbarui `install-linux.sh` dan `install-windows.ps1` untuk memvalidasi `root`/`sudo` (atau Administrator), `systemd`, dan `rar`/`WinRAR`, menginstall otomatis jika memungkinkan, atau membatalkan instalasi dengan panduan manual.",
        },
        {
          title: "Penyatuan Backup Files ke Backup Runs, Filter & Pintasan",
          description:
            "Menggabungkan `Backup Files` ke `Backup Runs` dengan kolom file tersembunyi yang dapat di-toggle, menambahkan filter Trigger/Status/Agent, pintasan `Edit` ke jadwal terkait, serta aksi `Replicate` pada Backup Schedules.",
        },
        {
          title: "Sesi Login Panel Persisten 30 Hari",
          description:
            "Mengonfigurasi sesi login panel agar berlaku selama 30 hari (`43200` menit) saat browser di-restart menggunakan cookie `http-only`.",
        },
      ],
    },
    {
      version: "v1.2.4",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.4",
      summary:
        "Meningkatkan keandalan pencarian folder Google Drive dengan pencocokan case-insensitive berpaginasi dan menambahkan aksi Reconnect satu klik di Storage Accounts.",
      highlights: [
        {
          title: "Pencarian Folder Google Drive Case-Insensitive & Berpaginasi",
          description:
            "Memperbarui pencarian folder agent untuk memaginasi seluruh subfolder non-trashed di parent tujuan dan mencocokkan nama secara case-insensitive (dengan prioritas exact-case) agar folder seperti `/Backups` dan `/backups` tidak terduplikasi.",
        },
        {
          title: "Aksi Reconnect Google Drive Satu Klik",
          description:
            "Menambahkan aksi `Reconnect` pada daftar Storage Accounts agar akun Google Drive yang terhubung sebelumnya dapat melakukan otorisasi ulang dengan scope `drive` penuh.",
        },
      ],
    },
    {
      version: "v1.2.3",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.3",
      summary:
        "Menambahkan preview serta pemrosesan pola tanggal `{YmdHis}` untuk Google Drive Path dan Filename, serta mencegah pembuatan folder Google Drive ganda saat upload.",
      highlights: [
        {
          title: "Preview & Pemrosesan Pola Tanggal ({YmdHis})",
          description:
            "Konfigurasi tujuan Backup Schedule kini mendukung token `{YmdHis}` (misalnya `/backups/{Y-m-d}`) dengan preview langsung di panel dan ekspansi otomatis di agent, serta menambahkan `-Ymd-His` ke filename hanya jika tidak ada pola tanggal.",
        },
        {
          title: "Resolusi Folder Google Drive Tanpa Duplikat",
          description:
            "Memperbarui OAuth Google Drive ke scope `drive` agar folder yang sudah ada terbaca sebelum upload, dan mengurutkan pencarian folder berdasarkan `createdTime` untuk menggunakan folder tertua secara konsisten.",
        },
      ],
    },
    {
      version: "v1.2.2",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.2",
      summary:
        "Menambahkan perintah instalasi/update Windows dan Linux yang sudah terisi API key di modal Manage API Key serta mekanisme auto-update agent melalui heartbeat.",
      highlights: [
        {
          title: "Perintah Instalasi & Update Siap Salin di Manage API Key",
          description:
            "Menampilkan perintah PowerShell Windows dan shell Linux yang otomatis terisi API key aktif di modal Manage API Key pada Agents Resource.",
        },
        {
          title: "Auto-Update Agent Berbasis Heartbeat",
          description:
            "Respon heartbeat panel kini menyertakan `latest_version` dan `download_base_url` sehingga agent yang sedang idle dapat mengunduh pembaruan dan restart otomatis di Linux maupun Windows.",
        },
      ],
    },
    {
      version: "v1.2.1",
      publishedAt: "2026-12-22",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.1",
      summary:
        "Memperbaiki struktur folder bersarang pada arsip RAR, mencatat user pemilik pada activity log heartbeat agent, serta menambahkan aksi massal Non-Active, Backup Now, dan Soft Delete pada Backup Schedules.",
      highlights: [
        {
          title: "Struktur Folder Bersarang pada Arsip RAR",
          description:
            "Memperbarui `nova-backups-agent` agar mengarsipkan path relatif per direktori sumber tanpa flag `-ep1` sehingga subfolder tetap terjaga.",
        },
        {
          title: "Atribusi User pada Activity Log Heartbeat",
          description:
            "Mendeteksi user pemilik dari API key agent di `AuthenticateAgent` sehingga log heartbeat mencatat `causer_type`, `causer_id`, dan nama user alih-alih `System`.",
        },
        {
          title: "Aksi Jadwal Backup & Bulk Action Soft Delete",
          description:
            "Menambahkan aksi `Non-Active`/`Activate`, mengganti `Run Now` menjadi `Backup Now` beserta aksi massalnya, serta melengkapi dukungan Soft Delete di `BackupScheduleResource`.",
        },
      ],
    },
    {
      version: "v1.2.0",
      publishedAt: "2026-12-21",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.2.0",
      summary:
        "Menambahkan rotasi API key agent di tempat serta perintah restart layanan, penyempurnaan manajemen layanan lintas platform, dan halaman Downloads, Documentation, serta Changelog.",
      highlights: [
        {
          title: "Rotasi API Key & Restart Layanan di Tempat",
          description:
            "Menambahkan perintah `nova-backups set-api-key` (`change-api-key`) dan `nova-backups restart` agar API key baru langsung aktif tanpa uninstall atau instal ulang agent.",
        },
        {
          title: "Penyempurnaan Layanan & CLI Lintas Platform",
          description:
            "Peningkatan pengelolaan siklus hidup Windows Service dan systemd Linux, pemantauan log langsung, serta panduan setup tanpa Docker.",
        },
        {
          title: "Halaman Downloads, Documentation & Changelog",
          description:
            "Menambahkan halaman responsif khusus untuk unduhan binary agent, dokumentasi CLI/layanan, dan riwayat rilis dengan dukungan tema Light, Dark, dan System.",
        },
      ],
    },
    {
      version: "v1.0.0",
      publishedAt: "2026-12-20",
      url: "https://github.com/novaardiansyah/nova-backups-panel/releases/tag/v1.0.0",
      summary:
        "Rilis publik perdana Nova Backups Panel dan Nova Backups Agent berbasis Go untuk backup direktori otomatis terenkripsi.",
      highlights: [
        {
          title: "Backup Agent Native (Windows & Linux)",
          description:
            "Binary mandiri siap pakai untuk Windows x64, Linux x86_64, dan Linux ARM64 dengan instalasi otomatis Windows Service dan systemd.",
        },
        {
          title: "RAR Terenkripsi & Verifikasi SHA-256",
          description:
            "Mengenkripsi isi arsip sekaligus nama file menggunakan RAR CLI serta menghasilkan checksum SHA-256 sebelum upload.",
        },
        {
          title: "Integrasi OAuth Google Drive",
          description:
            "Hubungkan beberapa akun Google Drive via OAuth dengan penyimpanan token terenkripsi dan folder tujuan per jadwal.",
        },
        {
          title: "Versioning Jadwal & Pengecualian Glob",
          description:
            "Atur jadwal backup khusus direktori, pola pengecualian glob, eksekusi manual, dan opsi retensi arsip lokal.",
        },
        {
          title: "Panel Dwibahasa & Dukungan Tema",
          description:
            "Dukungan penuh bahasa Inggris dan Indonesia dengan tema Light, Dark, dan System di landing page, autentikasi, dan workspace.",
        },
      ],
    },
  ],
};
