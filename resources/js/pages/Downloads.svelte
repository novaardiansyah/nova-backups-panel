<script lang="ts">
  import { onMount } from "svelte";
  import { Link } from "@inertiajs/svelte";
  import Footer from "@/components/Footer.svelte";
  import Header from "@/components/Header.svelte";
  import SeoHead from "@/components/SeoHead.svelte";
  import { landingContent, links, type DownloadPlatform } from "@/lib/landing.js";
  import { applyTheme, type LocalePreference, type ThemePreference } from "@/lib/theme.js";

  interface Props {
    isAuthenticated?: boolean;
    userLocale?: LocalePreference;
  }

  let { isAuthenticated = false, userLocale = "en" }: Props = $props();

  let lang = $state<LocalePreference>("en");
  const content = $derived(landingContent[lang]);
  let copiedTarget = $state<"windows" | "linux" | null>(null);
  let copyTimer: ReturnType<typeof setTimeout> | null = null;

  async function copyCommand(target: "windows" | "linux", value: string): Promise<void> {
    try {
      await navigator.clipboard.writeText(value);
      copiedTarget = target;
      if (copyTimer !== null) {
        clearTimeout(copyTimer);
      }
      copyTimer = setTimeout(() => {
        copiedTarget = null;
      }, 2000);
    } catch {
    }
  }

  onMount(() => {
    try {
      const savedTheme = localStorage.getItem("nova-theme") as ThemePreference | null;
      if (savedTheme === "light" || savedTheme === "dark" || savedTheme === "system") {
        applyTheme(savedTheme);
      }
      const savedLocale = localStorage.getItem("nova-locale") as LocalePreference | null;
      if (savedLocale === "en" || savedLocale === "id") {
        lang = savedLocale;
      } else if (userLocale === "en" || userLocale === "id") {
        lang = userLocale;
      }
    } catch {
    }
  });

  function isWindows(id: DownloadPlatform): boolean {
    return id === "windows";
  }

  const pageTitle = $derived(`Download Agent - Nova Backups`);
  const structuredData = $derived([
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      name: "Nova Backups Agent",
      softwareVersion: "1.2.0",
      applicationCategory: "UtilitiesApplication",
      operatingSystem: "Windows, Linux",
      description: content.download.description,
    },
  ]);
</script>

<SeoHead
  title={pageTitle}
  description={content.download.description}
  locale={lang}
  jsonLd={structuredData}
/>

<div class="relative flex min-h-screen flex-col overflow-x-clip bg-page text-ink">
  <Header bind:lang {isAuthenticated} activePath="/downloads" />

  <main class="flex-1">
    <section class="relative border-b border-line">
      <div class="pointer-events-none absolute inset-x-0 top-0 h-[520px] overflow-hidden" aria-hidden="true">
        <div class="hero-halo absolute inset-0"></div>
        <div class="grid-lines mask-fade-b absolute inset-0 opacity-30"></div>
      </div>

      <div class="relative mx-auto w-full max-w-7xl px-5 py-14 text-center sm:px-6 sm:py-22 lg:px-8">
        <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-accent">
          {content.download.eyebrow}
        </p>
        <h1 class="mt-4 text-balance text-[2rem] font-semibold leading-[1.08] tracking-[-0.04em] text-ink sm:text-5xl lg:text-[3.5rem]">
          {content.download.title}
        </h1>
        <p class="mx-auto mt-5 max-w-2xl text-sm leading-6 text-muted sm:text-base sm:leading-7">
          {content.download.description}
        </p>

        <div class="mt-7 flex flex-wrap items-center justify-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-3 py-1 text-xs text-muted">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3 text-accent" aria-hidden="true">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
            {content.download.version}
          </span>
          <Link
            href={links.changelog}
            class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-3 py-1 text-xs text-muted transition-colors hover:text-ink"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3 text-accent" aria-hidden="true">
              <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
              <path d="M3 3v5h5"/>
              <path d="M12 7v5l4 2"/>
            </svg>
            {content.download.releaseNotes}
          </Link>
        </div>
      </div>
    </section>

    <section class="py-12 sm:py-20">
      <div class="mx-auto w-full max-w-7xl px-5 sm:px-6 lg:px-8">
        <h2 class="text-lg font-semibold tracking-tight text-ink sm:text-xl">
          {content.download.packagesTitle}
        </h2>

        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
          {#each content.download.platforms as platform}
            <a
              href={links.downloads[platform.id]}
              target="_blank"
              rel="noreferrer"
              class="group flex items-center gap-4 rounded-xl border border-line bg-surface p-4 transition-colors hover:border-line-strong hover:bg-surface-muted sm:p-5"
            >
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-line bg-page text-accent">
                {#if isWindows(platform.id)}
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                    <rect width="20" height="14" x="2" y="3" rx="2"/>
                    <line x1="8" x2="16" y1="21" y2="21"/>
                    <line x1="12" x2="12" y1="17" y2="21"/>
                  </svg>
                {:else}
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                    <polyline points="4 17 10 11 4 5"/>
                    <line x1="12" x2="20" y1="19" y2="19"/>
                  </svg>
                {/if}
              </span>
              <span class="min-w-0 flex-1">
                <span class="block text-sm font-semibold leading-5 text-ink">
                  {platform.name}
                </span>
                <span class="mt-1 block text-xs leading-5 text-muted">
                  {platform.detail}
                </span>
              </span>
              <span class="flex shrink-0 flex-col items-end gap-1 text-right">
                <span class="font-mono text-[10px] uppercase tracking-[0.08em] text-faint">
                  {platform.format}
                </span>
                <span class="inline-flex items-center gap-1 text-xs font-medium text-accent">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 transition-transform group-hover:translate-y-0.5" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" x2="12" y1="15" y2="3"/>
                  </svg>
                </span>
              </span>
            </a>
          {/each}
        </div>

        <div class="mt-8 rounded-xl border border-line bg-surface p-5 sm:p-6">
          <h2 class="text-base font-semibold tracking-tight text-ink sm:text-lg">
            {content.download.quickInstallTitle}
          </h2>
          <p class="mt-2 text-sm leading-6 text-muted">
            {content.download.quickInstallDescription}
          </p>

          <div class="mt-5 grid gap-4 lg:grid-cols-2">
            <div class="min-w-0 rounded-lg border border-line bg-page p-4">
              <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-ink">{content.download.windowsStepLabel}</p>
                <button
                  type="button"
                  onclick={() => copyCommand("windows", content.download.windowsCommand)}
                  class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-md border border-line bg-surface px-2.5 py-1 text-[11px] font-medium text-muted transition-colors hover:border-line-strong hover:text-ink"
                >
                  {#if copiedTarget === "windows"}
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3 text-accent" aria-hidden="true">
                      <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span class="text-accent">{content.download.copiedCommand}</span>
                  {:else}
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3" aria-hidden="true">
                      <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                      <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                    </svg>
                    <span>{content.download.copyCommand}</span>
                  {/if}
                </button>
              </div>
              <pre class="scrollbar-thin-x mt-2.5 overflow-x-auto pb-1.5 font-mono text-xs leading-5 text-accent"><code>{content.download.windowsCommand}</code></pre>
            </div>
            <div class="min-w-0 rounded-lg border border-line bg-page p-4">
              <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-ink">{content.download.linuxStepLabel}</p>
                <button
                  type="button"
                  onclick={() => copyCommand("linux", content.download.linuxCommand)}
                  class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-md border border-line bg-surface px-2.5 py-1 text-[11px] font-medium text-muted transition-colors hover:border-line-strong hover:text-ink"
                >
                  {#if copiedTarget === "linux"}
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3 text-accent" aria-hidden="true">
                      <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span class="text-accent">{content.download.copiedCommand}</span>
                  {:else}
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3" aria-hidden="true">
                      <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                      <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                    </svg>
                    <span>{content.download.copyCommand}</span>
                  {/if}
                </button>
              </div>
              <pre class="scrollbar-thin-x mt-2.5 overflow-x-auto pb-1.5 font-mono text-xs leading-5 text-accent"><code>{content.download.linuxCommand}</code></pre>
            </div>
          </div>

          <div class="mt-6 flex flex-col gap-4 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1.5 text-xs leading-5 text-faint">
              <p>{content.download.prerequisitesNote}</p>
              <p>
                <a
                  href={links.releases}
                  target="_blank"
                  rel="noreferrer"
                  class="inline-flex items-center gap-1 font-medium text-ink underline decoration-line-strong underline-offset-4 transition-colors hover:text-accent"
                >
                  {content.download.releasesLabel}
                </a>
              </p>
            </div>

            <Link
              href={links.docs}
              class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md border border-line bg-page px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-surface-muted"
            >
              {content.download.documentationCta}
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                <path d="M7 7h10v10"/>
                <path d="M7 17 17 7"/>
              </svg>
            </Link>
          </div>
        </div>
      </div>
    </section>
  </main>

  <Footer {lang} />
</div>
