<script lang="ts">
  import { onMount } from "svelte";
  import { Link } from "@inertiajs/svelte";
  import Footer from "@/components/Footer.svelte";
  import Header from "@/components/Header.svelte";
  import SeoHead from "@/components/SeoHead.svelte";
  import { changelogContent, changelogReleases } from "@/data/changelog.js";
  import { links } from "@/lib/landing.js";
  import { applyTheme, type LocalePreference, type ThemePreference } from "@/lib/theme.js";

  interface Props {
    isAuthenticated?: boolean;
    userLocale?: LocalePreference;
  }

  let { isAuthenticated = false, userLocale = "en" }: Props = $props();

  let lang = $state<LocalePreference>("en");
  const content = $derived(changelogContent[lang]);
  const releases = $derived(changelogReleases[lang]);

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

  function formatReleaseDate(value: string): string {
    const date = new Date(`${value}T00:00:00Z`);
    return new Intl.DateTimeFormat(lang === "id" ? "id-ID" : "en-US", {
      day: "numeric",
      month: "long",
      year: "numeric",
      timeZone: "UTC",
    }).format(date);
  }

  const pageTitle = $derived(`Changelog - Nova Backups`);
</script>

<SeoHead
  title={pageTitle}
  description={content.description}
  locale={lang}
/>

<div class="relative flex min-h-screen flex-col overflow-x-clip bg-page text-ink">
  <Header bind:lang {isAuthenticated} activePath="/changelog" />

  <main class="flex-1">
    <section class="relative border-b border-line">
      <div class="pointer-events-none absolute inset-x-0 top-0 h-[420px] overflow-hidden" aria-hidden="true">
        <div class="hero-halo absolute inset-0"></div>
        <div class="grid-lines mask-fade-b absolute inset-0 opacity-30"></div>
      </div>

      <div class="relative mx-auto w-full max-w-4xl px-5 py-14 text-center sm:px-6 sm:py-22 lg:px-8">
        <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-accent">
          {content.eyebrow}
        </p>
        <h1 class="mt-4 text-balance text-[2rem] font-semibold leading-[1.08] tracking-[-0.04em] text-ink sm:text-5xl lg:text-[3.5rem]">
          {content.title}
        </h1>
        <p class="mx-auto mt-5 max-w-2xl text-sm leading-6 text-muted sm:text-base sm:leading-7">
          {content.description}
        </p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-2">
          <a
            href={links.releases}
            target="_blank"
            rel="noreferrer"
            class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-3 py-1 text-xs text-muted transition-colors hover:text-ink"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" class="size-3 text-accent" aria-hidden="true">
              <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
            </svg>
            {content.releasesLink}
          </a>
          <Link
            href={links.downloadsPage}
            class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-3 py-1 text-xs text-muted transition-colors hover:text-ink"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3 text-accent" aria-hidden="true">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="7 10 12 15 17 10"/>
              <line x1="12" x2="12" y1="15" y2="3"/>
            </svg>
            {content.downloadsCta}
          </Link>
        </div>
      </div>
    </section>

    <section class="py-12 sm:py-20">
      <div class="mx-auto w-full max-w-3xl px-5 sm:px-6 lg:px-8">
        <ol class="space-y-12 border-l border-line pl-6 sm:space-y-14 sm:pl-8">
          {#each releases as release, index}
            <li class="relative">
              <span
                class="absolute -left-[1.9rem] top-2 h-2.5 w-2.5 rounded-full bg-accent ring-4 ring-page sm:-left-[2.4rem]"
                aria-hidden="true"
              ></span>

              <header id={release.version} class="scroll-mt-24">
                <div class="flex flex-wrap items-center gap-3">
                  <h2 class="text-xl font-semibold tracking-tight text-ink sm:text-2xl">
                    <a href={`#${release.version}`} class="transition-colors hover:text-accent">
                      Nova Backups {release.version}
                    </a>
                  </h2>
                  {#if index === 0}
                    <span class="rounded-full bg-accent px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-page">
                      {content.latest}
                    </span>
                  {/if}
                </div>
                <time datetime={release.publishedAt} class="mt-1 block text-xs text-faint">
                  {formatReleaseDate(release.publishedAt)}
                </time>
              </header>

              <p class="mt-4 text-sm leading-6 text-muted">{release.summary}</p>

              <div class="mt-5 rounded-xl border border-line bg-surface p-4 sm:p-5">
                <h3 class="text-[10px] font-semibold uppercase tracking-[0.14em] text-faint">
                  {content.highlights}
                </h3>
                <ul class="mt-3 space-y-3">
                  {#each release.highlights as highlight}
                    <li class="flex gap-2.5 text-sm leading-6 text-muted">
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-1 size-3.5 shrink-0 text-accent" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12"/>
                      </svg>
                      <span>
                        {#if highlight.title !== null}
                          <strong class="font-semibold text-ink">{highlight.title}.</strong>
                        {/if}
                        {highlight.description}
                      </span>
                    </li>
                  {/each}
                </ul>
              </div>

              <a
                href={release.url}
                target="_blank"
                rel="noreferrer"
                class="group mt-4 inline-flex items-center gap-1.5 text-sm font-medium text-ink transition-colors hover:text-accent"
              >
                {content.releaseLink}
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3.5 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" aria-hidden="true">
                  <path d="M7 7h10v10"/>
                  <path d="M7 17 17 7"/>
                </svg>
              </a>
            </li>
          {/each}
        </ol>

        <div class="mt-14 rounded-2xl border border-line bg-surface px-5 py-8 text-center sm:px-10 sm:py-12">
          <h2 class="text-xl font-semibold tracking-tight text-ink sm:text-2xl">
            {content.downloadsTitle}
          </h2>
          <div class="mt-5 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <Link
              href={links.downloadsPage}
              class="group inline-flex w-full items-center justify-center gap-2 rounded-md bg-ink px-5 py-3 text-sm font-semibold text-page transition-opacity hover:opacity-90 sm:w-auto"
            >
              {content.downloadsCta}
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" x2="12" y1="15" y2="3"/>
              </svg>
            </Link>
            <a
              href={links.releases}
              target="_blank"
              rel="noreferrer"
              class="inline-flex w-full items-center justify-center gap-2 rounded-md border border-line bg-page px-5 py-3 text-sm font-semibold text-ink transition-colors hover:bg-surface-muted sm:w-auto"
            >
              {content.releasesLink}
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                <path d="M7 7h10v10"/>
                <path d="M7 17 17 7"/>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <Footer {lang} />
</div>
