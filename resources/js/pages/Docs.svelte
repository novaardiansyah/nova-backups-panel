<script lang="ts">
  import { onMount } from "svelte";
  import { Link } from "@inertiajs/svelte";
  import Footer from "@/components/Footer.svelte";
  import Header from "@/components/Header.svelte";
  import SeoHead from "@/components/SeoHead.svelte";
  import { docsContent } from "@/data/docs.js";
  import { links } from "@/lib/landing.js";
  import { applyTheme, type LocalePreference, type ThemePreference } from "@/lib/theme.js";

  interface Props {
    isAuthenticated?: boolean;
    userLocale?: LocalePreference;
  }

  let { isAuthenticated = false, userLocale = "en" }: Props = $props();

  let lang = $state<LocalePreference>("en");
  const content = $derived(docsContent[lang]);
  let activeSection = $state("introduction");
  let tocOpen = $state(false);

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

  function closeToc(): void {
    tocOpen = false;
  }

  $effect(() => {
    const elements: HTMLElement[] = [];

    for (const section of content.sections) {
      const element = document.getElementById(section.id);
      if (element !== null) {
        elements.push(element);
      }
    }

    if (elements.length === 0) {
      return;
    }

    activeSection = elements[0].id;

    const observer = new IntersectionObserver(
      (entries) => {
        const visible = entries
          .filter((entry) => entry.isIntersecting)
          .sort((first, second) => first.boundingClientRect.top - second.boundingClientRect.top);

        if (visible.length > 0) {
          activeSection = visible[0].target.id;
        }
      },
      { rootMargin: "-96px 0px -65% 0px", threshold: 0 },
    );

    for (const element of elements) {
      observer.observe(element);
    }

    return () => {
      observer.disconnect();
    };
  });

  const pageTitle = $derived(`${content.eyebrow} - Nova Backups`);
  const structuredData = $derived([
    {
      "@context": "https://schema.org",
      "@type": "TechArticle",
      headline: content.title,
      description: content.description,
      inLanguage: lang,
      author: {
        "@type": "Person",
        name: "Nova Ardiansyah",
      },
    },
  ]);
</script>

<SeoHead
  title={pageTitle}
  description={content.description}
  ogType="article"
  locale={lang}
  jsonLd={structuredData}
/>

<div class="relative flex min-h-screen flex-col overflow-x-clip bg-page text-ink">
  <Header bind:lang {isAuthenticated} activePath="/docs" />

  <main class="flex-1">
    <section class="relative border-b border-line">
      <div class="pointer-events-none absolute inset-x-0 top-0 h-[420px] overflow-hidden" aria-hidden="true">
        <div class="hero-halo absolute inset-0"></div>
        <div class="grid-lines mask-fade-b absolute inset-0 opacity-30"></div>
      </div>

      <div class="relative mx-auto w-full max-w-7xl px-5 py-14 sm:px-6 sm:py-20 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-end">
          <div>
            <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-accent">
              {content.eyebrow}
            </p>
            <h1 class="mt-4 text-balance text-[2rem] font-semibold leading-[1.08] tracking-[-0.04em] text-ink sm:text-5xl lg:text-[3.25rem]">
              {content.title}
            </h1>
            <p class="mt-5 max-w-2xl text-sm leading-6 text-muted sm:text-base sm:leading-7">
              {content.description}
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2 lg:justify-end">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-3 py-1 text-xs text-muted">
              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3 text-accent" aria-hidden="true">
                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                <path d="M3 3v5h5"/>
                <path d="M12 7v5l4 2"/>
              </svg>
              {content.updatedLabel}: {content.updated}
            </span>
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
      </div>
    </section>

    <div class="mx-auto w-full max-w-7xl px-5 py-10 sm:px-6 sm:py-14 lg:px-8">
      <div class="lg:grid lg:grid-cols-[220px_minmax(0,1fr)] lg:gap-12 xl:grid-cols-[220px_minmax(0,1fr)_200px]">
        <aside class="hidden lg:block">
          <div class="sticky top-24 space-y-6">
            {#each content.groups as group}
              <div>
                <h2 class="text-[10px] font-semibold uppercase tracking-[0.14em] text-faint">
                  {group.title}
                </h2>
                <ul class="mt-2.5 space-y-1 border-l border-line">
                  {#each group.items as item}
                    <li>
                      <a
                        href={`/docs#${item.id}`}
                        class="-ml-px block border-l-2 py-1.5 pl-3 text-sm transition-colors {activeSection === item.id
                          ? 'border-l-accent font-medium text-ink'
                          : 'border-l-transparent text-muted hover:text-ink'}"
                      >
                        {item.label}
                      </a>
                    </li>
                  {/each}
                </ul>
              </div>
            {/each}
          </div>
        </aside>

        <div class="min-w-0">
          <details bind:open={tocOpen} class="group mb-8 rounded-xl border border-line bg-surface p-1 lg:hidden">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-3 py-2.5 text-sm font-semibold text-ink [&::-webkit-details-marker]:hidden">
              {content.sidebarLabel}
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 text-faint transition-transform group-open:rotate-180" aria-hidden="true">
                <path d="m6 9 6 6 6-6"/>
              </svg>
            </summary>
            <div class="grid gap-5 border-t border-line p-3 sm:grid-cols-2">
              {#each content.groups as group}
                <div>
                  <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-faint">
                    {group.title}
                  </p>
                  <ul class="mt-2 space-y-1">
                    {#each group.items as item}
                      <li>
                        <a
                          href={`/docs#${item.id}`}
                          class="block rounded-md px-2 py-1.5 text-sm text-muted transition-colors hover:bg-surface-muted hover:text-ink"
                          onclick={closeToc}
                        >
                          {item.label}
                        </a>
                      </li>
                    {/each}
                  </ul>
                </div>
              {/each}
            </div>
          </details>

          <article class="space-y-10 sm:space-y-12">
            {#each content.sections as section}
              <section
                id={section.id}
                class="scroll-mt-24 border-t border-line pt-10 first:border-t-0 first:pt-0 sm:pt-12"
              >
                <h2 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                  {section.title}
                </h2>

                <div class="mt-4 space-y-4">
                  {#each section.paragraphs as paragraph}
                    <p class="text-sm leading-6 text-muted sm:text-base sm:leading-7">{paragraph}</p>
                  {/each}
                </div>

                {#if section.items.length > 0}
                  <ul class="mt-5 grid gap-2 sm:grid-cols-2">
                    {#each section.items as item}
                      <li class="flex gap-2.5 rounded-lg border border-line bg-surface px-3 py-2.5 text-xs leading-5 text-muted">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-3.5 shrink-0 text-accent" aria-hidden="true">
                          <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <span>{item}</span>
                      </li>
                    {/each}
                  </ul>
                {/if}

                {#if section.codes && section.codes.length > 0}
                  <div class="mt-5 space-y-3">
                    {#each section.codes as block}
                      <div class="min-w-0 rounded-xl border border-line bg-surface p-4">
                        <p class="text-xs font-medium text-ink">{block.label}</p>
                        <pre class="scrollbar-thin-x mt-2 overflow-x-auto pb-1.5 font-mono text-xs leading-5 text-accent"><code>{block.code}</code></pre>
                      </div>
                    {/each}
                  </div>
                {/if}

                {#if section.images.length > 0}
                  <div class="mt-6 grid gap-4 {section.images.length > 1 ? 'sm:grid-cols-2' : ''}">
                    {#each section.images as image}
                      <figure class="overflow-hidden rounded-xl border border-line bg-surface">
                        <a href={image.src} target="_blank" rel="noreferrer" class="block">
                          <img
                            src={image.src}
                            width={image.width}
                            height={image.height}
                            alt={image.alt}
                            loading="lazy"
                            decoding="async"
                            class="block h-auto w-full"
                          />
                        </a>
                        <figcaption class="border-t border-line px-3.5 py-2.5 text-xs leading-5 text-faint">
                          {image.caption}
                        </figcaption>
                      </figure>
                    {/each}
                  </div>
                {/if}

                {#if section.note !== null}
                  <div class="mt-5 flex gap-2.5 rounded-xl border border-accent/30 bg-accent-soft/30 p-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 size-4 shrink-0 text-accent" aria-hidden="true">
                      <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                    </svg>
                    <p class="text-xs leading-5 text-muted sm:text-sm sm:leading-6">{section.note}</p>
                  </div>
                {/if}
              </section>
            {/each}
          </article>

          <div class="mt-14 rounded-2xl border border-line bg-surface p-5 sm:p-8">
            <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-accent">
              {content.nextLabel}
            </p>
            <h2 class="mt-3 text-xl font-semibold tracking-tight text-ink sm:text-2xl">
              {content.nextTitle}
            </h2>
            <p class="mt-2 max-w-xl text-sm leading-6 text-muted">
              {content.nextDescription}
            </p>
            <div class="mt-5 flex flex-col gap-3 sm:flex-row">
              <Link
                href={links.downloadsPage}
                class="group inline-flex items-center justify-center gap-2 rounded-md bg-ink px-5 py-3 text-sm font-semibold text-page transition-opacity hover:opacity-90"
              >
                {content.downloadsCta}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                  <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                  <polyline points="7 10 12 15 17 10"/>
                  <line x1="12" x2="12" y1="15" y2="3"/>
                </svg>
              </Link>
              <a
                href={links.github}
                target="_blank"
                rel="noreferrer"
                class="inline-flex items-center justify-center gap-2 rounded-md border border-line bg-page px-5 py-3 text-sm font-semibold text-ink transition-colors hover:bg-surface-muted"
              >
                {content.githubCta}
              </a>
            </div>
          </div>
        </div>

        <aside class="hidden xl:block">
          <div class="sticky top-24">
            <h2 class="text-[10px] font-semibold uppercase tracking-[0.14em] text-faint">
              {content.onThisPage}
            </h2>
            <ul class="mt-3 space-y-1.5">
              {#each content.sections as section}
                <li>
                  <a
                    href={`/docs#${section.id}`}
                    class="block text-xs leading-5 transition-colors {activeSection === section.id
                      ? 'font-medium text-ink'
                      : 'text-muted hover:text-ink'}"
                  >
                    {section.title}
                  </a>
                </li>
              {/each}
            </ul>
          </div>
        </aside>
      </div>
    </div>
  </main>

  <Footer {lang} />
</div>
