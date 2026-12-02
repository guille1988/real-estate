<script setup lang="ts">
import {
    CategoryScale,
    Chart as ChartJS,
    Filler,
    Legend,
    LineElement,
    LinearScale,
    PointElement,
    Title,
    Tooltip,
    type ChartData,
    type ChartOptions,
} from 'chart.js';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import { Line } from 'vue-chartjs';

import { useAppearance } from '@/composables/useAppearance';
import { chartColors } from '@/lib/chartColors';
import { t } from '@/lib/translations';
import type { LastSevenDaysMessagesInterface } from '@/types/app/interfaces/LastSevenDaysMessagesInterface';

const {
    lastSevenDaysMessages,
}: { lastSevenDaysMessages: LastSevenDaysMessagesInterface } = defineProps<{
    lastSevenDaysMessages: LastSevenDaysMessagesInterface;
}>();

ChartJS.register(
    Title,
    Tooltip,
    Legend,
    LineElement,
    PointElement,
    CategoryScale,
    LinearScale,
    Filler,
);

const { isDark } = useAppearance();

/*
 * A computed, so the legend follows the language and the days the backend sends in it,
 * and the colors repaint when the appearance changes.
 */
const chartData: ComputedRef<ChartData<'line'>> = computed(
    (): ChartData<'line'> => ({
        labels: lastSevenDaysMessages.labels,
        datasets: [
            {
                label: t('admin.dashboard.seven_days_label'),
                data: lastSevenDaysMessages.counts,
                borderColor: chartColors(isDark.value).line,
                backgroundColor: chartColors(isDark.value).lineFill,
                tension: 0.35,
                fill: true,
            },
        ],
    }),
);

// A computed, so the chart repaints when the appearance changes.
const chartOptions: ComputedRef<ChartOptions<'line'>> = computed(
    (): ChartOptions<'line'> => ({
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: chartColors(isDark.value).legend,
                },
            },
            title: {
                display: false,
            },
        },
        scales: {
            x: {
                ticks: { color: chartColors(isDark.value).ticks },
                grid: { color: chartColors(isDark.value).grid },
            },
            y: {
                ticks: { color: chartColors(isDark.value).ticks },
                grid: { color: chartColors(isDark.value).grid },
            },
        },
    }),
);
</script>

<template>
    <div class="h-full">
        <Line
            id="line-chart-id"
            :aria-label="t('admin.dashboard.seven_days_aria')"
            :options="chartOptions"
            :data="chartData"
        />
    </div>
</template>
