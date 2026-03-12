<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { computed } from 'vue'
import * as transfer from '@/routes/transfer'

const props = defineProps({
    token: String,
    filename: String,
    expires: String,
    recipientEmail: String,
    codeExpiresAt: String,
})

const requestCodeForm = useForm({})
const downloadForm = useForm({ code: '' })

const codeExpiryLabel = computed(() => {
    if (!props.codeExpiresAt) {
        return null
    }

    return new Date(props.codeExpiresAt).toLocaleString()
})

const requestCode = () => {
    requestCodeForm.post(transfer.requestCode(props.token).url, {
        onSuccess: () => {
            console.info('Verification code sent successfully.')
        },
        onError: (errors) => {
            console.error('Failed to send verification code.', errors)
        },
    })
}

const submit = () => {
    downloadPersonalizedPdf()
}

const downloadPersonalizedPdf = async () => {
    downloadForm.clearErrors()
    downloadForm.processing = true

    try {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content')

        const response = await fetch(transfer.download(props.token).url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken ?? '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                code: downloadForm.code,
            }),
        })

        const contentType = response.headers.get('content-type') ?? ''

        if (!response.ok) {
            if (contentType.includes('application/json')) {
                const payload = await response.json()
                const errors = payload.errors ?? {}

                downloadForm.setError(
                    'code',
                    errors.code?.[0] ?? 'The personalized PDF could not be generated.',
                )

                return
            }

            downloadForm.setError(
                'code',
                'The personalized PDF could not be generated.',
            )

            return
        }

        const blob = await response.blob()
        const downloadUrl = window.URL.createObjectURL(blob)
        const anchor = document.createElement('a')
        const contentDisposition =
            response.headers.get('content-disposition') ?? ''
        const fileNameMatch = contentDisposition.match(
            /filename\*=UTF-8''([^;]+)|filename="?([^"]+)"?/i,
        )
        const fileName = decodeURIComponent(
            fileNameMatch?.[1] ?? fileNameMatch?.[2] ?? props.filename,
        )

        anchor.href = downloadUrl
        anchor.download = fileName
        document.body.appendChild(anchor)
        anchor.click()
        anchor.remove()
        window.URL.revokeObjectURL(downloadUrl)
    } catch (error) {
        console.error('Recipient verification failed.', error)
        downloadForm.setError(
            'code',
            'The personalized PDF could not be downloaded.',
        )
    } finally {
        downloadForm.processing = false
    }
}
</script>

<template>
    <div class="min-h-screen bg-[#f4efe8] px-4 py-8 md:px-8">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[0.9fr_1.1fr]">
            <section class="relative overflow-hidden rounded-[2rem] bg-[#111111] p-8 text-white shadow-[0_30px_80px_rgba(15,23,42,0.15)] md:p-10">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(251,146,60,0.35),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(250,204,21,0.16),_transparent_32%)]" />
                <div class="relative">
                    <div class="inline-flex items-center rounded-full border border-white/10 bg-white/5 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.24em] text-orange-200">
                        Recipient portal
                    </div>
                    <h1 class="mt-6 text-4xl font-semibold tracking-[-0.04em]">
                        Secure file download with recipient proof.
                    </h1>
                    <p class="mt-5 text-sm leading-7 text-slate-300">
                        This link is personalized and the final PDF can only be downloaded after a one-time code is sent to the intended mailbox.
                    </p>

                    <div class="mt-8 space-y-3">
                        <div class="rounded-[1.5rem] border border-white/10 bg-white/5 px-4 py-4">
                            <p class="text-xs uppercase tracking-[0.22em] text-slate-400">File</p>
                            <p class="mt-2 text-lg font-semibold text-white">{{ filename }}</p>
                        </div>
                        <div class="rounded-[1.5rem] border border-white/10 bg-white/5 px-4 py-4">
                            <p class="text-xs uppercase tracking-[0.22em] text-slate-400">Recipient</p>
                            <p class="mt-2 text-lg font-semibold text-white">{{ recipientEmail }}</p>
                        </div>
                        <div class="rounded-[1.5rem] border border-white/10 bg-white/5 px-4 py-4">
                            <p class="text-xs uppercase tracking-[0.22em] text-slate-400">Link expiration</p>
                            <p class="mt-2 text-lg font-semibold text-white">{{ expires }} (UTC)</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-[2rem] border border-black/5 bg-white p-6 shadow-sm md:p-8">
                <div class="border-b border-slate-200 pb-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-orange-500">
                        Verification
                    </p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">
                        Confirm the intended inbox
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-600">
                        Request a one-time code, enter it below, and the system will generate your personalized PDF copy.
                    </p>
                </div>

                <div v-if="$page.props.flash?.success" class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ $page.props.flash.success }}
                </div>

                <div class="mt-6 rounded-[1.5rem] bg-[#f8f5f0] p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Step 1</p>
                            <p class="mt-1 text-sm leading-6 text-slate-600">
                                Send the verification code to the intended recipient mailbox.
                            </p>
                        </div>
                        <button
                            @click="requestCode"
                            :disabled="requestCodeForm.processing"
                            class="inline-flex items-center justify-center rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 disabled:opacity-50"
                        >
                            {{ requestCodeForm.processing ? 'Sending code...' : 'Send verification code' }}
                        </button>
                    </div>
                    <p v-if="requestCodeForm.errors.code" class="mt-3 text-sm text-red-500">{{ requestCodeForm.errors.code }}</p>
                </div>

                <div class="mt-5 rounded-[1.5rem] border border-slate-200 bg-white p-5">
                    <p class="text-sm font-semibold text-slate-900">Step 2</p>
                    <p class="mt-1 text-sm leading-6 text-slate-600">
                        Enter the six-digit code received by email.
                    </p>

                    <input
                        v-model="downloadForm.code"
                        type="text"
                        inputmode="numeric"
                        maxlength="6"
                        class="mt-5 w-full rounded-[1.25rem] border border-slate-200 bg-slate-50 px-4 py-4 text-center text-lg tracking-[0.45em] text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-orange-300 focus:bg-white focus:ring-4 focus:ring-orange-100"
                        placeholder="123456"
                    />
                    <p v-if="downloadForm.errors.code" class="mt-3 text-sm text-red-500">{{ downloadForm.errors.code }}</p>
                    <p v-if="codeExpiryLabel" class="mt-3 text-xs text-slate-500">
                        Current code expires: {{ codeExpiryLabel }}
                    </p>

                    <button
                        @click="submit"
                        :disabled="downloadForm.processing"
                        class="mt-5 inline-flex w-full items-center justify-center rounded-full bg-orange-500 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-orange-600 disabled:opacity-50"
                    >
                        {{ downloadForm.processing ? 'Verifying...' : 'Download personalized PDF' }}
                    </button>
                </div>
            </section>
        </div>
    </div>
</template>
