<script lang="ts">
  import LegalDocument from "@/components/LegalDocument.svelte";
  import SeoHead from "@/components/SeoHead.svelte";
  import { termsDocument } from "@/data/legal.js";
</script>

<SeoHead
  title={`${termsDocument.title} - Nova Backups`}
  description={termsDocument.intro}
  ogType="article"
/>

<LegalDocument doc={termsDocument} />
