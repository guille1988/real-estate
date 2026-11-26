<template>
    <div>
        <h3 class="mt-6 text-xl font-semibold text-purple-400">
            {{ item.subtitle }}
        </h3>

        <p
            v-for="(paragraph, index) in item.paragraphs"
            :key="index"
            class="whitespace-pre-line"
            :class="{ 'mt-4': index > 0 }"
        >
            {{ paragraph }}
        </p>
    </div>
</template>

<script setup lang="ts">
import { SmartInvestmentItemInterface } from '@/Types/App/Interfaces/SmartInvestmentItemInterface';

const { item }: { item: SmartInvestmentItemInterface } = defineProps<{
    item: SmartInvestmentItemInterface;
}>();
</script>
