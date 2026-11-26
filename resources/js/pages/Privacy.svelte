<script lang="ts">
  import LegalDocument from "@/components/LegalDocument.svelte";
  import SeoHead from "@/components/SeoHead.svelte";
  import { privacyDocument } from "@/data/legal.js";
</script>

<SeoHead
  title={`${privacyDocument.title} - Nova Backups`}
  description={privacyDocument.intro}
  ogType="article"
/>

<LegalDocument doc={privacyDocument} />
