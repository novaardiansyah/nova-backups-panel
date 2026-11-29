<script lang="ts">
  import { page } from "@inertiajs/svelte";

  interface Props {
    title: string;
    description?: string;
    ogType?: "website" | "article";
    image?: string;
    noindex?: boolean;
    locale?: "en" | "id";
    jsonLd?: Record<string, unknown> | Record<string, unknown>[];
  }

  let {
    title,
    description,
    ogType = "website",
    image = "/demo/client-area-backup-schedules.webp",
    noindex = false,
    locale = "en",
    jsonLd,
  }: Props = $props();

  const appUrl = $derived(
    typeof page.props.appUrl === "string" ? page.props.appUrl : "",
  );
  const canonicalUrl = $derived(
    typeof page.props.canonicalUrl === "string" ? page.props.canonicalUrl : "",
  );
  const resolvedImage = $derived(
    image.startsWith("http") ? image : appUrl ? `${appUrl}${image}` : image,
  );
  const ogLocale = $derived(locale === "id" ? "id_ID" : "en_US");
  const jsonLdScript = $derived(
    jsonLd
      ? `<script type="application/ld+json">${JSON.stringify(jsonLd).replace(/</g, "\\u003c")}<\/script>`
      : "",
  );
</script>

<svelte:head>
  <title>{title}</title>
  {#if description}
    <meta name="description" content={description} />
  {/if}
  {#if noindex}
    <meta name="robots" content="noindex, nofollow" />
  {:else}
    <meta name="robots" content="index, follow" />
    {#if canonicalUrl}
      <link rel="canonical" href={canonicalUrl} />
      <meta property="og:url" content={canonicalUrl} />
    {/if}
    <meta property="og:site_name" content="Nova Backups" />
    <meta property="og:type" content={ogType} />
    <meta property="og:title" content={title} />
    <meta property="og:locale" content={ogLocale} />
    {#if description}
      <meta property="og:description" content={description} />
    {/if}
    {#if resolvedImage}
      <meta property="og:image" content={resolvedImage} />
      <meta name="twitter:image" content={resolvedImage} />
    {/if}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content={title} />
    {#if description}
      <meta name="twitter:description" content={description} />
    {/if}
    {#if jsonLdScript}
      {@html jsonLdScript}
    {/if}
  {/if}
</svelte:head>
