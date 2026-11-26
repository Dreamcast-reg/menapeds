@extends('layouts.app')

@section('title', 'Registration Successful | ' . ($eventInfo['title'] ?? config('app.name')))

@push('styles')
    <style>
        body {
            background-color: #ffffff !important;
            color: #111827 !important;
            min-height: 100vh;
        }

        header {
            background: #ffffff !important;
            border-bottom: 1px solid #f3f4f6 !important;
        }

        /* Dashed divider */
        .dashed-divider {
            border-top: 1px dashed #d1d5db;
            width: 100%;
            margin: 20px 0;
        }

        .logo {
            margin-top: 10px;
            display: inline-block;
            background: #e9e9e9;
            padding: 4px 8px;
            border-radius: 8px;
            font-style: italic;
            font-weight: 700;
            font-size: 14px;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" crossorigin="anonymous">
    </script>
@endpush

@php
    $startDate = isset($eventInfo['startDate'])
        ? \Carbon\Carbon::parse($eventInfo['startDate'])->timezone($eventInfo['timezone'] ?? 'UTC')
        : null;
    $endDate = isset($eventInfo['endDate'])
        ? \Carbon\Carbon::parse($eventInfo['endDate'])->timezone($eventInfo['timezone'] ?? 'UTC')
        : null;
    if ($startDate && $endDate) {
        $eventDateRange =
            $startDate->format('Y-m-d') === $endDate->format('Y-m-d')
                ? $startDate->format('D, d M, Y, g:i A')
                : $startDate->format('D, d M, Y') . ' - ' . $endDate->format('D, d M, Y');
    } else {
        $eventDateRange = 'Sun, 01 Nov, 2026 - Mon, 02 Nov, 2026';
    }

    $eventAddress = is_array($eventInfo['address'] ?? null)
        ? $eventInfo['address']['title'] ?? ''
        : $eventInfo['address'] ?? '';
@endphp

@section('content')
    <main class="w-full pb-20 relative z-10 flex flex-col items-center min-h-[85vh] pt-12 px-4 sm:px-6">

        <!-- Top Success Header -->
        <div class="text-center mb-10">
            <div
                class="w-16 h-16 rounded-full bg-green-500 text-white flex items-center justify-center mx-auto mb-5 shadow-md">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">Registration Successful!</h1>
        </div>

        <!-- Main Card -->
        <div
            class="bg-[#f9fafb] rounded-[24px] border border-gray-200 shadow-sm w-full max-w-[900px] overflow-hidden flex flex-col md:flex-row">

            <!-- Left Column: Details -->
            <div class="p-6 sm:p-8 md:w-[65%] flex flex-col justify-between">
                <div>
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-4 sm:mb-6">
                        {{ $eventInfo['title'] ?? config('app.name') }}</h2>

                    <div class="dashed-divider"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Date & Time -->
                        <div>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Date &
                                Time</span>
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 text-gray-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 leading-tight">{{ $eventDateRange }}</p>
                                    <p class="text-[11px] text-gray-500 mt-1">(IST +5:30)</p>
                                </div>
                            </div>
                        </div>

                        <!-- Venue -->
                        <div>
                            <span
                                class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Venue</span>
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 text-gray-400 flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    {{-- No Dreamcast map link is available for this event; showing plain address text instead of the reference page's hyperlinked venue --}}
                                    <p class="text-sm font-semibold text-gray-900 leading-tight">
                                        {{ $eventAddress ?: 'To be announced' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: Actions -->
            <div
                class="md:w-[35%] bg-white p-6 sm:p-8 flex flex-col items-center justify-center border-t md:border-t-0 md:border-l border-gray-200 shadow-[inset_10px_0_20px_-15px_rgba(0,0,0,0.05)]">

                <!-- Event Banner Image Placeholder -->
                <div class="w-full h-32 bg-gray-100 rounded-xl mb-6 overflow-hidden border border-gray-200 relative">
                    <img src="{{ $eventInfo['media'][0] ?? $eventInfo['banner'] }}"
                        onerror="this.src='{{ $eventInfo['media'][0] ?? $eventInfo['banner'] }}'"
                        class="w-full h-full object-cover" alt="Event Banner">
                    <div class="absolute inset-0 bg-[#00338d]/10"></div>
                </div>

                <!-- Buttons -->
                <!-- <div class="w-full flex flex-col gap-3">
                                    <button id="downloadBadgeBtn" data-mbadge="{{ $mBadge ?? '' }}"
                                        class="w-full h-11 bg-gray-900 hover:bg-black text-white font-semibold text-sm rounded-lg flex items-center justify-center gap-2 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                        Download M-Badge
                                    </button>
                                </div> -->


            </div>
        </div>

        <!-- Footer branding matching layout -->
        <footer
            class="mt-20 flex flex-col items-center py-[20px] border-t mx-auto w-full max-w-[950px] absolute bottom-0 left-0 right-0">
            <img src="{{ asset('public/footer.png') }}" alt="Powered by Dreamcast" class="h-14 w-auto">
        </footer>

    </main>

    <!-- Hidden Badge Container for Export (Required for "My Ticket" download) -->
    <div class="hidden">
        <div id="badgeContainer"
            class="w-[340px] h-[500px] bg-gradient-to-br from-white to-gray-100 border-2 border-gray-300 rounded-3xl flex flex-col justify-between relative overflow-hidden">
            <!-- Badge Header -->
            <div
                class="bg-gradient-to-br from-[#00338d] to-[#00225c] px-6 py-5 flex items-center justify-between text-left">
                <div>
                    <h4 class="text-white font-black text-sm tracking-wider">
                        {{ $eventInfo['title'] ?? config('app.name') }}</h4>
                    <p class="text-[9px] text-[#00a3a6] font-extrabold tracking-widest uppercase">2026</p>
                </div>
                <span
                    class="px-2.5 py-1 bg-white/15 backdrop-blur border border-white/20 text-[8px] font-black text-white rounded-md tracking-wider uppercase">Attendee
                    Pass</span>
            </div>
            <!-- Card Body -->
            <div class="px-6 flex-grow flex flex-col justify-around py-4 text-center">
                <div>
                    <span class="text-[8px] font-black text-gray-400 uppercase tracking-widest block">Authorized
                        Attendee</span>
                    <h3 id="badgeAttendeeName" class="text-xl font-bold text-gray-900 mt-1">
                        {{ strtoupper($user->first_name . ' ' . $user->last_name) }}</h3>
                    {{-- $user->employee_id isn't a field on this app's Attendee model (that was specific to the reference KPMG page) --}}
                    <p class="text-xs font-bold text-[#00338d] tracking-wider mt-1 uppercase">
                        {{ strtoupper($user->category_name ?? '') }}</p>
                </div>
                <!-- QR -->
                <div class="flex justify-center relative">
                    <div class="p-3 bg-white rounded-2xl shadow-md border border-gray-200">
                        <div id="badgeQrCode" class="w-32 h-32 flex items-center justify-center"></div>
                    </div>
                </div>
                {{-- Location/Adults/Kids grid removed: those fields don't exist on this app's Attendee model,
                     they were specific to the reference KPMG Family Day page. --}}
            </div>
            <!-- Footer -->
            <div class="py-4 border-t border-gray-200 bg-gray-50 text-center">
                <span
                    class="text-xs font-mono font-bold text-gray-600 tracking-widest uppercase">{{ strtoupper($user->unique_code) }}</span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Generate high resolution QR code representing unique code for the hidden ticket
            const qrContainer = document.getElementById('badgeQrCode');
            new QRCode(qrContainer, {
                text: "{{ $user->unique_code }}",
                width: 128,
                height: 128,
                colorDark: "#020512",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        });

        // HTML5 Canvas Export Widget or Official API mBadge Download
        const downloadBadgeBtn = document.getElementById('downloadBadgeBtn');
        if (downloadBadgeBtn) {
            downloadBadgeBtn.addEventListener('click', () => {
                const mbadgeUrl = downloadBadgeBtn.getAttribute('data-mbadge');
                const empName = document.getElementById('badgeAttendeeName').innerText.replace(/\s+/g, '_')
                    .toLowerCase();
                const originalContent = downloadBadgeBtn.innerHTML;

                downloadBadgeBtn.disabled = true;
                downloadBadgeBtn.innerText = 'Downloading...';

                // 1. Prioritize Official API mBadge URL
                if (mbadgeUrl && mbadgeUrl !== '') {
                    fetch(mbadgeUrl, {
                            mode: 'cors'
                        })
                        .then(response => {
                            if (!response.ok) throw new Error("Network response not ok");
                            return response.blob();
                        })
                        .then(blob => {
                            const blobUrl = window.URL.createObjectURL(blob);
                            const link = document.createElement('a');
                            link.href = blobUrl;
                            link.download = `ibw_ticket_${empName}.png`;
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            window.URL.revokeObjectURL(blobUrl);

                            downloadBadgeBtn.disabled = false;
                            downloadBadgeBtn.innerHTML = originalContent;
                        })
                        .catch(err => {
                            console.warn(
                                'Direct blob fetch failed due to CORS or network issue, opening in new tab instead.',
                                err);
                            // Fallback to opening the image directly
                            window.open(mbadgeUrl, '_blank');
                            downloadBadgeBtn.disabled = false;
                            downloadBadgeBtn.innerHTML = originalContent;
                        });
                    return;
                }

                // 2. Fallback to generating a local Canvas fallback if mBadge isn't present

                // Briefly unhide the container to render it off-screen
                const hiddenWrapper = document.querySelector('.hidden');
                hiddenWrapper.classList.remove('hidden');
                hiddenWrapper.style.position = 'absolute';
                hiddenWrapper.style.left = '-9999px';

                const element = document.getElementById('badgeContainer');

                const options = {
                    scale: 3,
                    useCORS: true,
                    allowTaint: false,
                    backgroundColor: null,
                    logging: false
                };

                html2canvas(element, options)
                    .then(canvas => {
                        const imgData = canvas.toDataURL('image/png');
                        const link = document.createElement('a');

                        const empName = document.getElementById('badgeAttendeeName').innerText.replace(/\s+/g,
                                '_')
                            .toLowerCase();
                        link.download = `ibw_ticket_${empName}.png`;
                        link.href = imgData;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);

                        // Re-hide and restore button
                        hiddenWrapper.style.position = '';
                        hiddenWrapper.style.left = '';
                        hiddenWrapper.classList.add('hidden');

                        downloadBadgeBtn.disabled = false;
                        downloadBadgeBtn.innerHTML = originalContent;
                    })
                    .catch(err => {
                        console.error('Badge capture exception:', err);

                        hiddenWrapper.style.position = '';
                        hiddenWrapper.style.left = '';
                        hiddenWrapper.classList.add('hidden');

                        alert('Failed to download ticket. Please try again.');
                        downloadBadgeBtn.disabled = false;
                        downloadBadgeBtn.innerHTML = originalContent;
                    });
            });
        }
    </script>
@endpush
