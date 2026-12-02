<script setup lang="ts">
import { ArrowDownIcon, ArrowUpIcon } from '@heroicons/vue/20/solid';

import { t } from '@/lib/translations';
import { ChangeTypeEnum } from '@/types/admin/enums/ChangeTypeEnum';
import type { StatsInterface } from '@/types/admin/interfaces/StatsInterface';

defineProps<{
    stats: StatsInterface[];
}>();

const hasIncreased = (stat: StatsInterface): boolean =>
    stat.changeType === ChangeTypeEnum.Increase;

const hasDecreased = (stat: StatsInterface): boolean =>
    stat.changeType === ChangeTypeEnum.Decrease;

// A card with a change compares with the thirty days before; the one without says out of how many.
const previousLabel = (stat: StatsInterface): string =>
    stat.change === null
        ? t('admin.dashboard.from', { stat: stat.previousStat })
        : t('admin.dashboard.versus', { stat: stat.previousStat });

const changeLabel = (stat: StatsInterface): string => {
    if (hasIncreased(stat)) {
        return t('admin.dashboard.increased_by');
    }

    if (hasDecreased(stat)) {
        return t('admin.dashboard.decreased_by');
    }

    return t('admin.dashboard.unchanged');
};

const changeClasses = (stat: StatsInterface): string => {
    if (hasIncreased(stat)) {
        return 'bg-green-100 text-green-800 dark:bg-green-400/10 dark:text-green-400';
    }

    if (hasDecreased(stat)) {
        return 'bg-red-100 text-red-800 dark:bg-red-400/10 dark:text-red-400';
    }

    return 'bg-ink/10 text-shade-200';
};
</script>

<template>
    <div>
        <h3 class="ml-2 text-base font-semibold text-ink">
            {{ t('admin.dashboard.last_30_days') }}
        </h3>
        <dl
            class="mt-5 grid grid-cols-1 divide-ink/10 overflow-hidden rounded-lg bg-shade-800/75 md:grid-cols-3 md:divide-x md:divide-y-0"
        >
            <div
                v-for="stat in stats"
                :key="stat.name"
                class="px-4 py-5 sm:p-6"
            >
                <dt class="text-base font-normal text-shade-100">
                    {{ stat.name }}
                </dt>
                <dd
                    class="mt-1 flex items-baseline justify-between md:block lg:flex"
                >
                    <div
                        class="flex items-baseline text-2xl font-semibold text-purple-600 dark:text-purple-400"
                    >
                        {{ stat.stat }}
                        <span class="ml-2 text-sm font-medium text-shade-400">{{
                            previousLabel(stat)
                        }}</span>
                    </div>

                    <div
                        v-if="stat.change !== null"
                        :class="[
                            changeClasses(stat),
                            'inline-flex items-baseline rounded-full px-2.5 py-0.5 text-sm font-medium md:mt-2 lg:mt-0',
                        ]"
                    >
                        <ArrowUpIcon
                            v-if="hasIncreased(stat)"
                            class="mr-0.5 -ml-1 size-5 shrink-0 self-center text-green-800 dark:text-green-400"
                            aria-hidden="true"
                        />
                        <ArrowDownIcon
                            v-else-if="hasDecreased(stat)"
                            class="mr-0.5 -ml-1 size-5 shrink-0 self-center text-red-800 dark:text-red-400"
                            aria-hidden="true"
                        />
                        <span class="sr-only">{{ changeLabel(stat) }}</span>
                        {{ stat.change }}
                    </div>
                </dd>
            </div>
        </dl>
    </div>
</template>
