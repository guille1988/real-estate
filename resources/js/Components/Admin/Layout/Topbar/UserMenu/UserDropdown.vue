<template>
    <MenuItems
        class="absolute right-0 z-10 mt-2.5 w-32 origin-top-right rounded-md bg-gray-800 py-2 outline -outline-offset-1 outline-white/10"
    >
        <MenuItem
            v-for="item in userDropdown"
            :key="item.name"
            v-slot="{ active }"
        >
            <template v-if="isGetMethod(item.method)">
                <Link
                    :href="item.route"
                    :class="[
                        active ? 'bg-white/5 outline-hidden' : '',
                        'block px-3 py-1 text-sm/6 text-white',
                    ]"
                    >{{ item.name }}
                </Link>
            </template>
            <template v-else>
                <button
                    type="button"
                    :class="[
                        active ? 'bg-white/5 outline-hidden' : '',
                        'block w-full px-3 py-1 text-left text-sm/6 text-white',
                    ]"
                    @click="submit(item)"
                >
                    {{ item.name }}
                </button>
            </template>
        </MenuItem>
    </MenuItems>
</template>

<script setup lang="ts">
import { MenuItem, MenuItems } from '@headlessui/vue';
import { Link, router } from '@inertiajs/vue3';

import LoginController from '@/Routes/actions/App/Http/Controllers/Admin/LoginController';
import ProfileController from '@/Routes/actions/App/Http/Controllers/Admin/ProfileController';
import { FormMethodEnum } from '@/Types/Admin/Enums/FormMethodEnum';
import type { UserDropdownInterface } from '@/Types/Admin/Interfaces/UserDropdownInterface';

const userDropdown: UserDropdownInterface[] = [
    {
        name: 'Your profile',
        route: ProfileController.edit.url(),
    },
    {
        name: 'Sign out',
        route: LoginController.destroy.url(),
        method: FormMethodEnum.Delete,
    },
];

const isGetMethod = (method?: FormMethodEnum): boolean => {
    return (method ?? FormMethodEnum.Get) === FormMethodEnum.Get;
};

const routeHandlers: Record<FormMethodEnum, (route: string) => void> = {
    [FormMethodEnum.Get]: (route: string) => router.get(route),
    [FormMethodEnum.Post]: (route: string) => router.post(route),
    [FormMethodEnum.Put]: (route: string) => router.put(route),
    [FormMethodEnum.Patch]: (route: string) => router.patch(route),
    [FormMethodEnum.Delete]: (route: string) => router.delete(route),
};

const submit = (item: UserDropdownInterface): void => {
    routeHandlers[item.method ?? FormMethodEnum.Post](item.route);
};
</script>
