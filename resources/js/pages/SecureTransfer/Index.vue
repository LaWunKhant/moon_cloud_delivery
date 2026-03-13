<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3'
import {
    ArrowRight,
    BadgeCheck,
    MailCheck,
    Shield,
    Sparkles,
    Upload,
} from 'lucide-vue-next'
import { computed, ref } from 'vue'
import * as transfer from '@/routes/transfer'

const form = useForm({
    file: null as File | null,
    recipients: [''],
    message: '',
})

const submitStatus = ref<{ type: 'success' | 'error'; message: string } | null>(
    null,
)

const addRecipient = () => form.recipients.push('')
const removeRecipient = (i: number) => form.recipients.splice(i, 1)

const readyRecipientCount = computed(
    () => form.recipients.filter((email) => email.trim().length > 0).length,
)

const recipientCountLabel = computed(
    () =>
        `${readyRecipientCount.value} recipient${readyRecipientCount.value === 1 ? '' : 's'} ready`,
)

const capabilityCards = [
    {
        label: 'Isolation',
        title: '1 recipient = 1 link',
        body: 'Each address gets a separate secure path with its own verification state.',
        icon: Shield,
    },
    {
        label: 'Verification',
        title: 'Inbox challenge',
        body: 'The intended mailbox must request and submit the one-time code.',
        icon: MailCheck,
    },
    {
        label: 'Output',
        title: 'Personalized PDF',
        body: 'The delivered file is watermarked with the recipient identity on every page.',
        icon: BadgeCheck,
    },
]

const previewSteps = [
    'Upload the original PDF one time.',
    'Compose the send list and optional message.',
    'Issue individual secure links automatically.',
    'Generate the final personalized PDF only after mailbox proof.',
]

const submit = () => {
    submitStatus.value = null

    form.post(transfer.send().url, {
        forceFormData: true,
        onSuccess: () => {
            submitStatus.value = {
                type: 'success',
                message:
                    'Secure delivery request completed. Review the per-recipient summary below.',
            }
        },
        onError: (errors) => {
            const firstError =
                Object.values(errors)[0] ??
                'Failed to send the secure file email.'

            submitStatus.value = {
                type: 'error',
                message: String(firstError),
            }
        },
    })
}
</script>

<template>
    <div class="min-h-screen overflow-hidden bg-[#f2ece4] px-4 py-8 md:px-8">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-80 bg-[radial-gradient(circle_at_top,_rgba(249,115,22,0.16),_transparent_56%)]" />

        <div class="relative mx-auto max-w-7xl">
            <div class="grid gap-6 xl:grid-cols-[0.86fr_1.14fr]">
                <section class="relative overflow-hidden rounded-[2.2rem] bg-[#09090b] p-8 text-white shadow-[0_35px_110px_rgba(15,23,42,0.18)] md:p-10">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.34),_transparent_27%),radial-gradient(circle_at_bottom_right,_rgba(245,158,11,0.16),_transparent_29%),linear-gradient(150deg,_rgba(255,255,255,0.02),_transparent_35%)]" />
                    <div class="absolute -left-8 top-20 h-44 w-44 rounded-full border border-white/10" />
                    <div class="absolute bottom-8 right-10 h-56 w-56 rounded-full border border-orange-400/12" />

                    <div class="relative">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/6 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.28em] text-orange-200 backdrop-blur">
                            <Sparkles class="h-3.5 w-3.5" />
                            Sender workspace
                        </div>

                        <h1 class="mt-7 max-w-xl text-4xl font-semibold tracking-[-0.05em] md:text-6xl">
                            Send one file to many people without making the link reusable.
                        </h1>
                        <p class="mt-5 max-w-xl text-base leading-8 text-slate-300">
                            This flow keeps the sender interface light, but the download path strict: unique token, mailbox challenge, and a PDF that identifies its owner after delivery.
                        </p>

                        <div class="mt-10 grid gap-4">
                            <article
                                v-for="card in capabilityCards"
                                :key="card.title"
                                class="rounded-[1.6rem] border border-white/10 bg-white/5 p-5 backdrop-blur-sm"
                            >
                                <div class="flex items-start gap-4">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-orange-200">
                                        <component :is="card.icon" class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.22em] text-slate-400">
                                            {{ card.label }}
                                        </p>
                                        <h2 class="mt-2 text-xl font-semibold text-white">
                                            {{ card.title }}
                                        </h2>
                                        <p class="mt-2 text-sm leading-6 text-slate-300">
                                            {{ card.body }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <div class="mt-8 rounded-[1.8rem] border border-white/10 bg-white/5 p-5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs uppercase tracking-[0.22em] text-slate-400">
                                    Flow preview
                                </p>
                                <div class="rounded-full bg-orange-500 px-3 py-1 text-xs font-semibold text-white">
                                    Secure by default
                                </div>
                            </div>

                            <div class="mt-4 space-y-3">
                                <div
                                    v-for="(step, index) in previewSteps"
                                    :key="step"
                                    class="flex items-center gap-3 rounded-2xl bg-white/5 px-4 py-3"
                                >
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-500 text-sm font-semibold text-white">
                                        {{ index + 1 }}
                                    </div>
                                    <p class="text-sm text-slate-200">
                                        {{ step }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-[2.2rem] border border-black/5 bg-[linear-gradient(180deg,#fffdf9_0%,#fff8ef_100%)] shadow-[0_28px_80px_rgba(15,23,42,0.08)]">
                    <div class="border-b border-black/6 px-6 py-6 md:px-8">
                        <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.26em] text-orange-500">
                                    Compose delivery
                                </p>
                                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 md:text-4xl">
                                    Build the secure send.
                                </h2>
                                <p class="mt-3 max-w-xl text-sm leading-7 text-slate-600 md:text-base">
                                    One sender action creates isolated recipient records, separate secure links, and recipient-bound PDF output.
                                </p>
                            </div>

                            <div class="rounded-[1.4rem] border border-orange-200 bg-white/80 px-4 py-3 shadow-sm backdrop-blur">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400">
                                    Queue status
                                </p>
                                <p class="mt-2 text-xl font-semibold text-slate-950">
                                    {{ recipientCountLabel }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-6 md:px-8 md:py-8">
                        <div v-if="$page.props.flash?.success" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                            {{ $page.props.flash.success }}
                        </div>
                        <div v-if="$page.props.flash?.warning" class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            {{ $page.props.flash.warning }}
                        </div>
                        <div v-if="$page.props.flash?.error" class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $page.props.flash.error }}
                        </div>
                        <div
                            v-if="submitStatus"
                            :class="submitStatus.type === 'success'
                                ? 'mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700'
                                : 'mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700'"
                        >
                            {{ submitStatus.message }}
                        </div>

                        <div class="mt-6 space-y-7">
                            <div class="rounded-[1.8rem] border border-slate-200 bg-white/80 p-5 shadow-sm">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-900">Source PDF</label>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Upload the original file once. The personalized output is generated later.
                                        </p>
                                    </div>
                                    <div class="hidden rounded-full bg-orange-50 p-3 text-orange-600 md:flex">
                                        <Upload class="h-5 w-5" />
                                    </div>
                                </div>

                                <div class="mt-5 rounded-[1.6rem] border border-slate-200 bg-[#f6f2eb] p-4 transition focus-within:border-orange-300 focus-within:bg-white">
                                    <input
                                        type="file"
                                        accept=".pdf"
                                        @change="form.file = ($event.target as HTMLInputElement)?.files?.[0] ?? null"
                                        class="block w-full rounded-2xl border-0 bg-transparent px-3 py-5 text-sm text-slate-700 file:mr-4 file:rounded-full file:border-0 file:bg-slate-950 file:px-5 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800"
                                    />
                                </div>
                                <p class="mt-3 text-xs uppercase tracking-[0.18em] text-slate-400">
                                    PDF only, maximum 20 MB
                                </p>
                                <p v-if="form.errors.file" class="mt-2 text-sm text-red-500">{{ form.errors.file }}</p>
                            </div>

                            <div class="grid gap-6 xl:grid-cols-[1.05fr_0.95fr]">
                                <div class="rounded-[1.8rem] border border-slate-200 bg-white/80 p-5 shadow-sm">
                                    <label class="block text-sm font-semibold text-slate-900">Message</label>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Add context for the recipient without exposing shared access details.
                                    </p>

                                    <textarea
                                        v-model="form.message"
                                        rows="7"
                                        class="mt-5 w-full rounded-[1.6rem] border border-slate-200 bg-[#f6f2eb] px-4 py-4 text-sm leading-7 text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-orange-300 focus:bg-white focus:ring-4 focus:ring-orange-100"
                                        placeholder="Example: Please review the attached agreement pack. This secure link is personalized for your inbox and requires a verification code before download."
                                    />
                                </div>

                                <div class="rounded-[1.8rem] border border-slate-200 bg-[#111111] p-5 text-white shadow-sm">
                                    <p class="text-xs uppercase tracking-[0.22em] text-slate-400">
                                        Delivery anatomy
                                    </p>
                                    <div class="mt-5 space-y-3">
                                        <div class="rounded-[1.3rem] border border-white/10 bg-white/5 px-4 py-4">
                                            <p class="text-sm text-slate-300">Source file</p>
                                            <p class="mt-1 text-lg font-semibold text-white">1 original PDF</p>
                                        </div>
                                        <div class="rounded-[1.3rem] border border-white/10 bg-white/5 px-4 py-4">
                                            <p class="text-sm text-slate-300">Recipients queued</p>
                                            <p class="mt-1 text-lg font-semibold text-white">{{ readyRecipientCount }}</p>
                                        </div>
                                        <div class="rounded-[1.3rem] border border-white/10 bg-white/5 px-4 py-4">
                                            <p class="text-sm text-slate-300">Output mode</p>
                                            <p class="mt-1 text-lg font-semibold text-white">Watermarked per recipient</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-[1.8rem] border border-slate-200 bg-white/80 p-5 shadow-sm">
                                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-900">Recipients</label>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Add one email per recipient. Each person receives a different secure link.
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        @click="addRecipient"
                                        class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-[#f6f2eb] px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700"
                                    >
                                        + Add recipient
                                    </button>
                                </div>

                                <div class="mt-5 space-y-3">
                                    <div
                                        v-for="(email, i) in form.recipients"
                                        :key="i"
                                        class="rounded-[1.6rem] border border-slate-200 bg-[#f6f2eb] p-3 transition focus-within:border-orange-300 focus-within:bg-white"
                                    >
                                        <div class="flex flex-col gap-3 md:flex-row md:items-center">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-sm font-semibold text-slate-500 shadow-sm">
                                                {{ i + 1 }}
                                            </div>
                                            <input
                                                v-model="form.recipients[i]"
                                                type="email"
                                                class="flex-1 border-0 bg-transparent px-1 py-2 text-sm text-slate-700 outline-none placeholder:text-slate-400"
                                                placeholder="recipient@company.com"
                                            />
                                            <button
                                                v-if="form.recipients.length > 1"
                                                type="button"
                                                @click="removeRecipient(i)"
                                                class="rounded-full px-3 py-2 text-sm font-medium text-red-500 transition hover:bg-red-50"
                                            >
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <p v-if="form.errors.recipients" class="mt-3 text-sm text-red-500">
                                    {{ form.errors.recipients }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row">
                            <button
                                @click="submit"
                                :disabled="form.processing"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-orange-500 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-600 disabled:opacity-50"
                            >
                                {{ form.processing ? 'Sending secure delivery...' : 'Send secure file' }}
                                <ArrowRight class="h-4 w-4" />
                            </button>
                            <Link
                                href="/dashboard"
                                class="inline-flex items-center justify-center rounded-full border border-slate-300 px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-950"
                            >
                                Back to dashboard
                            </Link>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
