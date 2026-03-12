<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import * as transfer from '@/routes/transfer'

const form = useForm({
    file: null,
    recipients: [''],
    message: '',
})

const submitStatus = ref(null)

const addRecipient = () => form.recipients.push('')
const removeRecipient = (i) => form.recipients.splice(i, 1)

const submit = () => {
    submitStatus.value = null

    form.post(transfer.send().url, {
        forceFormData: true,
        onSuccess: () => {
            submitStatus.value = {
                type: 'success',
                message: 'Send request completed. Check the delivery summary below.',
            }
            console.info('Secure transfer request completed. Review flash summary for per-recipient result.')
            window.alert('Send request completed. Check the page summary for sent and failed recipients.')
        },
        onError: (errors) => {
            const firstError = Object.values(errors)[0] || 'Failed to send the secure file email.'

            submitStatus.value = {
                type: 'error',
                message: firstError,
            }
            console.error('Secure transfer send failed.', errors)
            window.alert(`Send failed: ${firstError}`)
        },
    })
}

const recipientCountLabel = computed(() =>
    `${form.recipients.filter((email) => email.trim().length > 0).length} recipient${form.recipients.filter((email) => email.trim().length > 0).length === 1 ? '' : 's'} ready`
)
</script>

<template>
    <div class="min-h-screen bg-[#f5f1ea] px-4 py-8 md:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="grid gap-6 xl:grid-cols-[0.92fr_1.08fr]">
                <section class="relative overflow-hidden rounded-[2rem] bg-[#111111] p-8 text-white shadow-[0_30px_80px_rgba(15,23,42,0.15)] md:p-10">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.35),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(250,204,21,0.18),_transparent_28%)]" />
                    <div class="relative">
                        <div class="inline-flex items-center rounded-full border border-white/10 bg-white/5 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.24em] text-orange-200">
                            Sender workspace
                        </div>
                        <h1 class="mt-6 max-w-xl text-4xl font-semibold tracking-[-0.04em] md:text-5xl">
                            Deliver one PDF to many people, without losing control.
                        </h1>
                        <p class="mt-5 max-w-lg text-sm leading-7 text-slate-300 md:text-base">
                            Every recipient gets a different secure URL, verifies with their own mailbox, and downloads a personalized PDF copy watermarked with their email.
                        </p>

                        <div class="mt-10 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-5">
                                <p class="text-xs uppercase tracking-[0.22em] text-slate-400">Isolation</p>
                                <p class="mt-3 text-xl font-semibold">1 recipient = 1 link</p>
                                <p class="mt-2 text-sm leading-6 text-slate-300">Forwarding the link alone is not enough to complete the download.</p>
                            </div>
                            <div class="rounded-[1.5rem] border border-white/10 bg-white/5 p-5">
                                <p class="text-xs uppercase tracking-[0.22em] text-slate-400">Attribution</p>
                                <p class="mt-3 text-xl font-semibold">Watermark every page</p>
                                <p class="mt-2 text-sm leading-6 text-slate-300">The delivered file visibly shows who the generated copy belongs to.</p>
                            </div>
                        </div>

                        <div class="mt-10 rounded-[1.75rem] border border-white/10 bg-white/5 p-5">
                            <p class="text-xs uppercase tracking-[0.22em] text-slate-400">Flow preview</p>
                            <div class="mt-4 space-y-3">
                                <div class="flex items-center gap-3 rounded-2xl bg-white/5 px-4 py-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-500 text-sm font-semibold">1</div>
                                    <p class="text-sm text-slate-200">Upload the original PDF once.</p>
                                </div>
                                <div class="flex items-center gap-3 rounded-2xl bg-white/5 px-4 py-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-500 text-sm font-semibold">2</div>
                                    <p class="text-sm text-slate-200">Send a different URL to each recipient.</p>
                                </div>
                                <div class="flex items-center gap-3 rounded-2xl bg-white/5 px-4 py-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-500 text-sm font-semibold">3</div>
                                    <p class="text-sm text-slate-200">Issue a mailbox verification code before download.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="rounded-[2rem] border border-black/5 bg-white p-6 shadow-sm md:p-8">
                    <div class="flex flex-col gap-4 border-b border-slate-200 pb-6 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                                Compose delivery
                            </p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">
                                Send secure file
                            </h2>
                            <p class="mt-3 max-w-xl text-sm leading-6 text-slate-600">
                                Prepare one clean email flow for each recipient while keeping the source document under your control.
                            </p>
                        </div>

                        <div class="rounded-full bg-orange-50 px-4 py-2 text-sm font-medium text-orange-700">
                            {{ recipientCountLabel }}
                        </div>
                    </div>

                    <div v-if="$page.props.flash?.success" class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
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

                    <div class="mt-6 space-y-6">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-900">PDF file</label>
                            <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50 p-3 transition focus-within:border-orange-300 focus-within:bg-white">
                                <input
                                    type="file"
                                    accept=".pdf"
                                    @change="form.file = $event.target.files[0]"
                                    class="block w-full rounded-2xl border-0 bg-transparent px-3 py-4 text-sm text-slate-700 file:mr-4 file:rounded-full file:border-0 file:bg-slate-950 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-800"
                                />
                            </div>
                            <p class="mt-2 text-xs text-slate-500">PDF only, up to 20 MB.</p>
                            <p v-if="form.errors.file" class="mt-2 text-sm text-red-500">{{ form.errors.file }}</p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-900">Message</label>
                            <textarea
                                v-model="form.message"
                                rows="5"
                                class="w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-4 py-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-orange-300 focus:bg-white focus:ring-4 focus:ring-orange-100"
                                placeholder="Example: Please review the attached agreement pack. This link is personalized for your inbox."
                            />
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label class="block text-sm font-semibold text-slate-900">Recipients</label>
                                <button
                                    type="button"
                                    @click="addRecipient"
                                    class="inline-flex items-center rounded-full bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-200"
                                >
                                    + Add recipient
                                </button>
                            </div>

                            <div class="space-y-3">
                                <div
                                    v-for="(email, i) in form.recipients"
                                    :key="i"
                                    class="flex items-center gap-3 rounded-[1.5rem] border border-slate-200 bg-slate-50 p-3"
                                >
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-sm font-semibold text-slate-500 shadow-sm">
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

                            <p v-if="form.errors.recipients" class="mt-2 text-sm text-red-500">{{ form.errors.recipients }}</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row">
                        <button
                            @click="submit"
                            :disabled="form.processing"
                            class="inline-flex w-full items-center justify-center rounded-full bg-orange-500 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-600 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Sending secure delivery...' : 'Send secure file' }}
                        </button>
                        <Link
                            href="/dashboard"
                            class="inline-flex items-center justify-center rounded-full border border-slate-300 px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-950"
                        >
                            Back to dashboard
                        </Link>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
