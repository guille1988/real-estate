<script setup lang="ts">
import { LocaleEnum } from '@/types/app/enums/LocaleEnum';

defineProps<{
    locale: LocaleEnum;
}>();
</script>

<template>
    <svg
        viewBox="0 0 28 20"
        class="h-3.5 w-5 shrink-0 rounded-[2px] ring-1 ring-ink/10"
        aria-hidden="true"
    >
        <template v-if="locale === LocaleEnum.English">
            <rect y="0.000" width="28" height="1.538" fill="#B22234" />
            <rect y="1.538" width="28" height="1.538" fill="#FFFFFF" />
            <rect y="3.077" width="28" height="1.538" fill="#B22234" />
            <rect y="4.615" width="28" height="1.538" fill="#FFFFFF" />
            <rect y="6.154" width="28" height="1.538" fill="#B22234" />
            <rect y="7.692" width="28" height="1.538" fill="#FFFFFF" />
            <rect y="9.231" width="28" height="1.538" fill="#B22234" />
            <rect y="10.769" width="28" height="1.538" fill="#FFFFFF" />
            <rect y="12.308" width="28" height="1.538" fill="#B22234" />
            <rect y="13.846" width="28" height="1.538" fill="#FFFFFF" />
            <rect y="15.385" width="28" height="1.538" fill="#B22234" />
            <rect y="16.923" width="28" height="1.538" fill="#FFFFFF" />
            <rect y="18.462" width="28" height="1.538" fill="#B22234" />
            <rect width="12" height="10.77" fill="#3C3B6E" />
            <circle cx="1.4" cy="1.5" r="0.45" fill="#FFFFFF" />
            <circle cx="3.6" cy="1.5" r="0.45" fill="#FFFFFF" />
            <circle cx="5.8" cy="1.5" r="0.45" fill="#FFFFFF" />
            <circle cx="8.0" cy="1.5" r="0.45" fill="#FFFFFF" />
            <circle cx="10.2" cy="1.5" r="0.45" fill="#FFFFFF" />
            <circle cx="1.4" cy="3.5" r="0.45" fill="#FFFFFF" />
            <circle cx="3.6" cy="3.5" r="0.45" fill="#FFFFFF" />
            <circle cx="5.8" cy="3.5" r="0.45" fill="#FFFFFF" />
            <circle cx="8.0" cy="3.5" r="0.45" fill="#FFFFFF" />
            <circle cx="10.2" cy="3.5" r="0.45" fill="#FFFFFF" />
            <circle cx="1.4" cy="5.5" r="0.45" fill="#FFFFFF" />
            <circle cx="3.6" cy="5.5" r="0.45" fill="#FFFFFF" />
            <circle cx="5.8" cy="5.5" r="0.45" fill="#FFFFFF" />
            <circle cx="8.0" cy="5.5" r="0.45" fill="#FFFFFF" />
            <circle cx="10.2" cy="5.5" r="0.45" fill="#FFFFFF" />
            <circle cx="1.4" cy="7.5" r="0.45" fill="#FFFFFF" />
            <circle cx="3.6" cy="7.5" r="0.45" fill="#FFFFFF" />
            <circle cx="5.8" cy="7.5" r="0.45" fill="#FFFFFF" />
            <circle cx="8.0" cy="7.5" r="0.45" fill="#FFFFFF" />
            <circle cx="10.2" cy="7.5" r="0.45" fill="#FFFFFF" />
            <circle cx="1.4" cy="9.5" r="0.45" fill="#FFFFFF" />
            <circle cx="3.6" cy="9.5" r="0.45" fill="#FFFFFF" />
            <circle cx="5.8" cy="9.5" r="0.45" fill="#FFFFFF" />
            <circle cx="8.0" cy="9.5" r="0.45" fill="#FFFFFF" />
            <circle cx="10.2" cy="9.5" r="0.45" fill="#FFFFFF" />
        </template>
        <template v-else-if="locale === LocaleEnum.Spanish">
            <rect width="28" height="20" fill="#AA151B" />
            <rect y="5" width="28" height="10" fill="#F1BF00" />
        </template>
        <template v-else-if="locale === LocaleEnum.French">
            <rect width="28" height="20" fill="#FFFFFF" />
            <rect width="9.33" height="20" fill="#0055A4" />
            <rect x="18.67" width="9.33" height="20" fill="#EF4135" />
        </template>
        <template v-else>
            <rect width="28" height="20" fill="#FFFFFF" />
            <rect width="9.33" height="20" fill="#009246" />
            <rect x="18.67" width="9.33" height="20" fill="#CE2B37" />
        </template>
    </svg>
</template>
