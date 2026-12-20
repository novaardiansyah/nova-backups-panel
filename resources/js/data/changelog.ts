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
    downloadsCta: "Download v1.0.0",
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
    downloadsCta: "Unduh v1.0.0",
    latest: "Terbaru",
    highlights: "Sorotan Rilis",
    releaseLink: "Lihat rilis di GitHub",
    downloadsTitle: "Siap menjalankan Nova Backups Agent?",
  },
};

export const changelogReleases: Record<LocalePreference, ChangelogRelease[]> = {
  en: [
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
