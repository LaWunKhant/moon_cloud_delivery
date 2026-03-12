<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Eye,
    FileLock2,
    MailCheck,
    ShieldCheck,
    Sparkles,
} from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import * as transfer from '@/routes/transfer';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
];

const highlights = [
    {
        title: 'Recipient-specific links',
        description: 'Every recipient gets a unique URL instead of sharing one download page.',
        icon: FileLock2,
    },
    {
        title: 'Inbox verification',
        description: 'A one-time code is sent to the intended recipient before the PDF can be downloaded.',
        icon: MailCheck,
    },
    {
        title: 'Personalized watermark',
        description: 'Each generated PDF copy is stamped with the recipient email for traceability.',
        icon: ShieldCheck,
    },
];

const statCards = [
    {
        label: 'Delivery model',
        value: '1 link / 1 recipient',
        note: 'No shared access URL between Mr. A and Mr. B.',
    },
    {
        label: 'Verification',
        value: 'Inbox code challenge',
        note: 'The final download depends on a code sent to the intended mailbox.',
    },
    {
        label: 'Final output',
        value: 'Recipient watermarked PDF',
        note: 'Each downloaded copy carries the recipient email on every page.',
    },
];

const workflow = [
    'Sender uploads one PDF and enters multiple recipients.',
    'The system issues a unique secure link for each recipient.',
    'The recipient requests a one-time code in their own inbox.',
    'The downloaded PDF is rendered with their email watermark only.',
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 bg-[#f6f3ee] p-4 md:p-6">
            <section class="relative overflow-hidden rounded-[2rem] border border-black/5 bg-[#111111] text-white shadow-[0_30px_80px_rgba(15,23,42,0.16)]">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.35),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(245,158,11,0.18),_transparent_30%)]" />
                <div class="absolute -right-24 top-10 h-64 w-64 rounded-full border border-white/10" />
                <div class="absolute right-14 top-24 h-40 w-40 rounded-full border border-orange-400/20" />

                <div class="relative grid gap-10 px-6 py-8 md:px-10 md:py-10 xl:grid-cols-[1.2fr_0.8fr]">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-1.5 text-xs font-medium uppercase tracking-[0.24em] text-orange-200">
                            <Sparkles class="h-3.5 w-3.5" />
                            Personalized secure delivery
                        </div>
                        <h1 class="mt-6 max-w-3xl text-4xl font-semibold tracking-[-0.04em] text-white md:text-5xl">
                            A download experience that knows exactly who the file belongs to.
                        </h1>
                        <p class="mt-5 max-w-2xl text-base leading-7 text-slate-300">
                            Build the same recipient-specific flow your team described: one sender, many recipients, one PDF source, but a separate secure path and separate watermarked output for every person.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            <Link
                                :href="transfer.index()"
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-orange-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-orange-400"
                            >
                                Launch secure transfer
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                            <Link
                                :href="dashboard()"
                                class="inline-flex items-center justify-center rounded-full border border-white/15 bg-white/5 px-6 py-3 text-sm font-semibold text-white/90 transition hover:bg-white/10"
                            >
                                Stay on overview
                            </Link>
                        </div>
                    </div>

                    <div class="grid gap-3 self-end">
                        <div
                            v-for="card in statCards"
                            :key="card.label"
                            class="rounded-[1.6rem] border border-white/10 bg-white/5 p-5 backdrop-blur-sm"
                        >
                            <p class="text-xs uppercase tracking-[0.22em] text-slate-400">
                                {{ card.label }}
                            </p>
                            <p class="mt-3 text-2xl font-semibold tracking-tight text-white">
                                {{ card.value }}
                            </p>
                            <p class="mt-2 text-sm leading-6 text-slate-300">
                                {{ card.note }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 lg:grid-cols-[0.95fr_1.05fr]">
                <article class="rounded-[2rem] border border-black/5 bg-white p-6 shadow-sm md:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                                Sender experience
                            </p>
                            <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-950">
                                Clean enough for daily business use.
                            </h2>
                        </div>
                        <div class="hidden rounded-full bg-orange-50 p-3 text-orange-600 md:flex">
                            <Eye class="h-5 w-5" />
                        </div>
                    </div>

                    <div class="mt-8 grid gap-4 md:grid-cols-3">
                        <article
                            v-for="item in highlights"
                            :key="item.title"
                            class="rounded-[1.5rem] bg-[#f8f5f0] p-5"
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

                <article class="rounded-[2rem] border border-black/5 bg-[#fffaf2] p-6 shadow-sm md:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                        Runtime flow
                    </p>
                    <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-950">
                        What happens after the sender clicks “send”.
                    </h2>

                    <div class="mt-8 space-y-4">
                        <div
                            v-for="(step, index) in workflow"
                            :key="step"
                            class="flex items-start gap-4 rounded-[1.5rem] border border-orange-100 bg-white px-4 py-4"
                        >
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-950 text-sm font-semibold text-white">
                                {{ index + 1 }}
                            </div>
                            <p class="pt-1 text-sm leading-6 text-slate-700">
                                {{ step }}
                            </p>
                        </div>
                    </div>
                </article>
            </section>

            <section class="grid gap-4 xl:grid-cols-[1.15fr_0.85fr]">
                <article class="rounded-[2rem] border border-black/5 bg-white p-6 shadow-sm md:p-8">
                    <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                                Recipient assurance
                            </p>
                            <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-950">
                                The PDF they open already tells the story.
                            </h2>
                        </div>
                        <div class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-600">
                            Authorized recipient: user@example.com
                        </div>
                    </div>

                    <div class="mt-8 rounded-[1.75rem] bg-[#121212] p-5 md:p-7">
                        <div class="rounded-[1.25rem] bg-white p-6 shadow-[0_20px_45px_rgba(15,23,42,0.12)]">
                            <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400">
                                <span>Secure transfer</span>
                                <span>Recipient-bound access</span>
                                <span>PDF only</span>
                            </div>
                            <h3 class="mt-8 text-3xl font-semibold tracking-tight text-slate-950">
                                Board Pack / FY-2026
                            </h3>
                            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-600">
                                This PDF is rendered for a specific recipient. If it appears outside the intended inbox, the watermark identifies the delivered copy.
                            </p>
                            <div class="mt-10 grid gap-6 border-t border-slate-200 pt-6 md:grid-cols-2">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.22em] text-slate-400">Recipient email</p>
                                    <p class="mt-2 text-lg font-semibold text-slate-950">mra@company.com</p>
                                </div>
                                <div>
                                    <p class="text-xs uppercase tracking-[0.22em] text-slate-400">Verification status</p>
                                    <p class="mt-2 text-lg font-semibold text-emerald-600">Code verified</p>
                                </div>
                            </div>
                            <div class="mt-10 flex items-center justify-center rounded-2xl border border-dashed border-orange-200 bg-orange-50 px-4 py-5 text-center text-sm font-medium text-orange-700">
                                Watermark on every page: Authorized recipient mra@company.com
                            </div>
                        </div>
                    </div>
                </article>

                <article class="rounded-[2rem] border border-black/5 bg-[#111111] p-6 text-white shadow-sm md:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-300">
                        Product angle
                    </p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight">
                        Built for controlled external sharing.
                    </h2>
                    <p class="mt-4 text-sm leading-7 text-slate-300">
                        This is not just upload-and-send. It is controlled delivery: unique path, mailbox challenge, personalized evidence, and a cleaner experience for business recipients.
                    </p>

                    <div class="mt-8 space-y-3">
                        <div class="rounded-[1.4rem] border border-white/10 bg-white/5 px-4 py-4 text-sm text-slate-200">
                            Send one source PDF to many recipients without exposing a shared link.
                        </div>
                        <div class="rounded-[1.4rem] border border-white/10 bg-white/5 px-4 py-4 text-sm text-slate-200">
                            Keep the public download step simple while still binding the final access to the mailbox owner.
                        </div>
                        <div class="rounded-[1.4rem] border border-white/10 bg-white/5 px-4 py-4 text-sm text-slate-200">
                            Give legal and compliance teams visible attribution on the downloaded document itself.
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
