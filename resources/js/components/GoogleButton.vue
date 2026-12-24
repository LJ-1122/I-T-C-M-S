<script setup lang="ts">
import googleLogo from '@/assets/google-g.png';
import { Button } from '@/components/ui/button';
</script>

<!-- The logo, sizes and colors that Google requires: developers.google.com/identity/branding-guidelines -->
<template>
    <Button
        variant="outline"
        class="h-10 gap-2.5 border-[#747775] bg-white px-3 text-[#1f1f1f] hover:bg-[#f2f2f2] hover:text-[#1f1f1f] dark:border-[#8e918f] dark:bg-[#131314] dark:text-[#e3e3e3] dark:hover:bg-[#232324] dark:hover:text-[#e3e3e3]"
    >
        <img :src="googleLogo" alt="" width="20" height="20" />
        <slot />
    </Button>
</template>
