<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import {
    ArrowRight,
    CheckCheck,
    Eye,
    FileLock2,
    MailCheck,
    ShieldCheck,
    Sparkles,
    Zap,
} from 'lucide-vue-next'
import AppLayout from '@/layouts/AppLayout.vue'
import { dashboard } from '@/routes'
import * as transfer from '@/routes/transfer'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
]

const highlights = [
    {
        title: 'Recipient-specific links',
        description:
            'Each recipient gets an isolated access path instead of one shared download screen.',
        icon: FileLock2,
    },
    {
        title: 'Inbox proof',
        description:
            'The access code is delivered to the same mailbox that owns the secure link.',
        icon: MailCheck,
    },
    {
        title: 'Visible attribution',
        description:
            'Every downloaded page carries the intended recipient identity on the document itself.',
        icon: ShieldCheck,
    },
]

const statCards = [
    {
        label: 'Access architecture',
        value: 'One recipient, one secure path',
        note: 'No shared download URL between people in the same send.',
    },
    {
        label: 'Proof before download',
        value: 'Mailbox challenge',
        note: 'A forwarded link alone is not enough to get the file.',
    },
    {
        label: 'Delivery evidence',
        value: 'Watermarked PDF output',
        note: 'The generated copy identifies exactly who received it.',
    },
]

const workflow = [
    'Upload one source PDF and define the recipient list.',
    'Generate a unique secure URL for every recipient record.',
    'Send a one-time access code to the intended mailbox.',
    'Render the final PDF with recipient-specific watermarking.',
]

const operationalSignals = [
    'Built for legal packs, contracts, board materials, and controlled external sharing.',
    'Keeps the sender workflow simple while hardening the recipient experience.',
    'Feels lightweight for the user, but produces stronger attribution for the business.',
]
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="relative flex h-full flex-1 flex-col gap-6 overflow-hidden bg-[#f2ece4] p-4 md:p-6">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-[radial-gradient(circle_at_top,_rgba(249,115,22,0.18),_transparent_58%)]" />

            <section class="relative overflow-hidden rounded-[2.2rem] border border-black/10 bg-[#09090b] text-white shadow-[0_45px_120px_rgba(15,23,42,0.2)]">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.32),_transparent_26%),radial-gradient(circle_at_85%_20%,_rgba(245,158,11,0.14),_transparent_24%),linear-gradient(135deg,_rgba(255,255,255,0.02),_transparent_40%)]" />
                <div class="absolute -left-10 bottom-8 h-48 w-48 rounded-full border border-white/10" />
                <div class="absolute right-10 top-8 h-64 w-64 rounded-full border border-orange-400/15" />
                <div class="absolute inset-y-0 left-[57%] hidden w-px bg-gradient-to-b from-transparent via-white/10 to-transparent xl:block" />

                <div class="relative grid gap-8 px-6 py-7 md:px-10 md:py-10 xl:grid-cols-[1.15fr_0.85fr]">
                    <div class="max-w-4xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/6 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.28em] text-orange-200 backdrop-blur">
                            <Sparkles class="h-3.5 w-3.5" />
                            Controlled document delivery
                        </div>

                        <div class="mt-8 grid gap-5 md:grid-cols-[1fr_auto] md:items-start">
                            <div>
                                <h1 class="max-w-3xl text-4xl font-semibold tracking-[-0.05em] text-white md:text-6xl">
                                    Secure transfer that feels premium before the first click.
                                </h1>
                                <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300 md:text-lg">
                                    One source PDF. Multiple recipients. Separate access paths, inbox verification, and a personalized final document that shows exactly who the copy belongs to.
                                </p>
                            </div>

                            <div class="rounded-[1.8rem] border border-white/10 bg-white/6 p-5 backdrop-blur md:w-[250px]">
                                <p class="text-xs uppercase tracking-[0.24em] text-slate-400">
                                    Delivery stance
                                </p>
                                <p class="mt-4 text-3xl font-semibold tracking-tight text-white">
                                    Private by recipient
                                </p>
                                <div class="mt-5 space-y-2.5 text-sm text-slate-300">
                                    <div class="flex items-center gap-2">
                                        <CheckCheck class="h-4 w-4 text-orange-300" />
                                        No visible shared download path
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <CheckCheck class="h-4 w-4 text-orange-300" />
                                        Verification before PDF generation
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <CheckCheck class="h-4 w-4 text-orange-300" />
                                        Traceable copy after download
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            <Link
                                :href="transfer.index()"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-orange-500 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-400"
                            >
                                Compose secure transfer
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                            <Link
                                :href="dashboard()"
                                class="inline-flex items-center justify-center rounded-full border border-white/12 bg-white/6 px-6 py-3.5 text-sm font-semibold text-white/90 transition hover:bg-white/10"
                            >
                                Stay on overview
                            </Link>
                        </div>

                        <div class="mt-10 grid gap-3 lg:grid-cols-3">
                            <div
                                v-for="item in highlights"
                                :key="item.title"
                                class="rounded-[1.6rem] border border-white/10 bg-white/5 p-5 backdrop-blur-sm"
                            >
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 text-orange-200">
                                    <component :is="item.icon" class="h-5 w-5" />
                                </div>
                                <h3 class="mt-4 text-base font-semibold text-white">
                                    {{ item.title }}
                                </h3>
                                <p class="mt-2 text-sm leading-6 text-slate-300">
                                    {{ item.description }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 self-stretch">
                        <div
                            v-for="card in statCards"
                            :key="card.label"
                            class="rounded-[1.9rem] border border-white/10 bg-[linear-gradient(135deg,rgba(255,255,255,0.08),rgba(255,255,255,0.03))] p-6 backdrop-blur-sm"
                        >
                            <p class="text-xs uppercase tracking-[0.24em] text-slate-400">
                                {{ card.label }}
                            </p>
                            <p class="mt-3 text-2xl font-semibold tracking-tight text-white">
                                {{ card.value }}
                            </p>
                            <p class="mt-3 max-w-sm text-sm leading-6 text-slate-300">
                                {{ card.note }}
                            </p>
                        </div>

                        <div class="rounded-[1.9rem] border border-orange-300/20 bg-orange-500/8 p-6">
                            <p class="flex items-center gap-2 text-xs uppercase tracking-[0.24em] text-orange-200">
                                <Zap class="h-3.5 w-3.5" />
                                Product signal
                            </p>
                            <p class="mt-4 text-xl font-semibold text-white">
                                Not just “send attachment”, but “send evidence-bearing delivery”.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 xl:grid-cols-[0.9fr_1.1fr]">
                <article class="rounded-[2rem] border border-black/5 bg-[linear-gradient(180deg,#fffdfa_0%,#fff7ec_100%)] p-6 shadow-[0_18px_45px_rgba(15,23,42,0.06)] md:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                                Runtime choreography
                            </p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">
                                What the system does once send is pressed.
                            </h2>
                        </div>
                        <div class="hidden rounded-full bg-orange-100 p-3 text-orange-600 md:flex">
                            <Zap class="h-5 w-5" />
                        </div>
                    </div>

                    <div class="mt-8 space-y-4">
                        <div
                            v-for="(step, index) in workflow"
                            :key="step"
                            class="relative overflow-hidden rounded-[1.6rem] border border-orange-100 bg-white px-5 py-5 shadow-sm"
                        >
                            <div class="absolute inset-y-0 left-0 w-1 rounded-full bg-gradient-to-b from-orange-400 to-amber-300" />
                            <div class="flex items-start gap-4 pl-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-slate-950 text-sm font-semibold text-white">
                                    {{ index + 1 }}
                                </div>
                                <p class="pt-1 text-sm leading-7 text-slate-700">
                                    {{ step }}
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="rounded-[2rem] border border-black/5 bg-white p-6 shadow-[0_18px_45px_rgba(15,23,42,0.06)] md:p-8">
                    <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                                Recipient proof
                            </p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">
                                The final document already carries context.
                            </h2>
                        </div>
                        <div class="rounded-full border border-orange-200 bg-orange-50 px-4 py-2 text-sm font-medium text-orange-700">
                            Authorized recipient: mra@company.com
                        </div>
                    </div>

                    <div class="mt-8 rounded-[1.9rem] bg-[#0d1117] p-4 md:p-6">
                        <div class="rounded-[1.5rem] bg-[linear-gradient(180deg,#ffffff_0%,#fff8ef_100%)] p-6 shadow-[0_24px_60px_rgba(15,23,42,0.16)]">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-400">
                                <span class="rounded-full bg-slate-100 px-3 py-1">Secure transfer</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1">Recipient bound</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1">PDF only</span>
                            </div>

                            <div class="mt-8 grid gap-5 xl:grid-cols-[1.05fr_0.95fr]">
                                <div>
                                    <h3 class="text-3xl font-semibold tracking-tight text-slate-950">
                                        Investor Update / Q1-2026
                                    </h3>
                                    <p class="mt-4 max-w-xl text-sm leading-7 text-slate-600">
                                        The output is generated only after mailbox verification, then stamped so downstream recipients can see who the issued copy belongs to.
                                    </p>
                                </div>

                                <div class="rounded-[1.5rem] border border-slate-200 bg-white/90 p-5">
                                    <p class="text-xs uppercase tracking-[0.22em] text-slate-400">
                                        Verification snapshot
                                    </p>
                                    <div class="mt-4 grid gap-4">
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Mailbox</p>
                                            <p class="mt-1 text-lg font-semibold text-slate-950">mra@company.com</p>
                                        </div>
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Status</p>
                                            <p class="mt-1 text-lg font-semibold text-emerald-600">Verification passed</p>
                                        </div>
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Output mode</p>
                                            <p class="mt-1 text-lg font-semibold text-slate-950">Personalized PDF render</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 rounded-[1.4rem] border border-dashed border-orange-200 bg-orange-50 px-4 py-5 text-center text-sm font-medium text-orange-700">
                                Watermark on every page: Authorized recipient mra@company.com
                            </div>
                        </div>
                    </div>
                </article>
            </section>

            <section class="grid gap-4 lg:grid-cols-[1.1fr_0.9fr]">
                <article class="rounded-[2rem] border border-black/5 bg-white p-6 shadow-[0_18px_45px_rgba(15,23,42,0.06)] md:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                                Sender experience
                            </p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">
                                Business-friendly on the surface, stricter underneath.
                            </h2>
                        </div>
                        <div class="hidden rounded-full bg-slate-100 p-3 text-slate-700 md:flex">
                            <Eye class="h-5 w-5" />
                        </div>
                    </div>

                    <div class="mt-8 grid gap-4 md:grid-cols-3">
                        <article
                            v-for="item in highlights"
                            :key="`${item.title}-secondary`"
                            class="rounded-[1.6rem] bg-[#f7f1e8] p-5"
                        >
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-orange-600 shadow-sm">
                                <component :is="item.icon" class="h-5 w-5" />
                            </div>
                            <h3 class="mt-4 text-base font-semibold text-slate-950">
                                {{ item.title }}
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                {{ item.description }}
                            </p>
                        </article>
                    </div>
                </article>

                <article class="rounded-[2rem] border border-black/5 bg-[#111111] p-6 text-white shadow-[0_18px_45px_rgba(15,23,42,0.06)] md:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-300">
                        Why it lands
                    </p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight">
                        Controlled sharing without making people feel punished.
                    </h2>
                    <div class="mt-6 space-y-3">
                        <div
                            v-for="point in operationalSignals"
                            :key="point"
                            class="rounded-[1.4rem] border border-white/10 bg-white/5 px-4 py-4 text-sm leading-6 text-slate-200"
                        >
                            {{ point }}
                        </div>
                    </div>

                    <Link
                        :href="transfer.index()"
                        class="mt-8 inline-flex items-center gap-2 rounded-full bg-orange-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-400"
                    >
                        Start sender flow
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </article>
            </section>
        </div>
    </AppLayout>
</template>
