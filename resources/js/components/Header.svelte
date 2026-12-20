<script lang="ts">
  import { Link } from "@inertiajs/svelte";
  import LocaleToggle from "@/components/auth/locale-toggle.svelte";
  import ThemeToggle from "@/components/auth/theme-toggle.svelte";
  import { landingContent, links } from "@/lib/landing.js";
  import type { LocalePreference } from "@/lib/theme.js";

  interface Props {
    lang?: LocalePreference;
    isAuthenticated?: boolean;
    activePath?: "/" | "/downloads" | "/docs" | "/changelog";
  }

  let {
    lang = $bindable("en"),
    isAuthenticated = false,
    activePath = "/",
  }: Props = $props();

  const content = $derived(landingContent[lang]);
  let mobileNavOpen = $state(false);
</script>

<header class="sticky top-0 z-40 border-b border-line bg-header backdrop-blur-md">
  <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-5 sm:px-6 lg:px-8">
    <Link href="/" class="flex shrink-0 items-center gap-2.5 text-sm font-semibold tracking-tight text-ink">
      <img
        src="/logo.png"
        alt="Nova Backups"
        width="28"
        height="28"
        class="h-7 w-7 rounded-[7px] object-contain"
      />
      <span>Nova Backups</span>
    </Link>

    <nav class="hidden items-center gap-5 text-sm text-muted lg:flex" aria-label="Primary">
      <a href="/#product" class="transition-colors hover:text-ink">{content.nav.showcase}</a>
      <a href="/#capabilities" class="transition-colors hover:text-ink">{content.nav.capabilities}</a>
      <Link
        href={links.downloadsPage}
        class="transition-colors hover:text-ink {activePath === '/downloads' ? 'font-medium text-ink' : ''}"
      >
        {content.nav.downloads}
      </Link>
      <Link
        href={links.docs}
        class="transition-colors hover:text-ink {activePath === '/docs' ? 'font-medium text-ink' : ''}"
      >
        {content.nav.documentation}
      </Link>
      <Link
        href={links.changelog}
        class="transition-colors hover:text-ink {activePath === '/changelog' ? 'font-medium text-ink' : ''}"
      >
        {content.nav.changelog}
      </Link>
      <a href="/#faq" class="transition-colors hover:text-ink">{content.nav.faq}</a>
    </nav>

    <div class="flex items-center gap-1 sm:gap-2">
      <ThemeToggle />
      <LocaleToggle bind:lang label={content.nav.language} />

      {#if isAuthenticated}
        <a
          href="/client"
          class="ml-1 hidden items-center justify-center rounded-md bg-ink px-3.5 py-2 text-sm font-semibold text-page transition-opacity hover:opacity-90 sm:inline-flex"
        >
          {content.nav.clientArea}
        </a>
      {:else}
        <Link
          href="/login"
          class="hidden rounded-md px-3 py-2 text-sm font-medium text-muted transition-colors hover:text-ink sm:inline-flex"
        >
          {content.nav.signIn}
        </Link>
        <Link
          href="/register"
          class="ml-1 hidden items-center justify-center rounded-md bg-ink px-3.5 py-2 text-sm font-semibold text-page transition-opacity hover:opacity-90 sm:inline-flex"
        >
          {content.nav.getStarted}
        </Link>
      {/if}

      <button
        type="button"
        class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-surface-muted hover:text-ink lg:hidden"
        onclick={() => (mobileNavOpen = !mobileNavOpen)}
        aria-label="Toggle navigation menu"
        aria-expanded={mobileNavOpen}
      >
        {#if mobileNavOpen}
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
            <line x1="18" y1="6" x2="6" y2="18"/>
            <line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
        {:else}
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
            <line x1="4" x2="20" y1="12" y2="12"/>
            <line x1="4" x2="20" y1="6" y2="6"/>
            <line x1="4" x2="20" y1="18" y2="18"/>
          </svg>
        {/if}
      </button>
    </div>
  </div>

  {#if mobileNavOpen}
    <nav class="border-t border-line bg-page-elevated px-5 py-3 lg:hidden" aria-label="Mobile">
      <div class="grid gap-1 text-sm">
        <a href="/#product" onclick={() => (mobileNavOpen = false)} class="rounded-md px-2.5 py-2 text-muted transition-colors hover:bg-surface-muted hover:text-ink">{content.nav.showcase}</a>
        <a href="/#capabilities" onclick={() => (mobileNavOpen = false)} class="rounded-md px-2.5 py-2 text-muted transition-colors hover:bg-surface-muted hover:text-ink">{content.nav.capabilities}</a>
        <Link href={links.downloadsPage} onclick={() => (mobileNavOpen = false)} class="rounded-md px-2.5 py-2 transition-colors hover:bg-surface-muted hover:text-ink {activePath === '/downloads' ? 'bg-surface-muted font-medium text-ink' : 'text-muted'}">{content.nav.downloads}</Link>
        <Link href={links.docs} onclick={() => (mobileNavOpen = false)} class="rounded-md px-2.5 py-2 transition-colors hover:bg-surface-muted hover:text-ink {activePath === '/docs' ? 'bg-surface-muted font-medium text-ink' : 'text-muted'}">{content.nav.documentation}</Link>
        <Link href={links.changelog} onclick={() => (mobileNavOpen = false)} class="rounded-md px-2.5 py-2 transition-colors hover:bg-surface-muted hover:text-ink {activePath === '/changelog' ? 'bg-surface-muted font-medium text-ink' : 'text-muted'}">{content.nav.changelog}</Link>
        <a href="/#faq" onclick={() => (mobileNavOpen = false)} class="rounded-md px-2.5 py-2 text-muted transition-colors hover:bg-surface-muted hover:text-ink">{content.nav.faq}</a>
        {#if isAuthenticated}
          <a href="/client" onclick={() => (mobileNavOpen = false)} class="mt-2 rounded-md bg-ink px-2.5 py-2 text-center font-semibold text-page transition-opacity hover:opacity-90 sm:hidden">
            {content.nav.clientArea}
          </a>
        {:else}
          <div class="mt-2 grid grid-cols-2 gap-2 sm:hidden">
            <Link href="/login" onclick={() => (mobileNavOpen = false)} class="rounded-md border border-line px-2.5 py-2 text-center font-medium text-ink transition-colors hover:bg-surface-muted">
              {content.nav.signIn}
            </Link>
            <Link href="/register" onclick={() => (mobileNavOpen = false)} class="rounded-md bg-ink px-2.5 py-2 text-center font-semibold text-page transition-opacity hover:opacity-90">
              {content.nav.getStarted}
            </Link>
          </div>
        {/if}
      </div>
    </nav>
  {/if}
</header>
