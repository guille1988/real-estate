import type { ChartColorsInterface } from '@/types/admin/interfaces/ChartColorsInterface';

// The charts are drawn on a canvas, which the colors of the stylesheet do not reach.
export function chartColors(isDark: boolean): ChartColorsInterface {
    return isDark
        ? {
              legend: '#e5e7eb',
              ticks: '#9ca3af',
              grid: 'rgba(255,255,255,0.05)',
          }
        : {
              legend: '#1f2937',
              ticks: '#4b5563',
              grid: 'rgba(17,24,39,0.08)',
          };
}
