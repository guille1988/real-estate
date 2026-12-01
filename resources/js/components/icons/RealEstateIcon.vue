<script setup lang="ts">
import { useId } from 'vue';

withDefaults(
    defineProps<{
        width?: number;
        height?: number;
    }>(),
    {
        width: 48,
        height: 48,
    },
);

// The navbar and the footer show the logo on the same page, so each one needs ids of its own.
const id: string = useId();
const gradientId: string = `${id}-gradient`;
const doorId: string = `${id}-door`;
const appName: string = import.meta.env.VITE_APP_NAME || 'Laravel';
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 224 208"
        :width="width"
        :height="height"
        role="img"
        :aria-label="appName"
        class="shrink-0"
    >
        <defs>
            <linearGradient :id="gradientId" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#8b2cf5" />
                <stop offset="0.55" stop-color="#b52cf0" />
                <stop offset="1" stop-color="#e044e6" />
            </linearGradient>
            <mask :id="doorId">
                <rect width="224" height="208" fill="#fff" />
                <circle cx="111" cy="120" r="41" fill="#000" />
                <path
                    d="M82 120 V181 Q82 191 72 191 V210 H150 V191 Q140 191 140 181 V120 Z"
                    fill="#000"
                />
            </mask>
        </defs>
        <g :fill="`url(#${gradientId})`">
            <path
                :mask="`url(#${doorId})`"
                d="M111 8 L211 103 Q215 108 209 108 H178 V185 Q178 191 172 191 H51 Q45 191 45 185 V108 H14 Q8 108 12 103 Z"
            />
            <rect x="97" y="102" width="13" height="13" rx="2.5" />
            <rect x="113" y="102" width="13" height="13" rx="2.5" />
            <rect x="97" y="118" width="13" height="13" rx="2.5" />
            <rect x="113" y="118" width="13" height="13" rx="2.5" />
        </g>
    </svg>
</template>
