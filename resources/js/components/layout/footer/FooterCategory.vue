<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import { t } from '@/lib/translations';
import type { FooterCategoryInterface } from '@/types/app/interfaces/FooterCategoryInterface';

const { category }: { category: FooterCategoryInterface } = defineProps<{
    category: FooterCategoryInterface;
}>();
</script>

<template>
    <div class="mt-4 md:mt-0">
        <h3 class="mb-4 text-sm font-semibold text-ink">
            {{ t(category.title) }}
        </h3>
        <ul class="space-y-2 text-sm text-shade-400">
            <li v-for="link in category.links" :key="link.id">
                <Link prefetch :href="link.url" class="hover:text-ink">{{
                    t(link.text)
                }}</Link>
            </li>
        </ul>
    </div>
</template>
