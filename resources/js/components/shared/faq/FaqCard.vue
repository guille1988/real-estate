<script setup lang="ts">
import type { Ref } from 'vue';
import { ref } from 'vue';

import FaqModal from '@/components/shared/faq/faq-modal/FaqModal.vue';
import { t } from '@/lib/translations';
import type { FaqInterface } from '@/types/app/interfaces/FaqInterface';

defineProps<{
    card: FaqInterface;
}>();

const showModal: Ref<boolean> = ref<boolean>(false);

const openModal = (): void => {
    showModal.value = true;
};
</script>

<template>
    <div
        class="flex h-full flex-col rounded-xl border border-shade-800 bg-shade-900/50 p-6 transition-all duration-300 hover:-translate-y-1 hover:border-purple-900/30 hover:shadow-lg hover:shadow-purple-900/20"
    >
        <h2 class="mb-6 text-2xl font-bold text-ink">
            {{ card.title }}
        </h2>
        <p class="mb-8 grow text-shade-400">
            {{ card.description }}
        </p>
        <button
            class="self-start rounded-md border border-shade-800 bg-canvas px-6 py-3 text-ink transition-colors hover:bg-shade-900"
            @click="openModal()"
        >
            {{ t('home.faq.read_more') }}
        </button>
    </div>

    <FaqModal v-model="showModal" :card="card" />
</template>
