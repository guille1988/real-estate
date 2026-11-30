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
import { Line } from 'vue-chartjs';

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

const chartData: ChartData<'line'> = {
    labels: lastSevenDaysMessages.labels,
    datasets: [
        {
            label: 'Last Seven Days Property Messages + Inquiries',
            data: lastSevenDaysMessages.counts,
            borderColor: '#60a5fa',
            backgroundColor: 'rgba(96, 165, 250, 0.2)',
            tension: 0.35,
            fill: true,
        },
    ],
};

const chartOptions: ChartOptions<'line'> = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            labels: {
                color: '#e5e7eb',
            },
        },
        title: {
            display: false,
        },
    },
    scales: {
        x: {
            ticks: { color: '#9ca3af' },
            grid: { color: 'rgba(255,255,255,0.05)' },
        },
        y: {
            ticks: { color: '#9ca3af' },
            grid: { color: 'rgba(255,255,255,0.05)' },
        },
    },
};
</script>

<template>
    <div class="h-full">
        <Line
            id="line-chart-id"
            aria-label="Messages of the last seven days"
            :options="chartOptions"
            :data="chartData"
        />
    </div>
</template>
