<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import BrandMark from '@/components/BrandMark.vue';
import LandingAppPreview from '@/components/LandingAppPreview.vue';
import { Button } from '@/components/ui/button';
import { useShell, useTranslations } from '@/composables/useTranslations';
import { appDayYear } from '@/lib/app-day';
import { dashboard, login } from '@/routes';

const t = useTranslations();
const page = usePage();
const name = computed(() => page.props.name as string);
const isAuthenticated = computed(() => Boolean(page.props.auth.user));
const canRegister = computed(() => Boolean(page.props.canRegister));
const shell = useShell();
const footerYear = computed(() => appDayYear(shell.value.today));

const features = [
    {
        titleKey: 'feature_budget_title' as const,
        descriptionKey: 'feature_budget_description' as const,
    },
    {
        titleKey: 'feature_liquidity_title' as const,
        descriptionKey: 'feature_liquidity_description' as const,
    },
    {
        titleKey: 'feature_operations_title' as const,
        descriptionKey: 'feature_operations_description' as const,
    },
    {
        titleKey: 'feature_import_title' as const,
        descriptionKey: 'feature_import_description' as const,
    },
    {
        titleKey: 'feature_month_title' as const,
        descriptionKey: 'feature_month_description' as const,
    },
    {
        titleKey: 'feature_privacy_title' as const,
        descriptionKey: 'feature_privacy_description' as const,
    },
];

const steps = [
    {
        titleKey: 'step_1_title' as const,
        descriptionKey: 'step_1_description' as const,
    },
    {
        titleKey: 'step_2_title' as const,
        descriptionKey: 'step_2_description' as const,
    },
    {
        titleKey: 'step_3_title' as const,
        descriptionKey: 'step_3_description' as const,
    },
    {
        titleKey: 'step_4_title' as const,
        descriptionKey: 'step_4_description' as const,
    },
];
</script>

<template>
    <Head :title="name">
        <meta
            head-key="description"
            name="description"
            :content="t.landing.meta_description"
        />
    </Head>

    <div class="bg-background text-foreground min-h-screen">
        <header class="landing-bar">
            <div
                class="landing-wrap flex items-center justify-between gap-2 sm:gap-4"
            >
                <a href="#top" class="flex min-w-0 items-center gap-2">
                    <BrandMark />
                    <span class="card-title truncate">{{ name }}</span>
                </a>

                <nav class="hidden items-center gap-6 text-sm md:flex">
                    <a
                        href="#features"
                        class="text-muted-foreground hover:text-foreground transition-colors"
                    >
                        {{ t.landing.nav_features }}
                    </a>
                    <a
                        href="#how"
                        class="text-muted-foreground hover:text-foreground transition-colors"
                    >
                        {{ t.landing.nav_how }}
                    </a>
                </nav>

                <div class="flex items-center gap-2">
                    <Button v-if="isAuthenticated" as-child>
                        <Link :href="dashboard()">
                            {{ t.landing.cta_dashboard }}
                        </Link>
                    </Button>
                    <template v-else>
                        <Button as-child variant="outline">
                            <Link :href="login()">
                                {{ t.landing.cta_login }}
                            </Link>
                        </Button>
                        <Button v-if="canRegister" as-child>
                            <Link href="/register">
                                {{ t.landing.cta_register }}
                            </Link>
                        </Button>
                    </template>
                </div>
            </div>
        </header>

        <main id="top">
            <section class="landing-wrap landing-hero">
                <div class="space-y-5">
                    <h1 class="landing-hero-title">
                        {{ t.landing.hero_title }}
                    </h1>
                    <p class="lead text-muted-foreground max-w-xl">
                        {{ t.landing.hero_lead }}
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <Button
                            v-if="isAuthenticated"
                            as-child
                            class="h-control-lg"
                        >
                            <Link :href="dashboard()">
                                {{ t.landing.cta_dashboard }}
                            </Link>
                        </Button>
                        <template v-else>
                            <Button as-child class="h-control-lg">
                                <Link :href="login()">
                                    {{ t.landing.cta_login }}
                                </Link>
                            </Button>
                            <Button
                                v-if="canRegister"
                                as-child
                                variant="outline"
                                class="h-control-lg"
                            >
                                <Link href="/register">
                                    {{ t.landing.cta_register }}
                                </Link>
                            </Button>
                        </template>
                    </div>
                </div>

                <LandingAppPreview />
            </section>

            <section id="features" class="landing-section">
                <div class="landing-wrap space-y-8">
                    <div class="max-w-2xl space-y-2">
                        <h2 class="heading">
                            {{ t.landing.features_title }}
                        </h2>
                    </div>

                    <ul class="landing-grid">
                        <li v-for="feature in features" :key="feature.titleKey">
                            <h3 class="card-title">
                                {{ t.landing[feature.titleKey] }}
                            </h3>
                            <p class="text-muted-foreground mt-1 text-sm">
                                {{ t.landing[feature.descriptionKey] }}
                            </p>
                        </li>
                    </ul>
                </div>
            </section>

            <section id="how" class="landing-section">
                <div class="landing-wrap space-y-8">
                    <div class="max-w-2xl space-y-2">
                        <h2 class="heading">{{ t.landing.how_title }}</h2>
                        <p class="lead text-muted-foreground">
                            {{ t.landing.how_lead }}
                        </p>
                    </div>

                    <ol class="landing-steps">
                        <li v-for="step in steps" :key="step.titleKey">
                            <h3 class="card-title">
                                {{ t.landing[step.titleKey] }}
                            </h3>
                            <p class="text-muted-foreground mt-1 text-sm">
                                {{ t.landing[step.descriptionKey] }}
                            </p>
                        </li>
                    </ol>
                </div>
            </section>
        </main>

        <footer class="landing-foot py-6">
            <div
                class="landing-wrap text-muted-foreground flex flex-col items-start justify-between gap-4 text-sm sm:flex-row sm:items-center"
            >
                <div class="flex items-center gap-2">
                    <BrandMark />
                    <div>
                        <p class="text-foreground font-medium">{{ name }}</p>
                        <p>{{ t.landing.footer_tagline }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <Link
                        v-if="!isAuthenticated"
                        :href="login()"
                        class="hover:text-foreground transition-colors"
                    >
                        {{ t.landing.cta_login }}
                    </Link>
                    <span>© {{ footerYear }}</span>
                </div>
            </div>
        </footer>
    </div>
</template>
