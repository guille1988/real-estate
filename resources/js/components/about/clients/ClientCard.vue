<script setup lang="ts">
import FaceIcon from '@/components/icons/FaceIcon.vue';
import GridIcon from '@/components/icons/GridIcon.vue';
import ThunderIcon from '@/components/icons/ThunderIcon.vue';
import { t } from '@/lib/translations';
import type { ClientInterface } from '@/types/app/interfaces/ClientInterface';

const { card }: { card: ClientInterface } = defineProps<{
    card: ClientInterface;
}>();

const visitWebsite = (): void => {
    window.open(card.url, '_blank');
};
</script>

<template>
    <div
        class="rounded-lg border border-shade-800 bg-shade-900/50 p-8 transition-all duration-300 hover:-translate-y-1 hover:border-purple-900/30 hover:shadow-lg hover:shadow-purple-900/20"
    >
        <div class="mb-6 ml-4 flex items-start justify-between">
            <div>
                <p class="mb-2 text-shade-400">{{ card.since }}</p>
                <h3 class="mb-4 font-bold">{{ card.company }}</h3>
            </div>
            <button
                class="rounded-lg bg-shade-800 px-4 py-2 text-ink transition-colors hover:bg-shade-700"
                @click="visitWebsite"
            >
                {{ t('about.clients.visit_website') }}
            </button>
        </div>

        <div class="mb-8 ml-4 grid grid-cols-2 gap-8">
            <div>
                <div class="mb-2 flex items-center gap-2 text-shade-400">
                    <GridIcon class="h-5 w-5" />
                    {{ card.domain }}
                </div>
            </div>
            <div>
                <div class="mb-2 flex items-center gap-2 text-shade-400">
                    <ThunderIcon class="h-5 w-5" fill="none" />
                    {{ card.category }}
                </div>
            </div>
        </div>

        <div class="rounded-lg bg-canvas/50 p-6">
            <div class="mb-3 flex items-center gap-2 text-shade-400">
                <span>{{ t('about.clients.opinion') }}</span>
                <FaceIcon />
            </div>
            <p class="text-shade-300">
                {{ card.opinion }}
            </p>
        </div>
    </div>
</template>
