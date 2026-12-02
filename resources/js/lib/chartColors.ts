import type { ChartColorsInterface } from '@/types/admin/interfaces/ChartColorsInterface';

// The charts are drawn on a canvas, which the colors of the stylesheet do not reach.
export function chartColors(isDark: boolean): ChartColorsInterface {
    return isDark
        ? {
              legend: '#e5e7eb',
              ticks: '#9ca3af',
              grid: 'rgba(255,255,255,0.05)',
              bar: '#a855f7',
              barBorder: '#c084fc',
              line: '#c084fc',
              lineFill: 'rgba(192,132,252,0.2)',
          }
        : {
              legend: '#1f2937',
              ticks: '#4b5563',
              grid: 'rgba(17,24,39,0.08)',
              bar: '#9333ea',
              barBorder: '#a855f7',
              line: '#9333ea',
              lineFill: 'rgba(147,51,234,0.15)',
          };
}
