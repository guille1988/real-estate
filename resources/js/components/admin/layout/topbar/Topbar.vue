<script setup lang="ts">
import { Bars3Icon } from '@heroicons/vue/24/outline';

import AppearanceController from '@/actions/App/Http/Controllers/Admin/AppearanceController';
import UserMenu from '@/components/admin/layout/topbar/user-menu/UserMenu.vue';
import AppearanceSwitcher from '@/components/shared/appearance/AppearanceSwitcher.vue';
import LocaleSwitcher from '@/components/shared/locale/LocaleSwitcher.vue';
import { t } from '@/lib/translations';
import { update } from '@/routes/admin/locale';

defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{ (e: 'update:open', value: boolean): void }>();
const emitOpen = (): void => emit('update:open', true);
</script>

<template>
    <div
        class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-ink/10 bg-shade-900 px-4 sm:gap-x-6 sm:px-6 lg:px-8"
    >
        <button
            type="button"
            class="-m-2.5 p-2.5 text-shade-400 hover:text-ink lg:hidden"
            @click="emitOpen()"
        >
            <span class="sr-only">{{ t('admin.sidebar.open') }}</span>
            <Bars3Icon class="size-6" aria-hidden="true" />
        </button>

        <div class="h-6 w-px bg-ink/10 lg:hidden" aria-hidden="true" />

        <div class="flex flex-1 justify-end gap-x-4 self-stretch lg:gap-x-6">
            <div class="flex items-center gap-x-4 lg:gap-x-6">
                <div class="flex items-center gap-x-1">
                    <AppearanceSwitcher
                        :url="AppearanceController.update.url()"
                    />
                    <LocaleSwitcher :url="update.url()" />
                </div>
                <div
                    class="hidden lg:block lg:h-6 lg:w-px lg:bg-shade-100/10"
                    aria-hidden="true"
                />
                <UserMenu />
            </div>
        </div>
    </div>
</template>
