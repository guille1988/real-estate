<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import type { ComputedRef, Ref, ShallowRef } from 'vue';
import {
    computed,
    onBeforeUnmount,
    onMounted,
    ref,
    useAttrs,
    useTemplateRef,
} from 'vue';

import { loadTurnstile } from '@/lib/captcha';

const { error }: { error?: string | undefined } = defineProps<{
    error?: string | undefined;
}>();

const token = defineModel<string>({ default: '' });

// The classes a form gives the widget (its spacing) apply only while it shows something.
defineOptions({ inheritAttrs: false });

const attrs = useAttrs();

const page = usePage();

const container: Readonly<ShallowRef<HTMLDivElement | null>> =
    useTemplateRef('container');

const isUnavailable: Ref<boolean> = ref<boolean>(false);

const isAskingThePerson: Ref<boolean> = ref<boolean>(false);

const unavailableMessage: string =
    'The verification service is not answering. Please try again in a few minutes.';

// The answer of the backend wins; until there is one, a widget that could not load says so.
const message: ComputedRef<string | undefined> = computed(
    (): string | undefined => {
        if (error !== undefined) {
            return error;
        }

        return isUnavailable.value ? unavailableMessage : undefined;
    },
);

// Hidden, the widget takes no room, so the form looks the same as without it.
const isShown: ComputedRef<boolean> = computed(
    (): boolean => isAskingThePerson.value || message.value !== undefined,
);

let widgetId: string | undefined;

const removeWidget = (): void => {
    if (widgetId !== undefined) {
        window.turnstile?.remove(widgetId);
        widgetId = undefined;
    }
};

const renderWidget = async (): Promise<void> => {
    const turnstile = await loadTurnstile();

    if (container.value === null) {
        return;
    }

    removeWidget();
    token.value = '';
    isUnavailable.value = false;
    isAskingThePerson.value = false;

    widgetId = turnstile.render(container.value, {
        sitekey: page.props.captchaSiteKey,
        theme: 'dark',
        size: 'compact',
        appearance: 'interaction-only',
        'response-field': false,
        callback: (newToken: string): void => {
            token.value = newToken;
        },
        'expired-callback': (): void => {
            token.value = '';
        },
        'error-callback': (): void => {
            token.value = '';
        },
        'before-interactive-callback': (): void => {
            isAskingThePerson.value = true;
        },
    });
};

// Without the script there is no token: the person is told now, not only once the form is refused.
const showWidget = (): void => {
    renderWidget().catch((): void => {
        token.value = '';
        isUnavailable.value = true;
    });
};

// A token is spent by the request that carries it, so every answer asks for a new one.
const reset = (): void => {
    token.value = '';
    isAskingThePerson.value = false;

    if (widgetId !== undefined) {
        window.turnstile?.reset(widgetId);
    }
};

defineExpose({ reset });

onMounted(showWidget);
onBeforeUnmount(removeWidget);
</script>

<template>
    <div
        class="flex flex-col items-center gap-2"
        :class="isShown ? attrs.class : undefined"
    >
        <!-- A form shrinks the box of Cloudflare, and only it, by setting --captcha-scale. -->
        <div
            ref="container"
            class="origin-top scale-(--captcha-scale)"
            data-test="captcha"
        />
        <input type="hidden" name="captchaToken" :value="token" />
        <p
            v-if="message"
            class="max-w-60 text-center text-sm text-red-500 dark:text-red-400"
        >
            {{ message }}
        </p>
    </div>
</template>
