<template>
    <Layout>
        <div
            class="flex h-full min-h-0 w-full flex-col rounded-xl bg-black p-4 text-white md:p-6"
        >
            <div class="mb-4 md:mb-6">
                <Stats :stats="stats" />
            </div>
            <div
                class="grid min-h-0 flex-1 grid-cols-1 gap-4 md:grid-cols-2 md:gap-6"
            >
                <div
                    class="flex min-h-0 flex-col rounded-lg bg-gray-800/75 p-4"
                >
                    <div class="min-h-0 flex-1">
                        <BarChart
                            :last-twelve-months-messages="
                                lastTwelveMonthsMessages
                            "
                        />
                    </div>
                </div>
                <div
                    class="flex min-h-0 flex-col rounded-lg bg-gray-800/75 p-4"
                >
                    <div class="min-h-0 flex-1">
                        <LineChart
                            :last-seven-days-messages="lastSevenDaysMessages"
                        />
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>
<script setup lang="ts">
import BarChart from '@/components/admin/dashboard/BarChart.vue';
import LineChart from '@/components/admin/dashboard/LineChart.vue';
import Stats from '@/components/admin/dashboard/Stats.vue';
import Layout from '@/components/admin/layout/Layout.vue';
import type { StatsInterface } from '@/types/admin/interfaces/StatsInterface';
import type { LastSevenDaysMessagesInterface } from '@/types/app/interfaces/LastSevenDaysMessagesInterface';
import type { LastTwelveMonthsMessagesInterface } from '@/types/app/interfaces/LastTwelveMonthsMessagesInterface';

defineProps<{
    lastTwelveMonthsMessages: LastTwelveMonthsMessagesInterface;
    lastSevenDaysMessages: LastSevenDaysMessagesInterface;
    stats: StatsInterface[];
}>();
</script>
