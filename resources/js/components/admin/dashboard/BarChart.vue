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
import { Bar } from 'vue-chartjs';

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

const chartData: ChartData<'bar'> = {
    labels: lastTwelveMonthsMessages.labels,
    datasets: [
        {
            label: 'Last Twelve Months Property Messages + Inquiries',
            data: lastTwelveMonthsMessages.counts,
            backgroundColor: '#4f46e5',
            borderColor: '#6366f1',
            borderWidth: 1,
            borderRadius: 6,
        },
    ],
};

const chartOptions: ChartOptions<'bar'> = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            labels: {
                color: '#e5e7eb',
            },
        },
        title: { display: false },
        tooltip: { enabled: true },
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
        <Bar
            id="my-chart-id"
            aria-label="Messages of the last twelve months"
            :options="chartOptions"
            :data="chartData"
        />
    </div>
</template>
