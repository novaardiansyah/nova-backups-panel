import type { LocalePreference } from "./theme.js";

export const links = {
  github: "https://github.com/novaardiansyah/nova-backups-panel",
  releases: "https://github.com/novaardiansyah/nova-backups-panel/releases",
  downloadsPage: "/downloads",
  docs: "/docs",
  changelog: "/changelog",
  website: "https://novaardiansyah.id",
  downloads: {
    windows: "https://files.novaardiansyah.id/release/nova-backups/v1.2.0/nova-backups-agent-windows-amd64.exe",
    linuxAmd64: "https://files.novaardiansyah.id/release/nova-backups/v1.2.0/nova-backups-agent-linux-amd64",
    linuxArm64: "https://files.novaardiansyah.id/release/nova-backups/v1.2.0/nova-backups-agent-linux-arm64",
  },
} as const;

export type DownloadPlatform = keyof typeof links.downloads;

export interface LandingFaqItem {
  uid: string;
  question: Record<LocalePreference, string>;
  answer: Record<LocalePreference, string>;
}

export interface LandingContent {
  nav: {
    showcase: string;
    workflow: string;
    capabilities: string;
    architecture: string;
    faq: string;
    downloads: string;
    documentation: string;
    changelog: string;
    signIn: string;
    getStarted: string;
    clientArea: string;
    language: string;
  };
  hero: {
    titleLead: string;
    titleAccent: string;
    description: string;
    primaryCta: string;
    primaryAuthCta: string;
    secondaryCta: string;
    platforms: string;
    stats: { value: string; label: string }[];
  };
  showcase: {
    eyebrow: string;
    title: string;
    description: string;
    items: {
      title: string;
      label: string;
      image: string;
      alt: string;
      description: string;
      bullets: string[];
    }[];
  };
  workflow: {
    eyebrow: string;
    title: string;
    description: string;
    quote: string;
    quoteSource: string;
    steps: { number: string; title: string; description: string }[];
  };
  capabilities: {
    eyebrow: string;
    title: string;
    description: string;
    patternTitle: string;
    patternDescription: string;
    patternFootnote: string;
    cloudTitle: string;
    cloudDescription: string;
    logsTitle: string;
    logsDescription: string;
    prefsTitle: string;
    prefsDescription: string;
  };
  architecture: {
    eyebrow: string;
    title: string;
    description: string;
    stats: { value: string; label: string }[];
    layers: { label: string; detail: string }[];
  };
  security: {
    eyebrow: string;
    title: string;
    description: string;
    badges: string[];
    items: { title: string; description: string }[];
  };
  faq: {
    eyebrow: string;
    title: string;
    description: string;
  };
  cta: {
    eyebrow: string;
    title: string;
    description: string;
    primaryCta: string;
    primaryAuthCta: string;
    secondaryCta: string;
  };
  download: {
    eyebrow: string;
    title: string;
    description: string;
    version: string;
    releaseNotes: string;
    packagesTitle: string;
    platforms: {
      id: DownloadPlatform;
      name: string;
      detail: string;
      format: string;
    }[];
    quickInstallTitle: string;
    quickInstallDescription: string;
    windowsStepLabel: string;
    windowsCommand: string;
    linuxStepLabel: string;
    linuxCommand: string;
    copyCommand: string;
    copiedCommand: string;
    prerequisitesNote: string;
    releasesLabel: string;
    documentationCta: string;
  };
  footer: {
    description: string;
    productTitle: string;
    workspaceTitle: string;
    legalTitle: string;
    terms: string;
    privacy: string;
    copyright: string;
    license: string;
  };
}

export const landingContent: Record<LocalePreference, LandingContent> = {
  en: {
    nav: {
      showcase: "Showcase",
      workflow: "Workflow",
      capabilities: "Capabilities",
      architecture: "Architecture",
      faq: "FAQ",
      downloads: "Download",
      documentation: "Documentation",
      changelog: "Changelog",
      signIn: "Sign in",
      getStarted: "Get started",
      clientArea: "Client Area",
      language: "Language",
    },
    hero: {
      titleLead: "Automate every backup.",
      titleAccent: "Control it from one panel.",
      description:
        "Configure directory backup schedules, exclusion rules, and Google Drive connections in one calm workspace, ready for your Backup Agent to archive and upload directly to Google Drive.",
      primaryCta: "Get started",
      primaryAuthCta: "Open Client Area",
      secondaryCta: "Sign in to panel",
      platforms: "Directory Backups · Encrypted RAR · Google Drive · Native Agent",
      stats: [
        { value: "Files & DB", label: "Supported Backup Targets" },
        { value: "Google Drive", label: "Cloud Upload Destination" },
        { value: "UUID v7", label: "Public URL Identifiers" },
        { value: "EN & ID", label: "Bilingual & Theme Modes" },
      ],
    },
    showcase: {
      eyebrow: "Workspace Tour",
      title: "Every backup setting in one structured panel.",
      description:
        "Switch between schedules, execution logs, storage destinations, and provider templates without losing context.",
      items: [
        {
          title: "Backup Schedules",
          label: "Automated directory schedules",
          image: "/demo/client-area-backup-schedules.webp",
          alt: "Nova Backups Panel Backup Schedules view",
          description:
            "Configure recurring directory backup jobs with glob exclusion filters, custom filename patterns, next-run estimates, and Google Drive destinations.",
          bullets: [
            "Directory-only backups with glob exclusion rules",
            "Nearest upcoming Next Backup estimate",
            "Slide-over Detail view with one-click UID copy",
          ],
        },
        {
          title: "Execution History",
          label: "Recorded runs, sizes & statuses",
          image: "/demo/client-area-backups.webp",
          alt: "Nova Backups Panel Backup Runs view",
          description:
            "Track every backup run executed by your agent with clear status indicators, archive file sizes, timestamps, and cancellation actions.",
          bullets: [
            "Color-coded status & trigger type badges",
            "Archive size & execution timestamp tracking",
            "Slide-over logs & safe confirmation dialogs",
          ],
        },
        {
          title: "Backup Files",
          label: "Encrypted RAR artifacts & drive links",
          image: "/demo/client-area-backup-files.webp",
          alt: "Nova Backups Panel Backup Files view",
          description:
            "Inspect completed encrypted RAR archives with SHA-256 checksums, local retention status, and direct Google Drive file links.",
          bullets: [
            "Direct Google Drive upload links",
            "SHA-256 integrity checksum tracking",
            "Local retention & Working cleanup status",
          ],
        },
        {
          title: "Backup Agents",
          label: "Native Windows & Linux executors",
          image: "/demo/client-area-agents.webp",
          alt: "Nova Backups Panel Agents view",
          description:
            "Monitor connected native agents with live online/offline status, host metadata, and the Manage API Key modal.",
          bullets: [
            "Revealable & copyable API Key modal",
            "Custom key expiration & one-click rotation",
            "Live hostname, version & heartbeat tracking",
          ],
        },
        {
          title: "Storage Accounts",
          label: "Google Drive OAuth connections",
          image: "/demo/client-area-backup-storage.webp",
          alt: "Nova Backups Panel Google Drive Storage Accounts view",
          description:
            "Connect Google Drive accounts via OAuth and manage target folder destinations with encrypted credential storage.",
          bullets: [
            "Dedicated Google Drive OAuth integration",
            "Encrypted token storage at rest",
            "Multi-account destination support",
          ],
        },
        {
          title: "Preferences & Encryption",
          label: "Themes, locale & RAR encryption",
          image: "/demo/client-area-preference.webp",
          alt: "Nova Backups Panel Account Settings view",
          description:
            "Tailor the control plane with Light, Dark, and System themes, English and Indonesian localization, and RAR archive encryption settings.",
          bullets: [
            "Database-persisted theme & locale preference",
            "Encrypted RAR content & filename settings",
            "Instant header theme toggle synchronization",
          ],
        },
      ],
    },
    workflow: {
      eyebrow: "Agent-Ready Workflow",
      title: "Prepared in the panel. Executed by your agent.",
      description:
        "Separate scheduling and credential management from the worker runtime so servers stay predictable and easy to audit.",
      quote:
        "Define your backup rules once, and let the agent archive, prune, and upload to Google Drive automatically.",
      quoteSource: "Control Plane Architecture",
      steps: [
        {
          number: "01",
          title: "Connect Google Drive",
          description:
            "Link your Google Drive accounts via OAuth with encrypted token storage ready for backup uploads.",
        },
        {
          number: "02",
          title: "Configure Storage Destinations",
          description:
            "Bind your Google Drive accounts into active backup destinations with target folder IDs ready for your agent.",
        },
        {
          number: "03",
          title: "Schedule Directory Backups",
          description:
            "Set backup intervals, exclusion rules, filename patterns, and source directories with full slide-over detail inspection.",
        },
        {
          number: "04",
          title: "Agent Executes & Uploads to Google Drive",
          description:
            "Your companion Backup Agent reads the configured schedules, creates compressed archives, prunes old runs, and syncs to Google Drive.",
        },
      ],
    },
    capabilities: {
      eyebrow: "Capabilities",
      title: "Built for clarity, retention control, and cloud sync.",
      description:
        "Every panel shares consistent context menus, URL-persistent state, and structured metadata ready for agent execution.",
      patternTitle: "Schedule Patterns & Retention",
      patternDescription:
        "Configure dynamic filename patterns, interval units from minutes to months, include/exclude rules, and max backup counts per schedule.",
      patternFootnote: "Directories · Encrypted RAR",
      cloudTitle: "Google Drive Sync Pipeline",
      cloudDescription:
        "Route encrypted archives to local retention paths and Google Drive folders.",
      logsTitle: "Execution Logs & Status Badges",
      logsDescription:
        "Inspect backup runs with consistent status and type badges, file sizes, schedule associations, and safe delete confirmations.",
      prefsTitle: "Themes & Localization",
      prefsDescription:
        "Database-persisted Light, Dark, and System themes with instant English and Indonesian language switching.",
    },
    architecture: {
      eyebrow: "Architecture",
      title: "A clean control plane built on Laravel & Svelte 5.",
      description:
        "Server-driven Inertia.js v3 routing meets reactive Svelte 5 runes, UUID v7 record identifiers, and URL-synchronized navigation.",
      stats: [
        { value: "Laravel 13", label: "Backend & Auth Control Plane" },
        { value: "Svelte 5", label: "Reactive Runes UI" },
        { value: "UUID v7", label: "Time-Ordered Public UIDs" },
        { value: "URL State", label: "Refresh-Safe Tabs & Dialogs" },
      ],
      layers: [
        { label: "Web Control Plane", detail: "Laravel 13 + Inertia.js v3 + Svelte 5 UI" },
        { label: "Schedule & Storage Registry", detail: "UUID v7 identifiers + structured JSON keys" },
        { label: "Backup Agent Runner", detail: "Archives directories to encrypted RAR on schedule" },
        { label: "Cloud & Local Targets", detail: "Google Drive & local retention" },
      ],
    },
    security: {
      eyebrow: "Security & Safety",
      title: "Designed to prevent accidental changes.",
      description:
        "From OTP-verified accounts to read-only schedule inspection and explicit delete confirmations, every action is deliberate.",
      badges: ["OTP Sign-In", "Verified Accounts", "UUID v7 UIDs", "Safe Confirmations"],
      items: [
        {
          title: "Password & OTP Authentication",
          description:
            "Sign in with your password or a 6-digit email OTP, backed by verified email checks and rate-limited resend protection.",
        },
        {
          title: "UUID v7 Public Identifiers",
          description:
            "Every table generates a time-ordered UUID v7 uid for URLs and UI actions while keeping numeric primary keys internal.",
        },
        {
          title: "Read-Only Schedule Inspection",
          description:
            "Review complete schedule configurations in a dedicated Detail modal with one-click UID copy to prevent accidental edits.",
        },
        {
          title: "Explicit Destructive Safeguards",
          description:
            "Delete actions across providers, storages, schedules, and backups require explicit confirmation modals before execution.",
        },
      ],
    },
    faq: {
      eyebrow: "FAQ",
      title: "Common questions",
      description: "How Nova Backups Panel prepares schedules and storage targets for your Backup Agent.",
    },
    cta: {
      eyebrow: "Get Started",
      title: "Ready to organize your backup schedules?",
      description:
        "Connect your Google Drive accounts, configure folder destinations, and keep every backup run visible.",
      primaryCta: "Create an account",
      primaryAuthCta: "Go to Client Area",
      secondaryCta: "Sign in",
    },
    download: {
      eyebrow: "Nova Backups Agent",
      title: "Download the native backup agent.",
      description:
        "Pre-built standalone binaries for Windows and Linux. No Go toolchain or Docker required — download once, supply your API key, and install as a background service.",
      version: "Agent v1.2.0",
      releaseNotes: "Release notes",
      packagesTitle: "Available binaries",
      platforms: [
        {
          id: "windows",
          name: "Windows (x64)",
          detail: "Windows 10 / 11 / Server · Runs as Windows Service",
          format: ".EXE",
        },
        {
          id: "linuxAmd64",
          name: "Linux (x86_64)",
          detail: "Ubuntu, Debian, RHEL, Alpine · Runs via systemd",
          format: "ELF amd64",
        },
        {
          id: "linuxArm64",
          name: "Linux (ARM64)",
          detail: "ARM64 servers & VPS · Runs via systemd",
          format: "ELF arm64",
        },
      ],
      quickInstallTitle: "Quick service setup",
      quickInstallDescription:
        "Create an agent in Infrastructure -> Agents inside the panel, reveal your API key, and run the binary once to register and start the background service.",
      windowsStepLabel: "Windows (PowerShell as Administrator)",
      windowsCommand: ".\\nova-backups-agent-windows-amd64.exe --api-key=YOUR_API_KEY",
      linuxStepLabel: "Linux (sudo)",
      linuxCommand: "chmod +x nova-backups-agent-linux-amd64 && sudo ./nova-backups-agent-linux-amd64 --api-key=YOUR_API_KEY",
      copyCommand: "Copy",
      copiedCommand: "Copied",
      prerequisitesNote:
        "Requires WinRAR (Windows) or the rar CLI package (Linux) installed on the target host for encrypted RAR archive creation.",
      releasesLabel: "View GitHub Releases",
      documentationCta: "Read Setup Docs",
    },
    footer: {
      description:
        "Centralized backup schedule and cloud storage control plane for automated directory backups.",
      productTitle: "Product",
      workspaceTitle: "Workspace",
      legalTitle: "Legal & Connect",
      terms: "Terms of Service",
      privacy: "Privacy Policy",
      copyright: "© 2026 Nova Backups Panel. All rights reserved.",
      license: "MIT License",
    },
  },
  id: {
    nav: {
      showcase: "Tampilan",
      workflow: "Alur Kerja",
      capabilities: "Kemampuan",
      architecture: "Arsitektur",
      faq: "FAQ",
      downloads: "Download",
      documentation: "Dokumentasi",
      changelog: "Changelog",
      signIn: "Masuk",
      getStarted: "Mulai",
      clientArea: "Client Area",
      language: "Bahasa",
    },
    hero: {
      titleLead: "Otomatiskan setiap backup.",
      titleAccent: "Kelola dari satu panel.",
      description:
        "Atur jadwal backup direktori, aturan pengecualian, serta koneksi Google Drive dalam satu workspace yang rapi, siap diarsipkan oleh Backup Agent dan diunggah langsung ke Google Drive.",
      primaryCta: "Mulai sekarang",
      primaryAuthCta: "Buka Client Area",
      secondaryCta: "Masuk ke panel",
      platforms: "Backup Direktori · RAR Terenkripsi · Google Drive · Agent Native",
      stats: [
        { value: "File & DB", label: "Target Backup Didukung" },
        { value: "Google Drive", label: "Destinasi Upload Cloud" },
        { value: "UUID v7", label: "Identifier URL Publik" },
        { value: "EN & ID", label: "Mode Bahasa & Tema" },
      ],
    },
    showcase: {
      eyebrow: "Tur Workspace",
      title: "Semua pengaturan backup dalam satu panel terstruktur.",
      description:
        "Berpindah antar jadwal, riwayat eksekusi, destinasi penyimpanan, dan template provider tanpa kehilangan konteks.",
      items: [
        {
          title: "Jadwal Backup",
          label: "Jadwal otomatis direktori",
          image: "/demo/client-area-backup-schedules.webp",
          alt: "Tampilan Jadwal Backup Nova Backups Panel",
          description:
            "Atur backup direktori berkala dengan filter glob exclude, pola nama file kustom, perkiraan backup berikutnya, dan destinasi Google Drive.",
          bullets: [
            "Backup khusus direktori dengan aturan glob exclude",
            "Perkiraan waktu Backup Berikutnya terdekat",
            "Dialog Detail slide-over dengan salin UID sekali klik",
          ],
        },
        {
          title: "Riwayat Eksekusi",
          label: "Catatan eksekusi, ukuran & status",
          image: "/demo/client-area-backups.webp",
          alt: "Tampilan Riwayat Backup Nova Backups Panel",
          description:
            "Pantau setiap eksekusi backup dari agent Anda dengan indikator status yang jelas, ukuran arsip, waktu eksekusi, dan aksi pembatalan.",
          bullets: [
            "Badge status & tipe pemicu berwarna",
            "Pelacakan ukuran arsip & waktu eksekusi",
            "Detail log slide-over & dialog konfirmasi aman",
          ],
        },
        {
          title: "Berkas Backup",
          label: "Arsip RAR terenkripsi & tautan Drive",
          image: "/demo/client-area-backup-files.webp",
          alt: "Tampilan Berkas Backup Nova Backups Panel",
          description:
            "Periksa arsip RAR terenkripsi yang selesai dibuat beserta checksum SHA-256, status penyimpanan lokal, dan tautan Google Drive.",
          bullets: [
            "Tautan langsung file di Google Drive",
            "Pelacakan checksum integritas SHA-256",
            "Status retensi lokal & pembersihan Working",
          ],
        },
        {
          title: "Backup Agents",
          label: "Eksekutor native Windows & Linux",
          image: "/demo/client-area-agents.webp",
          alt: "Tampilan Agents Nova Backups Panel",
          description:
            "Pantau agent native yang terhubung dengan status online/offline, metadata host, dan modal Kelola API Key.",
          bullets: [
            "Modal API Key dengan fitur lihat ulang & salin",
            "Atur kedaluwarsa & rotasi key sekali klik",
            "Pelacakan hostname, versi & heartbeat langsung",
          ],
        },
        {
          title: "Akun Penyimpanan",
          label: "Koneksi OAuth Google Drive",
          image: "/demo/client-area-backup-storage.webp",
          alt: "Tampilan Akun Penyimpanan Google Drive Nova Backups Panel",
          description:
            "Hubungkan akun Google Drive melalui OAuth dan kelola folder tujuan penyimpanan dengan kredensial terenkripsi.",
          bullets: [
            "Integrasi OAuth khusus Google Drive",
            "Penyimpanan token terenkripsi",
            "Dukungan multi-akun destinasi",
          ],
        },
        {
          title: "Preferensi & Enkripsi",
          label: "Tema, bahasa & enkripsi RAR",
          image: "/demo/client-area-preference.webp",
          alt: "Tampilan Pengaturan Akun Nova Backups Panel",
          description:
            "Sesuaikan panel dengan tema Terang, Gelap, dan Sistem, dukungan bahasa Inggris dan Indonesia, serta pengaturan enkripsi arsip RAR.",
          bullets: [
            "Preferensi tema & bahasa tersimpan di database",
            "Pengaturan enkripsi isi & nama file RAR",
            "Sinkronisasi instan dari tombol tema di header",
          ],
        },
      ],
    },
    workflow: {
      eyebrow: "Alur Kerja Agent",
      title: "Disiapkan di panel. Dijalankan oleh agent Anda.",
      description:
        "Pisahkan penjadwalan dan manajemen kredensial dari runtime worker agar server tetap terprediksi dan mudah diaudit.",
      quote:
        "Atur aturan backup sekali, dan biarkan agent mengarsipkan, memangkas retensi, serta mengunggah ke Google Drive secara otomatis.",
      quoteSource: "Arsitektur Control Plane",
      steps: [
        {
          number: "01",
          title: "Hubungkan Google Drive",
          description:
            "Tautkan akun Google Drive Anda melalui OAuth dengan penyimpanan token terenkripsi untuk unggahan backup.",
        },
        {
          number: "02",
          title: "Konfigurasi Destinasi Penyimpanan",
          description:
            "Hubungkan akun Google Drive menjadi target penyimpanan aktif dengan ID folder tujuan untuk agent.",
        },
        {
          number: "03",
          title: "Jadwalkan Backup Direktori",
          description:
            "Tentukan interval backup, aturan pengecualian, pola nama file, dan direktori sumber dengan inspeksi detail slide-over.",
        },
        {
          number: "04",
          title: "Agent Menjalankan & Mengunggah ke Google Drive",
          description:
            "Backup Agent membaca jadwal yang tersimpan, membuat arsip terkompresi, memangkas arsip lama, dan menyinkronkan ke Google Drive.",
        },
      ],
    },
    capabilities: {
      eyebrow: "Kemampuan",
      title: "Dirancang untuk kejelasan, kontrol retensi, dan sinkronisasi cloud.",
      description:
        "Setiap panel memiliki menu kontekstual yang konsisten, state URL persisten, dan metadata terstruktur untuk eksekusi agent.",
      patternTitle: "Pola Jadwal & Retensi",
      patternDescription:
        "Atur pola nama file dinamis, satuan interval dari menit hingga bulan, aturan include/exclude, dan jumlah maksimum arsip per jadwal.",
      patternFootnote: "Direktori · RAR Terenkripsi",
      cloudTitle: "Alur Sinkronisasi Google Drive",
      cloudDescription:
        "Arahkan arsip terenkripsi ke path retensi lokal dan folder Google Drive.",
      logsTitle: "Log Eksekusi & Badge Status",
      logsDescription:
        "Periksa riwayat backup dengan badge status dan tipe yang konsisten, ukuran file, relasi jadwal, dan konfirmasi hapus yang aman.",
      prefsTitle: "Tema & Bahasa",
      prefsDescription:
        "Tema Terang, Gelap, dan Sistem yang tersimpan di database dengan pergantian bahasa Inggris dan Indonesia secara instan.",
    },
    architecture: {
      eyebrow: "Arsitektur",
      title: "Control plane yang bersih di atas Laravel & Svelte 5.",
      description:
        "Routing Inertia.js v3 berbasis server berpadu dengan Svelte 5 runes yang reaktif, identifier UUID v7, dan navigasi tersinkronisasi URL.",
      stats: [
        { value: "Laravel 13", label: "Backend & Control Plane Auth" },
        { value: "Svelte 5", label: "UI Reaktif dengan Runes" },
        { value: "UUID v7", label: "UID Publik Terurut Waktu" },
        { value: "State URL", label: "Tab & Dialog Tahan Refresh" },
      ],
      layers: [
        { label: "Web Control Plane", detail: "Laravel 13 + Inertia.js v3 + UI Svelte 5" },
        { label: "Registri Jadwal & Storage", detail: "Identifier UUID v7 + key JSON terstruktur" },
        { label: "Backup Agent Runner", detail: "Mengarsipkan direktori ke RAR terenkripsi sesuai jadwal" },
        { label: "Target Cloud & Lokal", detail: "Google Drive & retensi lokal" },
      ],
    },
    security: {
      eyebrow: "Keamanan & Keselamatan",
      title: "Dirancang untuk mencegah perubahan tidak sengaja.",
      description:
        "Mulai dari akun terverifikasi OTP hingga inspeksi jadwal read-only dan konfirmasi hapus eksplisit.",
      badges: ["Login OTP", "Akun Terverifikasi", "UID UUID v7", "Konfirmasi Aman"],
      items: [
        {
          title: "Autentikasi Password & OTP",
          description:
            "Masuk menggunakan password atau kode OTP email 6 digit dengan verifikasi email dan pembatasan kirim ulang.",
        },
        {
          title: "Identifier Publik UUID v7",
          description:
            "Setiap tabel menghasilkan uid UUID v7 terurut waktu untuk URL dan aksi UI sambil menjaga primary key numerik tetap internal.",
        },
        {
          title: "Inspeksi Jadwal Read-Only",
          description:
            "Tinjau konfigurasi jadwal lengkap di dialog Detail khusus dengan salin UID sekali klik agar terhindar dari salah edit.",
        },
        {
          title: "Pengaman Aksi Hapus Eksplisit",
          description:
            "Penghapusan pada provider, storage, jadwal, dan backup memerlukan konfirmasi eksplisit sebelum dijalankan.",
        },
      ],
    },
    faq: {
      eyebrow: "FAQ",
      title: "Pertanyaan umum",
      description: "Bagaimana Nova Backups Panel menyiapkan jadwal dan target penyimpanan untuk Backup Agent Anda.",
    },
    cta: {
      eyebrow: "Mulai",
      title: "Siap merapikan jadwal backup Anda?",
      description:
        "Hubungkan akun Google Drive Anda, atur folder tujuan, dan pantau setiap eksekusi backup.",
      primaryCta: "Buat akun",
      primaryAuthCta: "Buka Client Area",
      secondaryCta: "Masuk",
    },
    download: {
      eyebrow: "Nova Backups Agent",
      title: "Unduh backup agent native.",
      description:
        "Binary siap pakai untuk Windows dan Linux. Tanpa perlu Go atau Docker — unduh sekali, masukkan API key Anda, lalu pasang sebagai layanan latar belakang.",
      version: "Agent v1.2.0",
      releaseNotes: "Catatan rilis",
      packagesTitle: "Binary yang tersedia",
      platforms: [
        {
          id: "windows",
          name: "Windows (x64)",
          detail: "Windows 10 / 11 / Server · Berjalan sebagai Windows Service",
          format: ".EXE",
        },
        {
          id: "linuxAmd64",
          name: "Linux (x86_64)",
          detail: "Ubuntu, Debian, RHEL, Alpine · Berjalan melalui systemd",
          format: "ELF amd64",
        },
        {
          id: "linuxArm64",
          name: "Linux (ARM64)",
          detail: "Server & VPS ARM64 · Berjalan melalui systemd",
          format: "ELF arm64",
        },
      ],
      quickInstallTitle: "Instalasi layanan cepat",
      quickInstallDescription:
        "Buat agent di menu Infrastructure -> Agents pada panel, salin API key Anda, lalu jalankan binary satu kali untuk mendaftarkan dan memulai layanan latar belakang.",
      windowsStepLabel: "Windows (PowerShell sebagai Administrator)",
      windowsCommand: ".\\nova-backups-agent-windows-amd64.exe --api-key=YOUR_API_KEY",
      linuxStepLabel: "Linux (sudo)",
      linuxCommand: "chmod +x nova-backups-agent-linux-amd64 && sudo ./nova-backups-agent-linux-amd64 --api-key=YOUR_API_KEY",
      copyCommand: "Salin",
      copiedCommand: "Tersalin",
      prerequisitesNote:
        "Membutuhkan WinRAR (Windows) atau paket CLI rar (Linux) pada host target untuk pembuatan arsip RAR terenkripsi.",
      releasesLabel: "Lihat GitHub Releases",
      documentationCta: "Baca Dokumentasi",
    },
    footer: {
      description:
        "Control plane terpusat untuk jadwal backup otomatis direktori serta penyimpanan cloud.",
      productTitle: "Produk",
      workspaceTitle: "Workspace",
      legalTitle: "Legal & Tautan",
      terms: "Syarat & Ketentuan",
      privacy: "Kebijakan Privasi",
      copyright: "© 2026 Nova Backups Panel. Seluruh hak cipta dilindungi.",
      license: "Lisensi MIT",
    },
  },
};
