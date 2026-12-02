<script setup lang="ts">
import {
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    Legend,
    LinearScale,
    Title,
    Tooltip,
    type ChartData,
    type ChartOptions,
} from 'chart.js';
import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import { Bar } from 'vue-chartjs';

import { useAppearance } from '@/composables/useAppearance';
import { chartColors } from '@/lib/chartColors';
import { t } from '@/lib/translations';
import type { LastTwelveMonthsMessagesInterface } from '@/types/app/interfaces/LastTwelveMonthsMessagesInterface';

const {
    lastTwelveMonthsMessages,
}: { lastTwelveMonthsMessages: LastTwelveMonthsMessagesInterface } =
    defineProps<{
        lastTwelveMonthsMessages: LastTwelveMonthsMessagesInterface;
    }>();

ChartJS.register(
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
);

const { isDark } = useAppearance();

/*
 * A computed, so the legend follows the language and the months the backend sends in it,
 * and the colors repaint when the appearance changes.
 */
const chartData: ComputedRef<ChartData<'bar'>> = computed(
    (): ChartData<'bar'> => ({
        labels: lastTwelveMonthsMessages.labels,
        datasets: [
            {
                label: t('admin.dashboard.twelve_months_label'),
                data: lastTwelveMonthsMessages.counts,
                backgroundColor: chartColors(isDark.value).bar,
                borderColor: chartColors(isDark.value).barBorder,
                borderWidth: 1,
                borderRadius: 6,
            },
        ],
    }),
);

// A computed, so the chart repaints when the appearance changes.
const chartOptions: ComputedRef<ChartOptions<'bar'>> = computed(
    (): ChartOptions<'bar'> => ({
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: chartColors(isDark.value).legend,
                },
            },
            title: { display: false },
            tooltip: { enabled: true },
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
        <Bar
            id="my-chart-id"
            :aria-label="t('admin.dashboard.twelve_months_aria')"
            :options="chartOptions"
            :data="chartData"
        />
    </div>
</template>
