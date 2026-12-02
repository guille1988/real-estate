<script setup lang="ts">
import type { InertiaForm } from '@inertiajs/vue3';
import { Link, useForm } from '@inertiajs/vue3';

import HomeController from '@/actions/App/Http/Controllers/HomeController';
import EmailIcon from '@/components/icons/EmailIcon.vue';
import RealEstateIcon from '@/components/icons/RealEstateIcon.vue';
import SendIcon from '@/components/icons/SendIcon.vue';
import FooterCategory from '@/components/layout/footer/FooterCategory.vue';
import FooterSocialLink from '@/components/layout/footer/FooterSocialLink.vue';
import CaptchaWidget from '@/components/shared/captcha/CaptchaWidget.vue';
import { appName } from '@/lib/appName';
import { clearErrorsLater } from '@/lib/errorHandling';
import { sectionUrl } from '@/lib/section';
import { t } from '@/lib/translations';
import { SocialLinkIconEnum } from '@/types/app/enums/SocialLinkIconEnum';
import type { FooterCategoryInterface } from '@/types/app/interfaces/FooterCategoryInterface';
import type { SocialLinkInterface } from '@/types/app/interfaces/SocialLinkInterface';

const footerCategories: FooterCategoryInterface[] = [
    {
        id: 1,
        title: 'layout.footer.home.title',
        links: [
            {
                id: 1,
                text: 'layout.footer.home.featured_properties',
                url: sectionUrl('featured-properties'),
            },
            {
                id: 2,
                text: 'layout.footer.home.testimonials',
                url: sectionUrl('testimonials'),
            },
            {
                id: 3,
                text: 'layout.footer.home.faq',
                url: sectionUrl('faq'),
            },
        ],
    },
    {
        id: 2,
        title: 'layout.footer.about.title',
        links: [
            {
                id: 1,
                text: 'layout.footer.about.journey',
                url: sectionUrl('journey'),
            },
            {
                id: 2,
                text: 'layout.footer.about.values',
                url: sectionUrl('values'),
            },
            {
                id: 3,
                text: 'layout.footer.about.achievements',
                url: sectionUrl('achievements'),
            },
            {
                id: 4,
                text: 'layout.footer.about.experience',
                url: sectionUrl('navigating-experience'),
            },
            {
                id: 5,
                text: 'layout.footer.about.clients',
                url: sectionUrl('clients'),
            },
        ],
    },
    {
        id: 3,
        title: 'layout.footer.properties.title',
        links: [
            {
                id: 1,
                text: 'layout.footer.properties.search',
                url: sectionUrl('search-property'),
            },
            {
                id: 2,
                text: 'layout.footer.properties.make_it_happen',
                url: sectionUrl('make-it-happen'),
            },
        ],
    },
    {
        id: 4,
        title: 'layout.footer.services.title',
        links: [
            {
                id: 1,
                text: 'layout.footer.services.elevate_experience',
                url: sectionUrl('elevate-experience'),
            },
            {
                id: 2,
                text: 'layout.footer.services.property_value',
                url: sectionUrl('unlock-property-value'),
            },
            {
                id: 3,
                text: 'layout.footer.services.property_management',
                url: sectionUrl('effortless-property-management'),
            },
            {
                id: 4,
                text: 'layout.footer.services.smart_investments',
                url: sectionUrl('smart-investments'),
            },
        ],
    },
    {
        id: 5,
        title: 'layout.footer.contact.title',
        links: [
            {
                id: 1,
                text: 'layout.footer.contact.form',
                url: sectionUrl('lets-connect'),
            },
            {
                id: 2,
                text: 'layout.footer.contact.offices',
                url: sectionUrl('office-locations'),
            },
        ],
    },
];

import { ref, type Ref, type ShallowRef, useTemplateRef } from 'vue';
import { toast } from 'vue3-toastify';

import SubscriberController from '@/actions/App/Http/Controllers/SubscriberController';

const disableButton: Ref<boolean> = ref<boolean>(false);

const form: InertiaForm<{ email: string; captchaToken: string }> = useForm<{
    email: string;
    captchaToken: string;
}>({
    email: '',
    captchaToken: '',
});

const captcha: Readonly<ShallowRef<InstanceType<typeof CaptchaWidget> | null>> =
    useTemplateRef('captcha');

const submit = (): void => {
    disableButton.value = true;

    form.post(SubscriberController.url(), {
        preserveScroll: true,
        onSuccess: (): void => {
            form.reset();
            toast.success(t('layout.footer.newsletter.subscribed'));
        },
        onError: (): void => {
            clearErrorsLater(form);
        },
        onFinish: (): void => {
            captcha.value?.reset();

            setTimeout((): void => {
                disableButton.value = false;
            }, 4000);
        },
    });
};

const socialLinks: SocialLinkInterface[] = [
    {
        id: 1,
        icon: SocialLinkIconEnum.Facebook,
        label: 'Facebook',
        url: 'https://www.facebook.com',
    },
    {
        id: 2,
        icon: SocialLinkIconEnum.Linkedin,
        label: 'LinkedIn',
        url: 'https://www.linkedin.com',
    },
    {
        id: 3,
        icon: SocialLinkIconEnum.X,
        label: 'X',
        url: 'https://www.x.com',
    },
    {
        id: 4,
        icon: SocialLinkIconEnum.Youtube,
        label: 'YouTube',
        url: 'https://www.youtube.com',
    },
];
</script>

<template>
    <section class="bg-canvas py-8">
        <div class="container mx-auto px-8 pt-8">
            <div
                class="flex flex-col items-start justify-between space-y-6 lg:flex-row lg:items-center lg:space-y-0"
            >
                <div class="max-w-2xl">
                    <h2 class="mb-4 text-3xl font-bold text-ink">
                        {{ t('layout.footer.cta.title') }}
                    </h2>
                    <p class="text-shade-400">
                        {{ t('layout.footer.cta.description') }}
                    </p>
                </div>
                <div class="mt-4 pr-8 lg:mt-0">
                    <Link prefetch :href="sectionUrl('search-property')">
                        <button
                            class="rounded-lg bg-purple-600 px-6 py-3 font-medium text-white hover:bg-purple-700"
                        >
                            {{ t('layout.footer.cta.button') }}
                        </button>
                    </Link>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-canvas py-8">
        <div class="container mx-auto px-8">
            <div class="mb-12 grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="flex flex-col space-y-8 md:col-span-3 md:pr-4">
                    <Link
                        prefetch
                        :href="HomeController.url()"
                        class="flex items-center"
                    >
                        <RealEstateIcon :width="32" :height="32" class="mr-2" />
                        <span
                            class="text-xl font-bold whitespace-nowrap text-ink"
                            >{{ appName }}</span
                        >
                    </Link>

                    <div
                        class="relative w-full md:w-[150%] md:max-w-[calc(100%+2rem)] md:pr-4"
                    >
                        <div
                            class="relative flex flex-col items-start sm:flex-row md:flex-col"
                        >
                            <form
                                @submit.prevent="submit()"
                                class="relative w-full sm:min-w-0 sm:flex-1"
                            >
                                <input
                                    type="email"
                                    name="email"
                                    v-model="form.email"
                                    :placeholder="
                                        t(
                                            'layout.footer.newsletter.placeholder',
                                        )
                                    "
                                    class="w-full rounded border border-shade-700 bg-transparent py-2 pr-12 pl-8 text-sm text-ink placeholder:text-ellipsis placeholder:text-shade-400 sm:text-xs md:text-sm"
                                    :aria-label="
                                        t('layout.footer.newsletter.email')
                                    "
                                />
                                <span
                                    class="pointer-events-none absolute top-1/2 left-2 -translate-y-1/2 text-shade-400"
                                >
                                    <EmailIcon class="mr-2 h-4 w-4 text-ink" />
                                </span>
                                <button
                                    type="submit"
                                    :aria-label="
                                        t('layout.footer.newsletter.subscribe')
                                    "
                                    class="absolute top-1/2 right-2 flex h-4 w-4 -translate-y-1/2 items-center justify-center leading-none text-ink"
                                    :disabled="disableButton"
                                    :class="{
                                        'cursor-not-allowed opacity-50':
                                            disableButton,
                                    }"
                                >
                                    <SendIcon
                                        class="lucide lucide-send h-4 w-4"
                                    />
                                </button>
                            </form>
                            <CaptchaWidget
                                ref="captcha"
                                v-model="form.captchaToken"
                                :error="form.errors.captchaToken"
                                class="mt-3 max-sm:self-center min-[1440px]:absolute min-[1440px]:top-0 min-[1440px]:left-[calc(100%+0.75rem)] min-[1440px]:mt-0 min-[1440px]:w-30 min-[1440px]:[--captcha-scale:0.8] sm:max-md:mt-0 sm:max-md:ml-3 2xl:w-37.5 2xl:[--captcha-scale:1]"
                            />
                        </div>
                        <p
                            v-if="form.errors.email"
                            class="mt-2 text-sm text-red-500 dark:text-red-400"
                        >
                            {{ form.errors.email }}
                        </p>
                    </div>
                </div>

                <div class="md:col-span-9 md:flex md:justify-end">
                    <div
                        class="grid grid-cols-1 gap-8 md:grid-cols-3 lg:grid-cols-5"
                    >
                        <FooterCategory
                            v-for="footerCategory in footerCategories"
                            :key="footerCategory.id"
                            :category="footerCategory"
                        />
                    </div>
                </div>
            </div>

            <div
                class="flex flex-col items-center justify-between border-t border-shade-800 pt-6 md:flex-row"
            >
                <div
                    class="flex flex-col items-center space-y-2 md:flex-row md:items-start md:space-y-0 md:space-x-4"
                >
                    <p class="text-sm text-shade-400">
                        {{ t('layout.footer.rights', { year: 2025 }) }}
                    </p>
                </div>

                <div class="mt-4 flex space-x-4 md:mt-0">
                    <FooterSocialLink
                        v-for="socialLink in socialLinks"
                        :key="socialLink.id"
                        :social-link="socialLink"
                    />
                </div>
            </div>
        </div>
    </footer>
</template>
