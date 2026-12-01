<script setup lang="ts">
import EmailIcon from '@/components/icons/EmailIcon.vue';
import LocalizationIcon from '@/components/icons/LocalizationIcon.vue';
import PhoneIcon from '@/components/icons/PhoneIcon.vue';
import { t } from '@/lib/translations';
import type { OfficeLocationInterface } from '@/types/app/interfaces/OfficeLocationInterface';

const { card }: { card: OfficeLocationInterface } = defineProps<{
    card: OfficeLocationInterface;
}>();
</script>

<template>
    <div
        class="flex flex-col rounded-md border border-shade-neutral-700 bg-shade-neutral-900/20 p-6 transition-all duration-300 hover:-translate-y-1 hover:border-purple-900/30 hover:shadow-lg hover:shadow-purple-900/20"
    >
        <div class="mb-2 text-sm font-medium text-shade-400">
            {{ card.title }}
        </div>
        <h3 class="mb-4 text-xl font-medium">
            {{ card.address }}
        </h3>
        <p class="mb-6 text-shade-400">
            {{ card.description }}
        </p>
        <div class="mt-auto">
            <div class="mb-4 flex flex-wrap gap-4">
                <div
                    class="flex items-center rounded-full bg-shade-neutral-800 px-4 py-2"
                >
                    <EmailIcon class="mr-2 h-4 w-4 text-ink" />
                    <span class="text-sm text-ink">{{ card.email }}</span>
                </div>
                <div
                    class="flex items-center rounded-full bg-shade-neutral-800 px-4 py-2"
                >
                    <PhoneIcon class="mr-2 h-4 w-4 text-ink" />
                    <span class="text-sm text-ink">{{ card.phone }}</span>
                </div>
                <div
                    class="flex items-center rounded-full bg-shade-neutral-800 px-4 py-2"
                >
                    <LocalizationIcon class="mr-2 h-4 w-4 text-ink" />
                    <span class="text-sm text-ink">{{ card.location }}</span>
                </div>
            </div>
            <a
                :href="card.url"
                class="block w-full rounded-sm bg-purple-600 py-3 text-center text-white transition-colors duration-300 hover:bg-purple-700"
            >
                {{ t('contact.offices.get_directions') }}
            </a>
        </div>
    </div>
</template>
