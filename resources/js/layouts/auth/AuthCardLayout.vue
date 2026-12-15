<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { Component } from 'vue';
import BrandMark from '@/components/BrandMark.vue';
import { useShell, useTranslations } from '@/composables/useTranslations';
import { appDayYear } from '@/lib/app-day';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
    icon?: Component;
}>();

const t = useTranslations();
const name = usePage().props.name;
const shell = useShell();
const year = computed(() => appDayYear(shell.value.today));
</script>

<template>
    <div class="auth-shell">
        <aside class="auth-aside">
            <Link :href="home()" class="flex items-center gap-2">
                <BrandMark />
                <strong class="font-semibold">{{ name }}</strong>
            </Link>

            <div class="auth-pitch">
                <p>{{ t.auth.aside.tagline }}</p>
            </div>

            <p class="auth-legal">
                {{ t.auth.aside.legal.replace(':year', String(year)) }}
            </p>
        </aside>

        <main class="auth-main">
            <div class="auth-card">
                <div class="auth-card-head">
                    <div v-if="icon" class="auth-card-icon">
                        <component
                            :is="icon"
                            class="size-5"
                            aria-hidden="true"
                        />
                    </div>
                    <h1 class="page-title">{{ title }}</h1>
                    <p class="meta">{{ description }}</p>
                </div>
                <div class="auth-card-body">
                    <slot />
                </div>
                <div id="auth-card-foot" class="auth-card-foot empty:hidden" />
            </div>
        </main>
    </div>
</template>
