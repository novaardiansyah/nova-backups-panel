import type { LocalePreference } from "@/lib/theme.js";

export interface DocsNavItem {
  id: string;
  label: string;
}

export interface DocsNavGroup {
  title: string;
  items: DocsNavItem[];
}

export interface DocsImage {
  src: string;
  width: number;
  height: number;
  alt: string;
  caption: string;
}

export interface DocsCodeBlock {
  label: string;
  code: string;
}

export interface DocsSection {
  id: string;
  title: string;
  paragraphs: string[];
  items: string[];
  codes?: DocsCodeBlock[];
  images: DocsImage[];
  note: string | null;
}

export interface DocsCopy {
  eyebrow: string;
  title: string;
  description: string;
  updatedLabel: string;
  updated: string;
  sidebarLabel: string;
  onThisPage: string;
  nextLabel: string;
  nextTitle: string;
  nextDescription: string;
  downloadsCta: string;
  githubCta: string;
  groups: DocsNavGroup[];
  sections: DocsSection[];
}

export const docsContent: Record<LocalePreference, DocsCopy> = {
  en: {
    eyebrow: "Documentation",
    title: "How Nova Backups works.",
    description:
      "Architecture overview, native agent installation, directory schedules, encrypted RAR packaging, and Google Drive upload setup.",
    updatedLabel: "Updated",
    updated: "December 2026",
    sidebarLabel: "Documentation",
    onThisPage: "On this page",
    nextLabel: "Next step",
    nextTitle: "Ready to deploy your first backup agent?",
    nextDescription:
      "Download the pre-built Windows or Linux binary, connect your API key, and manage every schedule from one panel.",
    downloadsCta: "Download Agent",
    githubCta: "View on GitHub",
    groups: [
      {
        title: "Overview",
        items: [
          { id: "introduction", label: "Introduction" },
          { id: "architecture", label: "Architecture" },
        ],
      },
      {
        title: "Agent Setup",
        items: [
          { id: "prerequisites", label: "Prerequisites" },
          { id: "install-agent", label: "Install Agent" },
          { id: "service-cli", label: "Service & Logs CLI" },
        ],
      },
      {
        title: "Panel & Storage",
        items: [
          { id: "schedules", label: "Schedules & Exclusions" },
          { id: "google-drive", label: "Google Drive & Retention" },
          { id: "security", label: "Encryption & Security" },
        ],
      },
    ],
    sections: [
      {
        id: "introduction",
        title: "Introduction",
        paragraphs: [
          "Nova Backups splits backup management into two focused components: Nova Backups Panel (the web control plane) and Nova Backups Agent (a standalone Go binary running on your target servers).",
          "You configure directory sources, glob exclusion rules, RAR encryption, schedules, and Google Drive destinations in the panel. The native agent polls for tasks every minute, builds encrypted archives locally, verifies SHA-256 checksums, and uploads directly to Google Drive.",
        ],
        items: [
          "Directory-only backups with glob exclusion rules",
          "Filename & content encryption via RAR",
          "Direct Google Drive OAuth upload pipeline",
          "Windows Service & Linux systemd support",
        ],
        images: [
          {
            src: "/demo/client-area-backup-schedules.webp",
            width: 1440,
            height: 900,
            alt: "Nova Backups Panel backup schedules workspace",
            caption: "Manage automated directory schedules, exclusions, and next-run estimates in one workspace.",
          },
        ],
        note: null,
      },
      {
        id: "architecture",
        title: "Architecture",
        paragraphs: [
          "The panel never accesses your target server filesystem directly. Instead, agents authenticate with hashed API tokens and claim queued tasks using lease-token locking.",
          "Every public identifier across URLs and APIs uses time-ordered UUID v7 UIDs while keeping internal numeric primary keys private.",
        ],
        items: [
          "Control Plane: Laravel 13, Inertia.js v3, Svelte 5, SQL Server",
          "Executor: Standalone Go binary (Windows .exe & Linux ELF)",
          "Task Locking: Lease-token claim & heartbeat every 60 seconds",
          "Auditability: Execution events, SHA-256 checksums, and audit logs",
        ],
        images: [],
        note: null,
      },
      {
        id: "prerequisites",
        title: "Prerequisites",
        paragraphs: [
          "End-users do not need Go, Node.js, or Docker on target machines. Only the RAR CLI is required so the agent can create encrypted .rar archives.",
        ],
        items: [
          "Windows: Install WinRAR (winget install RARLab.WinRAR)",
          "Linux (Ubuntu/Debian): sudo apt update && sudo apt install -y rar",
          "A Nova Backups Panel account with at least one connected agent",
        ],
        codes: [
          {
            label: "Install RAR CLI",
            code: "# Windows (PowerShell)\nwinget install RARLab.WinRAR\n\n# Ubuntu / Debian\nsudo apt update && sudo apt install -y rar",
          },
        ],
        images: [],
        note: "Make sure the rar executable is available on your system PATH before running the agent.",
      },
      {
        id: "install-agent",
        title: "Install Agent",
        paragraphs: [
          "Open Infrastructure -> Agents in Nova Backups Panel, create a new agent, and copy your API key from the Manage API Key dialog.",
          "Run the downloaded binary once with --api-key. It automatically copies the executable to the system service folder, writes .env, and registers the background service.",
        ],
        items: [
          "Windows path: C:\\Nova Backups\\Runner\\nova-backups.exe (added to PATH)",
          "Linux path: /usr/local/bin/nova-backups with /etc/nova-backups/.env",
          "Default PANEL_URL: https://nova-backups.novaardiansyah.id",
          "Override panel URL anytime with --panel-url=URL",
        ],
        codes: [
          {
            label: "Windows (Git Bash as Administrator)",
            code: "curl -fsSL https://nova-backups.novaardiansyah.id/install-windows.sh | sh",
          },
          {
            label: "Linux (One-line installer)",
            code: "curl -fsSL https://nova-backups.novaardiansyah.id/install-linux.sh | sh",
          },
          {
            label: "Windows (Manual .exe)",
            code: ".\\nova-backups-agent-windows-amd64.exe --api-key=YOUR_API_KEY",
          },
        ],
        images: [
          {
            src: "/demo/client-area-agents.webp",
            width: 1440,
            height: 900,
            alt: "Nova Backups Panel agents management view",
            caption: "Monitor online/offline status, host metadata, and rotate API keys from the Agents view.",
          },
        ],
        note: null,
      },
      {
        id: "service-cli",
        title: "Service & Logs CLI",
        paragraphs: [
          "After installation, restart your terminal so the updated PATH takes effect. You can then control the background service and inspect live logs from anywhere using nova-backups.",
        ],
        items: [
          "nova-backups status — Check Windows Service or systemd state",
          "nova-backups logs — Tail concise, non-technical execution logs",
          "nova-backups start / stop — Control the background runner",
          "nova-backups uninstall — Remove the registered background service",
        ],
        codes: [
          {
            label: "Manage background service",
            code: "nova-backups status\nnova-backups logs\nnova-backups start\nnova-backups stop\nnova-backups uninstall",
          },
        ],
        images: [],
        note: "Within 1 minute of starting, your agent status in the panel switches from offline to online.",
      },
      {
        id: "schedules",
        title: "Schedules & Exclusions",
        paragraphs: [
          "Each schedule defines one or more directory paths, glob exclusion patterns (such as node_modules/**, .git/**, or *.tmp), a filename prefix, and an interval from minutes to months.",
          "The agent archives directly from source directories into its working folder without duplicating source trees first.",
        ],
        items: [
          "Immutable schedule versioning for reproducible runs",
          "Glob exclusion patterns evaluated during filesystem scan",
          "Manual trigger support alongside automated cron intervals",
          "Real-time run history with completed, running, and failed badges",
        ],
        images: [
          {
            src: "/demo/client-area-backups.webp",
            width: 1440,
            height: 900,
            alt: "Nova Backups Panel execution history",
            caption: "Inspect scheduled and manual backup executions with timestamps and slide-over details.",
          },
        ],
        note: null,
      },
      {
        id: "google-drive",
        title: "Google Drive & Retention",
        paragraphs: [
          "Connect one or more Google Drive accounts via OAuth under Storage Accounts. OAuth access and refresh tokens are encrypted at rest inside SQL Server.",
          "Enable Keep Local Archive when you want finished .rar files retained on disk after upload; otherwise working files are cleaned up automatically after verification.",
        ],
        items: [
          "Multi-account Google Drive OAuth integration",
          "Configurable target folder ID per schedule destination",
          "Optional local archive retention in C:\\Nova Backups or /var/lib/nova-backups",
          "Direct Google Drive file links & SHA-256 checksums in Backup Files",
        ],
        images: [
          {
            src: "/demo/client-area-backup-storage.webp",
            width: 1440,
            height: 900,
            alt: "Nova Backups Panel Google Drive storage accounts",
            caption: "Connect and manage Google Drive OAuth accounts with encrypted credential storage.",
          },
        ],
        note: null,
      },
      {
        id: "security",
        title: "Encryption & Security",
        paragraphs: [
          "Every backup archive encrypts both file contents and file headers/names using your configured RAR encryption password, stored encrypted at rest in the panel.",
          "Agent API keys are hashed with SHA-256 for lookup and never logged in plaintext by the agent.",
        ],
        items: [
          "Password & 6-digit email OTP authentication",
          "RAR header + content encryption with SHA-256 verification",
          "Encrypted OAuth tokens & RAR passwords at rest",
          "Explicit confirmation modals before any destructive action",
        ],
        images: [],
        note: "Never share your agent API_KEY or RAR encryption password in plain-text logs or public repositories.",
      },
    ],
  },
  id: {
    eyebrow: "Dokumentasi",
    title: "Cara kerja Nova Backups.",
    description:
      "Ringkasan arsitektur, instalasi agent native, jadwal direktori, enkripsi RAR, dan integrasi upload ke Google Drive.",
    updatedLabel: "Diperbarui",
    updated: "Desember 2026",
    sidebarLabel: "Dokumentasi",
    onThisPage: "Di halaman ini",
    nextLabel: "Langkah berikutnya",
    nextTitle: "Siap memasang backup agent pertama Anda?",
    nextDescription:
      "Unduh binary siap pakai untuk Windows atau Linux, hubungkan API key Anda, dan kelola semua jadwal dari satu panel.",
    downloadsCta: "Unduh Agent",
    githubCta: "Lihat di GitHub",
    groups: [
      {
        title: "Ringkasan",
        items: [
          { id: "introduction", label: "Pengenalan" },
          { id: "architecture", label: "Arsitektur" },
        ],
      },
      {
        title: "Instalasi Agent",
        items: [
          { id: "prerequisites", label: "Prasyarat" },
          { id: "install-agent", label: "Pasang Agent" },
          { id: "service-cli", label: "CLI Layanan & Log" },
        ],
      },
      {
        title: "Panel & Penyimpanan",
        items: [
          { id: "schedules", label: "Jadwal & Pengecualian" },
          { id: "google-drive", label: "Google Drive & Retensi" },
          { id: "security", label: "Enkripsi & Keamanan" },
        ],
      },
    ],
    sections: [
      {
        id: "introduction",
        title: "Pengenalan",
        paragraphs: [
          "Nova Backups memisahkan pengelolaan backup menjadi dua komponen: Nova Backups Panel (control plane web) dan Nova Backups Agent (binary Go mandiri yang berjalan di server target Anda).",
          "Anda mengatur direktori sumber, aturan pengecualian glob, enkripsi RAR, jadwal, dan destinasi Google Drive di panel. Agent native mengambil tugas setiap menit, membuat arsip terenkripsi secara lokal, memverifikasi checksum SHA-256, dan mengunggah langsung ke Google Drive.",
        ],
        items: [
          "Backup khusus direktori dengan aturan pengecualian glob",
          "Enkripsi isi & nama file melalui RAR",
          "Pipeline upload langsung ke Google Drive via OAuth",
          "Mendukung Windows Service & Linux systemd",
        ],
        images: [
          {
            src: "/demo/client-area-backup-schedules.webp",
            width: 1440,
            height: 900,
            alt: "Workspace jadwal backup Nova Backups Panel",
            caption: "Kelola jadwal direktori otomatis, pengecualian, dan estimasi eksekusi berikutnya dalam satu workspace.",
          },
        ],
        note: null,
      },
      {
        id: "architecture",
        title: "Arsitektur",
        paragraphs: [
          "Panel tidak pernah mengakses filesystem server target secara langsung. Agent mengautentikasi diri dengan API token ter-hash dan mengklaim tugas menggunakan lease-token locking.",
          "Setiap identifier publik pada URL dan API menggunakan UUID v7 yang terurut waktu sambil menjaga primary key numerik tetap internal.",
        ],
        items: [
          "Control Plane: Laravel 13, Inertia.js v3, Svelte 5, SQL Server",
          "Executor: Binary Go mandiri (Windows .exe & Linux ELF)",
          "Penguncian Tugas: Klaim lease-token & heartbeat setiap 60 detik",
          "Auditabilitas: Event eksekusi, checksum SHA-256, dan audit log",
        ],
        images: [],
        note: null,
      },
      {
        id: "prerequisites",
        title: "Prasyarat",
        paragraphs: [
          "Pengguna tidak perlu memasang Go, Node.js, atau Docker di server target. Hanya CLI RAR yang dibutuhkan agar agent dapat membuat arsip .rar terenkripsi.",
        ],
        items: [
          "Windows: Pasang WinRAR (winget install RARLab.WinRAR)",
          "Linux (Ubuntu/Debian): sudo apt update && sudo apt install -y rar",
          "Akun Nova Backups Panel dengan minimal satu agent terdaftar",
        ],
        codes: [
          {
            label: "Pasang RAR CLI",
            code: "# Windows (PowerShell)\nwinget install RARLab.WinRAR\n\n# Ubuntu / Debian\nsudo apt update && sudo apt install -y rar",
          },
        ],
        images: [],
        note: "Pastikan executable rar sudah tersedia di PATH sistem sebelum menjalankan agent.",
      },
      {
        id: "install-agent",
        title: "Pasang Agent",
        paragraphs: [
          "Buka Infrastructure -> Agents di Nova Backups Panel, buat agent baru, lalu salin API key Anda dari dialog Manage API Key.",
          "Jalankan binary yang telah diunduh satu kali dengan flag --api-key. Binary akan menyalin dirinya ke folder layanan sistem, menulis .env, dan mendaftarkan layanan latar belakang.",
        ],
        items: [
          "Path Windows: C:\\Nova Backups\\Runner\\nova-backups.exe (otomatis masuk PATH)",
          "Path Linux: /usr/local/bin/nova-backups dengan /etc/nova-backups/.env",
          "PANEL_URL default: https://nova-backups.novaardiansyah.id",
          "Ubah URL panel kapan saja dengan --panel-url=URL",
        ],
        codes: [
          {
            label: "Windows (Git Bash sebagai Administrator)",
            code: "curl -fsSL https://nova-backups.novaardiansyah.id/install-windows.sh | sh",
          },
          {
            label: "Linux (Installer satu baris)",
            code: "curl -fsSL https://nova-backups.novaardiansyah.id/install-linux.sh | sh",
          },
          {
            label: "Windows (Manual .exe)",
            code: ".\\nova-backups-agent-windows-amd64.exe --api-key=YOUR_API_KEY",
          },
        ],
        images: [
          {
            src: "/demo/client-area-agents.webp",
            width: 1440,
            height: 900,
            alt: "Tampilan manajemen agent Nova Backups Panel",
            caption: "Pantau status online/offline, metadata host, dan rotasi API key dari menu Agents.",
          },
        ],
        note: null,
      },
      {
        id: "service-cli",
        title: "CLI Layanan & Log",
        paragraphs: [
          "Setelah instalasi selesai, buka ulang terminal agar perubahan PATH terbaca. Anda dapat mengelola layanan latar belakang dan memantau log dari mana saja menggunakan perintah nova-backups.",
        ],
        items: [
          "nova-backups status — Cek status Windows Service atau systemd",
          "nova-backups logs — Pantau log eksekusi yang ringkas dan jelas",
          "nova-backups start / stop — Jalankan atau hentikan runner latar belakang",
          "nova-backups uninstall — Hapus layanan latar belakang terdaftar",
        ],
        codes: [
          {
            label: "Kelola layanan latar belakang",
            code: "nova-backups status\nnova-backups logs\nnova-backups start\nnova-backups stop\nnova-backups uninstall",
          },
        ],
        images: [],
        note: "Dalam waktu 1 menit setelah berjalan, status agent di panel akan berubah dari offline menjadi online.",
      },
      {
        id: "schedules",
        title: "Jadwal & Pengecualian",
        paragraphs: [
          "Setiap jadwal menentukan satu atau lebih path direktori, pola pengecualian glob (seperti node_modules/**, .git/**, atau *.tmp), awalan nama file, dan interval dari menit hingga bulan.",
          "Agent mengarsipkan langsung dari direktori sumber ke folder kerja sementara tanpa menggandakan folder sumber terlebih dahulu.",
        ],
        items: [
          "Versioning jadwal immutable untuk eksekusi yang konsisten",
          "Evaluasi pola pengecualian glob saat pemindaian direktori",
          "Dukungan eksekusi manual selain jadwal otomatis",
          "Riwayat eksekusi real-time dengan badge completed, running, dan failed",
        ],
        images: [
          {
            src: "/demo/client-area-backups.webp",
            width: 1440,
            height: 900,
            alt: "Riwayat eksekusi Nova Backups Panel",
            caption: "Tinjau eksekusi backup terjadwal dan manual lengkap dengan stempel waktu dan detail.",
          },
        ],
        note: null,
      },
      {
        id: "google-drive",
        title: "Google Drive & Retensi",
        paragraphs: [
          "Hubungkan satu atau lebih akun Google Drive melalui OAuth di menu Storage Accounts. Access token dan refresh token OAuth disimpan terenkripsi di SQL Server.",
          "Aktifkan Keep Local Archive jika Anda ingin file .rar tetap disimpan di disk setelah upload selesai; jika tidak, file kerja dibersihkan otomatis setelah verifikasi.",
        ],
        items: [
          "Integrasi OAuth Google Drive multi-akun",
          "Konfigurasi folder tujuan per destinasi jadwal",
          "Opsi retensi arsip lokal di C:\\Nova Backups atau /var/lib/nova-backups",
          "Tautan langsung file Google Drive & checksum SHA-256 di Backup Files",
        ],
        images: [
          {
            src: "/demo/client-area-backup-storage.webp",
            width: 1440,
            height: 900,
            alt: "Akun penyimpanan Google Drive Nova Backups Panel",
            caption: "Hubungkan dan kelola akun OAuth Google Drive dengan penyimpanan kredensial terenkripsi.",
          },
        ],
        note: null,
      },
      {
        id: "security",
        title: "Enkripsi & Keamanan",
        paragraphs: [
          "Setiap arsip backup mengenkripsi isi file sekaligus nama file menggunakan password enkripsi RAR yang tersimpan terenkripsi di panel.",
          "API key agent di-hash menggunakan SHA-256 untuk verifikasi dan tidak pernah dicatat dalam log sebagai plaintext.",
        ],
        items: [
          "Autentikasi password & OTP email 6 digit",
          "Enkripsi header + isi RAR dengan verifikasi SHA-256",
          "Token OAuth & password RAR terenkripsi saat disimpan",
          "Konfirmasi eksplisit sebelum menjalankan aksi hapus",
        ],
        images: [],
        note: "Jangan pernah membagikan API_KEY agent atau password enkripsi RAR di log plaintext maupun repositori publik.",
      },
    ],
  },
};
