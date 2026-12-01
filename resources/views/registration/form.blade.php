@extends('layouts.app')

@section('title', $eventInfo['title'] ?? config('app.name'))

@section('content')

    <!-- Alpine.js Library for Popup -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @php
        $bgImage = 'https://cdn7.godcstatic.com/Smart-Reg/finacleconclave2026/event/1781515481home-bg.jpg';
        $eventBanner = $eventInfo['banner'] ?? $bgImage;

        $startDate = isset($eventInfo['startDate'])
            ? \Carbon\Carbon::parse($eventInfo['startDate'])->timezone($eventInfo['timezone'] ?? 'UTC')
            : null;
        $endDate = isset($eventInfo['endDate'])
            ? \Carbon\Carbon::parse($eventInfo['endDate'])->timezone($eventInfo['timezone'] ?? 'UTC')
            : null;
        $eventDateRange = '';
        if ($startDate && $endDate) {
            if ($startDate->format('Y-m-d') === $endDate->format('Y-m-d')) {
                $eventDateRange = $startDate->format('d M, Y - H:i');
            } else {
                $eventDateRange = $startDate->format('D, d M, Y') . ' - ' . $endDate->format('D, d M, Y');
            }
        } elseif ($startDate) {
            $eventDateRange = $startDate->format('d M, Y - H:i');
        } else {
            $eventDateRange = '21 Jul, 2026 - 16:00';
        }

        $eventAddress = is_array($eventInfo['address'] ?? null)
            ? $eventInfo['address']['title'] ?? ($eventInfo['address']['name'] ?? '')
            : $eventInfo['address'] ?? '';
    @endphp

    <main class="min-h-screen pb-28 pt-2 px-2 sm:px-4 relative">
        <div class="mx-auto w-full max-w-[950px] mt-2 sm:mt-4">

            <!-- Event Banner Image -->
            <div class="w-full overflow-hidden relative">
                <img src="{{ $eventBanner }}" alt="{{ $eventInfo['title'] ?? 'Event Banner' }}"
                    width="6667" height="2500" class="block w-full h-auto" />
            </div>

            <!-- Main Form Card Details -->
            <div class="pt-5 pb-6 sm:pt-7 sm:pb-8">

                @php
                    $selectedCategoryName = $selectedCategory['name'] ?? ($selectedCategory['title'] ?? 'Registration');
                @endphp

                <!-- Page Header -->
                <!-- <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                        <button onclick="window.history.back()" aria-label="Back"
                            class="shrink-0 text-neutral-800 hover:text-black flex items-center justify-center p-1 -ml-1">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                        </button>
                        <h1 class="text-[24px] sm:text-[28px] text-[#0a0a0a] font-bold tracking-tight leading-tight">
                            {{ $eventInfo['title'] ?? config('app.name') }}
                        </h1>
                    </div>

                    <div
                        class="flex flex-wrap items-center gap-2 text-[14px] sm:text-[15px] text-neutral-500 font-normal pl-[30px] mt-1.5">
                        <span>{{ $eventDateRange }}</span>
                        @if (!empty($eventAddress))
                            <span class="text-neutral-300">|</span>
                            <span>{{ $eventAddress }}</span>
                        @endif
                    </div>
                </div> -->

                <!-- <div class="h-px bg-neutral-200 my-8"></div> -->

                <section class="grid grid-cols-1 gap-8 items-start">
                    <div>
                        <h2 class="text-[26px] sm:text-[32px] font-bold leading-tight tracking-[-0.03em] text-[#0a0a0a]">
                            {{ ($selectedCategory['category_name'] ?? 'Delegate') . ' Registration' }}
                        </h2>

                        <!-- Combined Form Card container -->
                        <div class="rounded-xl p-4 shadow-sm sm:p-6 mt-6 bg-[#ededee]">
                            <div class="flex items-center gap-3">
                                <div class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z"
                                            stroke="#0A0A0A" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path
                                            d="M20.5901 22C20.5901 18.13 16.7402 15 12.0001 15C7.26011 15 3.41016 18.13 3.41016 22"
                                            stroke="#0A0A0A" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-[16px] leading-tight text-[#0a0a0a]">Attendee</h3>
                                    <p class="text-[13px] leading-tight text-neutral-500 mt-0.5">{{ $selectedCategoryName }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-4 h-px bg-neutral-200"></div>

                            <!-- Dynamic Validation Error Alert -->
                            <div id="formErrors"
                                class="hidden bg-red-50 border border-red-200 p-4 rounded-lg mb-6 mt-5 text-left">
                                <h5 class="text-red-800 font-bold text-sm mb-1 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                        </path>
                                    </svg>
                                    Please fix the following validation errors:
                                </h5>
                                <ul id="errorList" class="list-disc pl-5 text-xs text-red-700 space-y-1"></ul>
                            </div>

                            <!-- Dynamic Registration Form -->
                            @php
                                // Short inputs sit two per row on larger screens; options, uploads,
                                // dependent and long-label fields span the full row. An unpaired
                                // short field stretches to full width so no row is left half empty.
                                $formFields = array_values(array_map(function ($f) {
                                    $t = $f['type'] ?? 'text';
                                    $f['_wide'] = in_array($t, ['radio', 'checkbox', 'textarea', 'image'], true)
                                        || in_array($f['validationAs'] ?? null, ['profile_picture', 'image'], true)
                                        || isset($f['depends_on'])
                                        || mb_strlen(strip_tags($f['label'] ?? '')) > 38;
                                    return $f;
                                }, $fields));
                                $run = 0;
                                foreach ($formFields as $i => $f) {
                                    if ($f['_wide']) {
                                        if ($run % 2 === 1) $formFields[$i - 1]['_wide'] = true;
                                        $run = 0;
                                    } else {
                                        $run++;
                                    }
                                }
                                if ($run % 2 === 1) $formFields[count($formFields) - 1]['_wide'] = true;
                            @endphp

                            <form id="conclaveRegistrationForm" class="mt-5 grid grid-cols-1 gap-x-5 gap-y-5 sm:grid-cols-2">
                                @csrf

                                @foreach ($formFields as $field)
                                    @php
                                        $name = $field['name'];
                                        $label = $field['label'] ?? ucfirst($name);
                                        $type = $field['type'] ?? 'text';
                                        $required = !empty($field['required']);
                                        $placeholder = $field['placeholder'] ?? '';
                                    @endphp

                                    <div class="field-wrapper text-left {{ $field['_wide'] ? 'sm:col-span-2' : '' }} @if (isset($field['depends_on'])) hidden @endif"
                                        @if (isset($field['depends_on'])) data-depends-on="{{ $field['depends_on'] }}"
                                        data-depends-value="{{ $field['depends_value'] }}" @endif>

                                        @if ($type !== 'checkbox' || (isset($field['options']) && is_array($field['options']) && count($field['options']) > 0))
                                            <label class="block text-[14px] font-medium text-gray-900">{!! $label !!}
                                                @if ($required || isset($field['depends_on']))
                                                    *
                                                @endif
                                            </label>
                                        @endif

                                        @if (isset($field['validationAs']) && $field['validationAs'] === 'profile_picture')
                                            <!-- Profile Picture File Upload -->
                                            <div class="mt-2" id="profile_media_section">
                                                <div class="flex gap-2 mb-2 select-tabs">
                                                    <button type="button"
                                                        class="px-3 py-1 text-sm bg-black text-white rounded-md"
                                                        onclick="switchMediaTab('profile', 'upload')">Upload</button>
                                                    <button type="button"
                                                        class="px-3 py-1 text-sm bg-neutral-200 text-black rounded-md"
                                                        onclick="switchMediaTab('profile', 'camera')">Take Image</button>
                                                </div>
                                                <!-- Upload Drag & Drop / Click Zone -->
                                                <div id="profile_upload_tab"
                                                    class="media-dropzone rounded-xl border border-dashed border-neutral-300 bg-white p-6 text-center hover:bg-neutral-50 cursor-pointer">
                                                    <input type="file" name="{{ $name }}_file" accept="image/*"
                                                        class="hidden" id="{{ $name }}_input">
                                                    <label for="{{ $name }}_input" class="cursor-pointer">
                                                        <div
                                                            class="mx-auto grid h-12 w-12 place-items-center rounded-lg bg-neutral-100">
                                                            <svg class="h-6 w-6 text-neutral-500" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                        <p class="mt-3 text-[14px] text-neutral-600"><strong>Drag & drop or
                                                                click
                                                                here</strong> to upload.</p>
                                                        <p
                                                            class="mt-1 flex items-center justify-center gap-1 text-[12px] text-neutral-400">
                                                            Supported Format
                                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                                stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </p>
                                                    </label>
                                                </div>

                                                <div id="profile_camera_tab"
                                                    class="rounded-xl border border-neutral-300 bg-white p-4 text-center hidden">
                                                    <div id="profile_video_container"
                                                        class="relative w-full max-w-[300px] mx-auto rounded-lg overflow-hidden hidden bg-black"
                                                        style="aspect-ratio: 3.5 / 4.5;">
                                                        <video id="profile_video" autoplay
                                                            class="w-full h-full object-cover hidden"
                                                            style="transform: scaleX(-1);"></video>
                                                        <div
                                                            class="absolute inset-0 pointer-events-none flex items-center justify-center">
                                                            <svg class="w-full h-full opacity-60" viewBox="0 0 100 128"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                                    d="M0 0H100V128H0V0ZM50 16C37.8497 16 28 26.7452 28 40C28 53.2548 37.8497 64 50 64C62.1503 64 72 53.2548 72 40C72 26.7452 62.1503 16 50 16ZM50 72C29.0134 72 12 85.536 12 102.222V112H88V102.222C88 85.536 70.9866 72 50 72Z"
                                                                    fill="#000000" />
                                                                <path
                                                                    d="M50 16C37.8497 16 28 26.7452 28 40C28 53.2548 37.8497 64 50 64C62.1503 64 72 53.2548 72 40C72 26.7452 62.1503 16 50 16Z"
                                                                    stroke="#ffffff" stroke-width="1.5"
                                                                    stroke-dasharray="3 3" />
                                                                <path
                                                                    d="M50 72C29.0134 72 12 85.536 12 102.222V112H88V102.222C88 85.536 70.9866 72 50 72Z"
                                                                    stroke="#ffffff" stroke-width="1.5"
                                                                    stroke-dasharray="3 3" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <canvas id="profile_canvas"
                                                        class="hidden w-full max-w-[300px] mx-auto rounded-lg"></canvas>

                                                    <div id="profile_bg_instruction"
                                                        class="hidden mt-3 px-3 py-2 bg-blue-50 border border-blue-200 text-blue-800 rounded-lg text-xs font-medium text-left flex items-start gap-2 max-w-[300px] mx-auto">
                                                        <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none"
                                                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <span>Position your face within the guide and ensure your background
                                                            is
                                                            <strong>solid white</strong>.</span>
                                                    </div>

                                                    <div class="mt-4 flex justify-center gap-3">
                                                        <button type="button" id="profile_start_camera"
                                                            class="px-4 py-2 bg-neutral-800 text-white rounded-lg text-sm font-semibold transition-all hover:bg-black">Start
                                                            Camera</button>
                                                        <button type="button" id="profile_capture_btn"
                                                            class="hidden px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition-all">Capture
                                                            Photo</button>
                                                        <button type="button" id="profile_mirror_btn"
                                                            class="hidden px-4 py-2 bg-neutral-100 text-neutral-700 border border-neutral-200 rounded-lg text-sm font-semibold transition-all">Mirror</button>
                                                    </div>
                                                    <p class="mt-3 text-[11px] text-neutral-500">AI Validation: Ensure only
                                                        one
                                                        person,
                                                        clear visibility, and human face.</p>
                                                </div>

                                                <!-- Loader Container -->
                                                <div id="{{ $name }}_loading"
                                                    class="hidden mt-2 p-6 rounded-xl border border-neutral-200 bg-white text-center">
                                                    <div
                                                        class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-neutral-200 border-t-black">
                                                    </div>
                                                    <p class="mt-2 text-sm text-neutral-500 font-medium">Uploading profile
                                                        picture,
                                                        please wait...</p>
                                                </div>
                                                <!-- Image Preview Container -->
                                                <div id="{{ $name }}_preview_container"
                                                    class="hidden mt-4 p-4 rounded-xl border border-neutral-200 bg-white flex items-center gap-4 relative transition-all duration-300 ease-in-out hover:shadow-md">
                                                    <img id="{{ $name }}_preview_img" src=""
                                                        class="h-20 w-20 object-cover rounded-lg border border-neutral-100 shadow-sm"
                                                        alt="Preview">
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-semibold text-neutral-800 truncate"
                                                            id="{{ $name }}_preview_name">uploaded_image.jpg</p>
                                                        <p
                                                            class="text-xs text-red-600 flex items-center gap-1 mt-0.5 font-medium">
                                                            <svg class="w-4 h-4 text-red-500" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            Uploaded successfully
                                                        </p>
                                                    </div>
                                                    <button type="button"
                                                        class="p-2 rounded-lg text-neutral-400 hover:text-red-500 hover:bg-red-50 transition-colors duration-200"
                                                        onclick="removeUploadedMedia('{{ $name }}', 'profile')"
                                                        aria-label="Remove image">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="{{ $name }}"
                                                    id="{{ $name }}_base64"
                                                    @if ($required) required @endif>
                                                <input type="hidden" name="{{ $name }}_media_id"
                                                    id="{{ $name }}_media_id">
                                                <input type="hidden" name="{{ $name }}_url"
                                                    id="{{ $name }}_url">
                                            </div>
                                        @elseif ($type === 'image' || ($field['validationAs'] ?? null) === 'image')
                                            <!-- Plain Image File Upload (no camera, no cropper) -->
                                            <div class="mt-2" id="{{ $name }}_media_section">
                                                <!-- Upload Drag & Drop / Click Zone -->
                                                <div id="{{ $name }}_upload_tab"
                                                    class="media-dropzone rounded-xl border border-dashed border-neutral-300 bg-white p-6 text-center hover:bg-neutral-50 cursor-pointer">
                                                    <input type="file" name="{{ $name }}_file"
                                                        accept="image/*" data-media-type="attachment" class="hidden"
                                                        id="{{ $name }}_input">
                                                    <label for="{{ $name }}_input" class="cursor-pointer">
                                                        <div
                                                            class="mx-auto grid h-12 w-12 place-items-center rounded-lg bg-neutral-100">
                                                            <svg class="h-6 w-6 text-neutral-500" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                        <p class="mt-3 text-[14px] text-neutral-600"><strong>Drag & drop or
                                                                click
                                                                here</strong> to upload.</p>
                                                        <p
                                                            class="mt-1 flex items-center justify-center gap-1 text-[12px] text-neutral-400">
                                                            Supported Format
                                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                                                stroke-width="2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </p>
                                                    </label>
                                                </div>

                                                <!-- Loader Container -->
                                                <div id="{{ $name }}_loading"
                                                    class="hidden mt-2 p-6 rounded-xl border border-neutral-200 bg-white text-center">
                                                    <div
                                                        class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-neutral-200 border-t-black">
                                                    </div>
                                                    <p class="mt-2 text-sm text-neutral-500 font-medium">Uploading image,
                                                        please wait...</p>
                                                </div>
                                                <!-- Image Preview Container -->
                                                <div id="{{ $name }}_preview_container"
                                                    class="hidden mt-4 p-4 rounded-xl border border-neutral-200 bg-white flex items-center gap-4 relative transition-all duration-300 ease-in-out hover:shadow-md">
                                                    <img id="{{ $name }}_preview_img" src=""
                                                        class="h-20 w-20 object-cover rounded-lg border border-neutral-100 shadow-sm"
                                                        alt="Preview">
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-semibold text-neutral-800 truncate"
                                                            id="{{ $name }}_preview_name">uploaded_image.jpg</p>
                                                        <p
                                                            class="text-xs text-red-600 flex items-center gap-1 mt-0.5 font-medium">
                                                            <svg class="w-4 h-4 text-red-500" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            Uploaded successfully
                                                        </p>
                                                    </div>
                                                    <button type="button"
                                                        class="p-2 rounded-lg text-neutral-400 hover:text-red-500 hover:bg-red-50 transition-colors duration-200"
                                                        onclick="removeUploadedMedia('{{ $name }}', 'attachment')"
                                                        aria-label="Remove image">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </div>
                                                <input type="hidden" name="{{ $name }}"
                                                    id="{{ $name }}_base64"
                                                    @if ($required) required @endif>
                                                <input type="hidden" name="{{ $name }}_media_id"
                                                    id="{{ $name }}_media_id">
                                                <input type="hidden" name="{{ $name }}_url"
                                                    id="{{ $name }}_url">
                                            </div>
                                        @elseif ($type === 'textarea')
                                            <textarea name="{{ $name }}" placeholder="{{ $placeholder ?: 'Type here' }}"
                                                {{ $required ? 'required' : '' }} rows="4"
                                                class="mt-2 w-full rounded-lg border border-neutral-200 bg-white px-4 py-3 text-sm outline-none focus:border-black transition-all"></textarea>
                                        @elseif($type === 'select')
                                            <div class="relative mt-2">
                                                <select name="{{ $name }}" {{ $required ? 'required' : '' }}
                                                    class="searchable-select h-12 w-full rounded-lg border border-neutral-200 bg-white px-4 text-sm outline-none focus:border-black transition-all appearance-none cursor-pointer">
                                                    <option value="" disabled selected hidden>Select</option>
                                                    @if (isset($field['options']) && is_array($field['options']))
                                                        @foreach ($field['options'] as $key => $option)
                                                            @php
                                                                $optValue = is_array($option)
                                                                    ? $option['value'] ?? ''
                                                                    : (is_string($key) && !is_numeric($key)
                                                                        ? $key
                                                                        : $option);
                                                                $optText = is_array($option)
                                                                    ? $option['text'] ?? $optValue
                                                                    : $option;
                                                            @endphp
                                                            @if ($optValue !== '')
                                                                <option value="{{ $optValue }}">{{ $optText }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </select>
                                                <div
                                                    class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-xs text-gray-400">
                                                    &#9660;
                                                </div>
                                            </div>
                                        @elseif($type === 'radio')
                                            @php
                                                // Short options (Dr./Mr./Ms.) go in one row; longer ones in a 2-column grid.
                                                $shortOptions = collect($field['options'] ?? [])->every(
                                                    fn($o) => mb_strlen((string) (is_array($o) ? $o['text'] ?? ($o['value'] ?? '') : $o)) <= 22,
                                                );
                                            @endphp
                                            <div class="mt-2 text-sm text-gray-900 {{ $shortOptions ? 'flex flex-wrap gap-3' : 'grid grid-cols-1 gap-3 sm:grid-cols-2' }}">
                                                @if (isset($field['options']) && is_array($field['options']))
                                                    @foreach ($field['options'] as $index => $option)
                                                        @php
                                                            $optValue = is_array($option)
                                                                ? $option['value'] ?? ''
                                                                : (is_string($index) && !is_numeric($index)
                                                                    ? $index
                                                                    : $option);
                                                            $optText = is_array($option)
                                                                ? $option['text'] ?? $optValue
                                                                : $option;
                                                            $radioId = $name . '_' . $index;

                                                            $hasInfo = false;
                                                            $infoTitle = '';
                                                            $infoDesc = '';
                                                            $infoImg = '';
                                                            $infoMobImg = '';

                                                            if (str_contains(strtolower($optText), 'iconic')) {
                                                                $hasInfo = true;
                                                                $infoTitle = 'Iconic Landmarks Tour';
                                                                $infoImg = asset('public/images/iconic.png');
                                                                $infoMobImg = asset('public/images/mobile-iconic.png');
                                                                $infoDesc =
                                                                    "Step into the heart of Ancient Rome and uncover the legacy of one of history's greatest civilizations. Visit the iconic Colosseum, wander through the fascinating ruins of the Roman Forum, and explore Palatine Hill, once the center of imperial power.";
                                                            } elseif (str_contains(strtolower($optText), 'vatican')) {
                                                                $hasInfo = true;
                                                                $infoTitle = 'Vatican Insider Tour';
                                                                $infoImg = asset('public/images/vatican.png');
                                                                $infoMobImg = asset('public/images/mobile-vatican.png');
                                                                $infoDesc =
                                                                    "Experience Rome through the eyes of a Vatican insider as you explore one of the world's most revered cultural and spiritual destinations.";
                                                            } elseif (str_contains(strtolower($optText), 'tuscany')) {
                                                                $hasInfo = true;
                                                                $infoTitle = 'Tuscany & Montepulciano Tour';
                                                                $infoImg = asset('public/images/tuscany.png');
                                                                $infoMobImg = asset('public/images/mobile-tuscany.png');
                                                                $infoDesc =
                                                                    'Escape the city and journey into the picturesque Tuscan countryside on a guided day trip from Rome.';
                                                            } elseif (str_contains(strtolower($optText), 'turano')) {
                                                                $hasInfo = true;
                                                                $infoTitle = 'Turano Lake Tour';
                                                                $infoImg = asset('public/images/turano.png');
                                                                $infoMobImg = asset('public/images/mobile-turano.png');
                                                                $infoDesc =
                                                                    'Venture off the beaten path to discover the hidden beauty of Lake Turano and its surrounding countryside.';
                                                            }
                                                        @endphp
                                                        <div class="flex items-center gap-1 {{ $shortOptions ? 'min-w-[90px] flex-1 sm:min-w-[130px] sm:flex-none' : '' }}">
                                                            <label for="{{ $radioId }}"
                                                                class="flex min-h-[48px] flex-1 items-center gap-3 rounded-lg border border-neutral-200 bg-white px-4 py-2.5 text-sm font-normal text-gray-900 cursor-pointer transition-all hover:border-neutral-400 has-[:checked]:border-black has-[:checked]:ring-1 has-[:checked]:ring-black">
                                                                <input type="radio" id="{{ $radioId }}"
                                                                    name="{{ $name }}"
                                                                    value="{{ $optValue }}"
                                                                    {{ $required ? 'required' : '' }}
                                                                    class="h-[18px] w-[18px] shrink-0 cursor-pointer accent-black" />
                                                                <span class="{{ $shortOptions ? 'whitespace-nowrap' : '' }}">{{ $optText }}</span>
                                                            </label>
                                                            @if ($hasInfo)
                                                                <button type="button"
                                                                    @click="openModal = true; 
                                                                        modalTitle = '{{ addslashes($infoTitle) }}'; 
                                                                        modalImg = '{{ $infoImg }}'; 
                                                                        modalDesc = '{{ addslashes($infoDesc) }}';
                                                                        modalMobImg = '{{ $infoMobImg }}';"
                                                                    class="text-gray-400 hover:text-black transition flex-shrink-0 p-1">
                                                                    <svg class="h-4.5 w-4.5" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                    </svg>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        @elseif($type === 'checkbox')
                                            @if (isset($field['options']) && is_array($field['options']) && count($field['options']) > 0)
                                                <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                                    @foreach ($field['options'] as $index => $option)
                                                        @php
                                                            $optValue = is_array($option)
                                                                ? $option['value'] ?? ''
                                                                : $option;
                                                            $optText = is_array($option)
                                                                ? $option['text'] ?? $optValue
                                                                : $option;
                                                            $checkboxId = $name . '_' . $index;
                                                        @endphp
                                                        <label for="{{ $checkboxId }}"
                                                            class="flex min-h-[48px] items-center gap-3 rounded-lg border border-neutral-200 bg-white px-4 py-2.5 text-sm font-normal text-gray-900 cursor-pointer transition-all hover:border-neutral-400 has-[:checked]:border-black has-[:checked]:ring-1 has-[:checked]:ring-black">
                                                            <input type="checkbox" id="{{ $checkboxId }}"
                                                                name="{{ $name }}[]" value="{{ $optValue }}"
                                                                class="h-[18px] w-[18px] shrink-0 rounded cursor-pointer accent-black" />
                                                            <span>{{ $optText }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div>
                                                    <label for="{{ $name }}"
                                                        class="flex items-start gap-3 rounded-lg border border-neutral-200 bg-white p-4 text-[14px] leading-relaxed font-normal text-gray-900 cursor-pointer transition-all hover:border-neutral-400 has-[:checked]:border-black">
                                                        <input type="checkbox" id="{{ $name }}"
                                                            name="{{ $name }}" value="1"
                                                            {{ $required ? 'required' : '' }}
                                                            class="mt-0.5 h-[18px] w-[18px] shrink-0 rounded cursor-pointer accent-black" />
                                                        <span>{!! $label !!}@if ($required || isset($field['depends_on']))
                                                                *
                                                            @endif
                                                        </span>
                                                    </label>
                                                </div>
                                            @endif
                                        @else
                                            @php
                                                $isPhoneLikeField =
                                                    $type === 'tel' ||
                                                    ($field['validationAs'] ?? null) === 'phone' ||
                                                    strpos(strtolower($name), 'phone') !== false;
                                            @endphp
                                            <input type="{{ $isPhoneLikeField ? 'tel' : $type }}"
                                                name="{{ $name }}"
                                                placeholder="{{ $placeholder ?: 'Type here' }}"
                                                {{ $required ? 'required' : '' }}
                                                class="mt-2 h-12 w-full rounded-lg border border-neutral-200 bg-white px-4 text-sm outline-none focus:border-black transition-all {{ $isPhoneLikeField ? 'phone-input' : '' }}" />
                                        @endif
                                    </div>
                                @endforeach

                                <!-- Submit Button aligned to the right matching the reference layout -->
                                <div class="mt-3 flex justify-end sm:col-span-2">
                                    <button type="submit" id="submitBtn"
                                        class="flex h-12 items-center gap-2 rounded-lg bg-black px-6 text-sm font-bold text-white transition hover:bg-neutral-800 disabled:opacity-50">
                                        Submit
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </section>

            </div>
        </div>

        <!-- Footer branding matching layout -->
        <!-- <footer
            class="mt-20 flex flex-col items-center py-[20px] border-t mx-auto w-full max-w-[950px] absolute bottom-0 left-0 right-0">
            <img src="{{ asset('public/footer.png') }}" alt="Powered by Dreamcast" class="h-14 w-auto">
        </footer> -->
    </main>

    <!-- Popup modal code -->
    <div x-show="openModal" x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" x-cloak>
        <div @click.away="openModal = false"
            class="bg-white w-full max-w-xl rounded-2xl overflow-hidden shadow-2xl flex flex-col transform transition-all border border-neutral-100">
            <div class="relative w-full aspect-[16/9] bg-neutral-100 flex-shrink-0">
                <img :src="modalImg" alt="Tour Detail Image" class="w-full h-full object-cover hidden md:block">
                <img :src="modalMobImg" alt="Tour Detail Image" class="w-full h-full object-cover block md:hidden">
            </div>
            <div class="p-6 flex flex-col items-center">
                <h3 class="text-lg font-bold text-neutral-900 mb-2" x-text="modalTitle"></h3>
                <p class="text-neutral-500 text-sm leading-relaxed text-center mb-6" x-text="modalDesc"></p>
                <button type="button" @click="openModal = false"
                    class="h-10 px-6 rounded-lg bg-black text-sm font-semibold text-white hover:bg-neutral-800 transition">
                    OK
                </button>
            </div>
        </div>
    </div>

    <!-- Photo Guidelines Modal -->
    <div id="profile_guidelines"
        class="fixed inset-0 z-50 hidden flex items-end sm:items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl w-full max-w-md overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 bg-neutral-900 flex items-center gap-3 shrink-0">
                <svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-white text-base font-bold tracking-tight">Photo Requirements</h3>
            </div>
            <div id="profile_guidelines_scroll" class="px-6 py-5 space-y-4 overflow-y-auto flex-1">
                <p class="text-[13px] text-neutral-500 -mt-1">Please read all guidelines before taking your photo.
                </p>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">White or plain light background</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">No patterns, coloured walls, or clutter
                            behind you.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">Only one person in the frame</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">No other people or objects partially
                            visible.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">Passport-style shot</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">Head and shoulders only, centred within the
                            on-screen guide.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">Face clearly visible</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">Remove sunglasses, mask, cap, or any face
                            covering.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">Good lighting</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">Face must be well-lit with no harsh shadows
                            or backlighting.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">Look straight at the camera</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">Neutral expression, eyes open, mouth closed.
                        </p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">No accessories on the head</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">Remove headbands, scarves, or decorative
                            clips that cover part of the head.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">Photo must be recent</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">The photo should accurately reflect your
                            current appearance.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">Sharp and in focus</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">Avoid blurry or pixelated images — hold the
                            device steady while capturing.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-green-100">
                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[14px] font-semibold text-neutral-800">No heavy makeup or face paint</p>
                        <p class="text-[13px] text-neutral-500 mt-0.5">Natural appearance preferred; face paint or
                            theatrical makeup is not allowed.</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-neutral-100 shrink-0">
                <button type="button" id="profile_proceed_camera"
                    class="w-full py-3 bg-neutral-900 hover:bg-black text-white rounded-xl text-[15px] font-semibold transition-all opacity-40 pointer-events-none"
                    disabled>
                    I Understand, Open Camera
                </button>
                <p id="profile_guidelines_hint" class="mt-2 text-center text-[11px] text-neutral-400">Scroll down
                    to read all requirements</p>
            </div>
        </div>
    </div>

    <!-- Cropper Modal -->
    <div id="cropperModal"
        class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl flex flex-col">
            <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-neutral-900">Crop Image</h3>
                <button type="button" id="closeCropperModal" class="text-neutral-400 hover:text-neutral-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-6 flex-1 min-h-[500px] flex items-center justify-center bg-neutral-50 relative overflow-hidden">
                <div class="w-full max-h-[560px] overflow-hidden flex items-center justify-center">
                    <img id="cropperImage" class="max-w-full block" src="" alt="To Crop"
                        style="max-height: 560px;">
                </div>
            </div>
            <div class="px-6 py-4 border-t border-neutral-100 flex justify-end gap-3">
                <button type="button" id="cancelCropBtn"
                    class="px-4 py-2 border border-neutral-200 rounded-lg text-sm font-semibold hover:bg-neutral-50 transition-colors">Cancel</button>
                <button type="button" id="confirmCropBtn"
                    class="px-4 py-2 bg-black text-white rounded-lg text-sm font-semibold hover:bg-neutral-900 transition-colors">Crop
                    & Upload</button>
            </div>
        </div>
    </div>

    <!-- Submitting spinner modal -->
    <div id="submittingModal"
        class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50 transition-opacity">
        <div
            class="p-8 rounded-2xl max-w-sm text-center bg-white flex flex-col items-center shadow-2xl border border-neutral-100">
            <div class="w-10 h-10 rounded-full border-4 border-neutral-200 border-t-black animate-spin mb-4"></div>
            <h4 class="font-bold text-[#0a0a0a] text-base">Registering...</h4>
            <p class="text-neutral-400 text-xs mt-2 leading-relaxed">Please wait while we secure your Conclave
                registration.</p>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* intl-tel-input integration tweaks */
        .iti__selected-flag {
            background-color: transparent !important;
            padding-left: 14px !important;
            padding-right: 10px !important;
            border-right: 1px solid #e5e5e5;
            height: 100%;
        }

        .iti--show-selected-dial-code .iti__selected-flag {
            width: auto !important;
            min-width: 76px;
        }

        .iti--show-selected-dial-code .iti__selected-dial-code {
            font-size: 14px;
            font-weight: 500;
            margin-left: 8px;
            color: #090909;
        }
    </style>
@endsection

@push('styles')
    <!-- Cropper.js CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" />
@endpush

@push('scripts')
    <!-- Cropper.js JS CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <script>
        const form = document.getElementById('conclaveRegistrationForm');
        const formErrors = document.getElementById('formErrors');
        const errorList = document.getElementById('errorList');
        const submittingModal = document.getElementById('submittingModal');
        const submitBtn = document.getElementById('submitBtn');
        const thankYouUrlTemplate =
            "{{ route('web.register.thankyou', ['code' => '__CODE__']) }}";

        window.addEventListener('pageshow', (event) => {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        });

        const itiInstances = new Map();
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll(".phone-input").forEach((phoneElement) => {
                itiInstances.set(phoneElement, window.intlTelInput(phoneElement, {
                    initialCountry: "ae",
                    showSelectedDialCode: true,
                    countrySearch: true,
                    i18n: {
                        searchPlaceholder: "Search Code",
                    },
                    // flags enabled
                    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/19.5.7/js/utils.js",
                }));

                // Keep the input's left padding in sync with the flag/dial-code
                // box's actual (variable) width so the text never overlaps it.
                const syncPhonePadding = () => {
                    const flagBox = phoneElement.closest('.iti')?.querySelector('.iti__selected-flag');
                    if (flagBox) {
                        phoneElement.style.paddingLeft = (flagBox.offsetWidth + 14) + 'px';
                    }
                };
                requestAnimationFrame(syncPhonePadding);
                phoneElement.addEventListener('countrychange', syncPhonePadding);
            });

            document.querySelectorAll('#conclaveRegistrationForm select.searchable-select').forEach(
                enhanceSelect);

            setupIndustryInfoCard();
        });

        // ─── Industry Info Card ───────────
        const INDUSTRY_INFO = {
            'Agriculture': {
                title: 'Agri Multiplier Current Account',
                desc: 'We offer Agri Multiplier Current Account. To address the seasonal nature of business, get an option to maintain Quarterly Average Balance.',
                url: 'https://www.idfcfirst.bank.in/business-banking/current-account/agri-multiplier-account',
            },
            'Real Estate / Construction': {
                title: 'RERA Account',
                desc: 'IDFC FIRST bank offers a comprehensive RERA Account solution to meet regulatory requirements and support smooth project execution while you get benefit of digital escrow account.',
                url: 'https://www.idfcfirst.bank.in/business-banking/rera-account',
            },
            'Professionals (CA, Lawyer, Doctor)': {
                title: 'Dynamic Current Account',
                desc: 'We offer Dynamic Current Account which offers you Zero Balance Account so enjoy no minimum average balance requirement for the current account.',
                url: 'https://www.idfcfirst.bank.in/business-banking/current-account/dynamic-current-account',
            },
            'Startup': {
                title: 'Startup Current Account',
                desc: 'Enjoy IDFC FIRST Startup Account with no minimum average balance requirement for the current account up to initial 3 years.',
                url: 'https://www.idfcfirst.bank.in/business-banking/current-account/startup-current-account',
            },
            'IT/Tech service': {
                title: 'BRAVO Auto Sweep Facility',
                desc: 'Convert the idle funds in your current account into a fixed deposit with the BRAVO Auto Sweep feature offered by IDFC FIRST Bank.',
                url: 'https://www.idfcfirst.bank.in/business-banking/current-account/bravo-facility',
            },
            'Online Retails': {
                title: 'Platinum Current Account',
                desc: 'With IDFC FIRST Current Account start your online business with zero set-up and annual maintenance charges on Payment Gateway.',
                url: 'https://www.idfcfirst.bank.in/business-banking/current-account/platinum-current-account',
            },
            'Import/Export': {
                title: 'Zero Forex Markup Account',
                desc: 'We offer three zero forex markup current account options: Titanium, Palladium, and Quantum — made for export-import businesses that handle foreign exchange often, so you keep more of your profits.',
                url: 'https://www.idfcfirst.bank.in/business-banking/current-account/zero-forex-markup-account',
            },
            'Others': {
                title: 'BRAVO Auto Sweep Facility',
                desc: 'Convert your idle funds in your current account into a fixed deposit with the BRAVO Auto Sweep feature offered by IDFC FIRST Bank.',
                url: 'https://www.idfcfirst.bank.in/business-banking/current-account/bravo-facility',
            },
        };

        function setupIndustryInfoCard() {
            const industrySelect = document.getElementById('industry_select');
            const card = document.getElementById('industry_info_card');
            if (!industrySelect || !card) return;

            const titleEl = document.getElementById('industry_info_title');
            const descEl = document.getElementById('industry_info_desc');
            const linkEl = document.getElementById('industry_info_link');

            function render() {
                const info = INDUSTRY_INFO[industrySelect.value];
                if (!info) {
                    card.classList.add('hidden');
                    return;
                }
                titleEl.textContent = info.title;
                descEl.textContent = info.desc;
                linkEl.href = info.url;
                linkEl.innerHTML = info.url;
                card.classList.remove('hidden');
            }

            industrySelect.addEventListener('change', render);
            render();
        }

        // ─── Searchable Select Dropdown UI ───────────
        function buildSelectOptionsData(selectEl) {
            return Array.from(selectEl.options)
                .filter(opt => opt.value !== '')
                .map(opt => ({
                    value: opt.value,
                    text: opt.textContent.trim(),
                    disabled: opt.disabled
                }));
        }

        function getSelectPlaceholderText(selectEl) {
            const placeholderOpt = selectEl.querySelector('option[value=""]');
            return placeholderOpt ? placeholderOpt.textContent.trim() : 'Select';
        }

        function closeAllSelectPanels(except) {
            document.querySelectorAll('.searchable-select-panel').forEach(panel => {
                if (panel !== except) panel.classList.add('hidden');
            });
        }

        function refreshSelectUI(selectEl) {
            if (selectEl && typeof selectEl._searchableSelectRefresh === 'function') {
                selectEl._searchableSelectRefresh();
            }
        }

        function enhanceSelect(selectEl) {
            if (!selectEl) return;
            if (selectEl.dataset.enhanced === 'true') {
                refreshSelectUI(selectEl);
                return;
            }
            const parent = selectEl.parentElement;
            if (!parent) return;
            selectEl.dataset.enhanced = 'true';

            // Remove decorative arrow siblings left over from the native select markup
            Array.from(parent.children).forEach(child => {
                if (child !== selectEl) child.remove();
            });

            parent.classList.add('searchable-select-container', 'relative');
            selectEl.style.cssText = 'opacity: 0; position: absolute; width: 1px; height: 1px; padding: 0; margin: 0; overflow: hidden; clip: rect(0, 0, 0, 0); pointer-events: none;';

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className =
                'h-12 w-full rounded-lg border border-neutral-200 bg-white px-4 text-sm text-left flex items-center justify-between gap-2 outline-none focus:border-black transition-all';
            trigger.innerHTML = `
                        <span class="truncate select-trigger-label"></span>
                        <svg class="h-4 w-4 shrink-0 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                        </svg>
                    `;

            const panel = document.createElement('div');
            panel.className =
                'searchable-select-panel hidden absolute z-20 mt-2 w-full rounded-2xl border border-neutral-200 bg-white shadow-lg p-3';
            panel.innerHTML = `
                        <div class="flex items-center gap-2 rounded-xl bg-neutral-100 px-3 py-2.5">
                            <svg class="h-4 w-4 shrink-0 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" placeholder="Search here" class="select-search-input w-full bg-transparent text-sm outline-none">
                        </div>
                        <div class="select-options-list mt-2 max-h-56 overflow-y-auto"></div>
                    `;

            parent.appendChild(trigger);
            parent.appendChild(panel);

            const searchInput = panel.querySelector('.select-search-input');
            const optionsList = panel.querySelector('.select-options-list');
            const triggerLabel = trigger.querySelector('.select-trigger-label');

            function renderOptions(filter) {
                const data = buildSelectOptionsData(selectEl);
                const filtered = filter ?
                    data.filter(o => o.text.toLowerCase().includes(filter.toLowerCase())) :
                    data;

                optionsList.innerHTML = '';

                if (!filtered.length) {
                    const empty = document.createElement('div');
                    empty.className = 'px-3 py-3 text-sm text-neutral-400 text-center';
                    empty.textContent = 'No results found';
                    optionsList.appendChild(empty);
                    return;
                }

                filtered.forEach(opt => {
                    const item = document.createElement('button');
                    item.type = 'button';
                    const isSelected = opt.value === selectEl.value;
                    item.className = 'w-full text-left px-3 py-2.5 text-sm rounded-lg transition-colors' +
                        (opt.disabled ?
                            ' text-neutral-300 cursor-not-allowed' :
                            ' hover:bg-neutral-100 cursor-pointer') +
                        (isSelected ? ' bg-neutral-100 font-medium' : '');
                    item.textContent = opt.text;
                    item.disabled = opt.disabled;
                    if (!opt.disabled) {
                        item.addEventListener('click', () => {
                            selectEl.value = opt.value;
                            selectEl.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));
                            updateTriggerLabel();
                            panel.classList.add('hidden');
                        });
                    }
                    optionsList.appendChild(item);
                });
            }

            function updateTriggerLabel() {
                const selectedOpt = selectEl.options[selectEl.selectedIndex];
                if (selectEl.value && selectedOpt) {
                    triggerLabel.textContent = selectedOpt.textContent.trim();
                    triggerLabel.classList.remove('text-neutral-400');
                    triggerLabel.classList.add('text-neutral-900');
                } else {
                    triggerLabel.textContent = getSelectPlaceholderText(selectEl);
                    triggerLabel.classList.add('text-neutral-400');
                    triggerLabel.classList.remove('text-neutral-900');
                }
            }

            trigger.addEventListener('click', () => {
                const isCurrentlyOpen = !panel.classList.contains('hidden');
                closeAllSelectPanels();
                if (!isCurrentlyOpen) {
                    panel.classList.remove('hidden');
                    searchInput.value = '';
                    renderOptions();
                    setTimeout(() => searchInput.focus(), 0);
                }
            });

            searchInput.addEventListener('input', () => renderOptions(searchInput.value));
            searchInput.addEventListener('click', e => e.stopPropagation());
            panel.addEventListener('click', e => e.stopPropagation());

            selectEl._searchableSelectRefresh = () => {
                updateTriggerLabel();
                if (!panel.classList.contains('hidden')) renderOptions(searchInput.value);
            };

            selectEl.addEventListener('invalid', () => {
                trigger.focus();
                trigger.classList.add('border-red-500');
            });

            selectEl.addEventListener('change', () => {
                trigger.classList.remove('border-red-500');
            });

            updateTriggerLabel();
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.searchable-select-container')) {
                closeAllSelectPanels();
            }
        });

        function updateDependencies() {
            document.querySelectorAll('[data-depends-on]').forEach(container => {
                const targetName = container.getAttribute('data-depends-on');
                const targetValue = container.getAttribute('data-depends-value');

                const targetField = form.querySelector(`[name="${targetName}"]`);
                if (targetField) {
                    let actualValue = '';

                    if (targetField.type === 'radio') {
                        const checkedRadio = form.querySelector(`[name="${targetName}"]:checked`);
                        actualValue = checkedRadio ? checkedRadio.value : '';
                    } else if (targetField.type === 'checkbox') {
                        actualValue = targetField.checked ? targetField.value : '';
                    } else {
                        actualValue = targetField.value;
                    }

                    const isMatch = String(actualValue).trim().toLowerCase() === String(targetValue).trim()
                        .toLowerCase();

                    if (isMatch) {
                        container.classList.remove('hidden');
                        container.querySelectorAll('input, select, textarea').forEach(input => {
                            input.required = true;
                        });
                    } else {
                        container.classList.add('hidden');
                        container.querySelectorAll('input, select, textarea').forEach(input => {
                            input.required = false;
                        });
                    }
                }
            });
        }

        form.addEventListener('change', updateDependencies);
        form.addEventListener('input', updateDependencies);
        updateDependencies();

        function enforcePairUnique(field1Name, field2Name, labelName1, labelName2, e) {
            const radios1 = form.querySelectorAll(`[name="${field1Name}"]`);
            const radios2 = form.querySelectorAll(`[name="${field2Name}"]`);

            const select1 = form.querySelector(`select[name="${field1Name}"]`);
            const select2 = form.querySelector(`select[name="${field2Name}"]`);

            let val1 = '';
            let val2 = '';

            if (select1) {
                val1 = select1.value;
            } else if (radios1.length > 0) {
                const checked = form.querySelector(`[name="${field1Name}"]:checked`);
                val1 = checked ? checked.value : '';
            }

            if (select2) {
                val2 = select2.value;
            } else if (radios2.length > 0) {
                const checked = form.querySelector(`[name="${field2Name}"]:checked`);
                val2 = checked ? checked.value : '';
            }

            const isNone = (val) => String(val).toLowerCase().includes('none');

            if (val1 && val2 && val1 === val2 && !isNone(val1)) {
                if (e && (e.target.name === field1Name || e.target.name === field2Name)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Duplicate Tour Selection',
                        text: `You cannot select the same tour for both ${labelName1} and ${labelName2}. Please choose a different tour.`,
                        confirmButtonColor: '#000000'
                    });

                    if (e.target.name === field1Name) {
                        if (select1) {
                            select1.value = '';
                        } else {
                            radios1.forEach(r => r.checked = false);
                        }
                        val1 = '';
                    } else {
                        if (select2) {
                            select2.value = '';
                        } else {
                            radios2.forEach(r => r.checked = false);
                        }
                        val2 = '';
                    }
                } else if (!e) {
                    // Silent reset on load
                    if (select2) {
                        select2.value = '';
                    } else {
                        radios2.forEach(r => r.checked = false);
                    }
                    val2 = '';
                }
            }

            // Update disabled state for Field 1 based on Field 2 value
            if (select1) {
                select1.querySelectorAll('option').forEach(opt => {
                    if (opt.value && opt.value === val2 && !isNone(opt.value)) {
                        opt.disabled = true;
                    } else {
                        if (opt.value !== "") {
                            opt.disabled = false;
                        }
                    }
                });
            } else if (radios1.length > 0) {
                radios1.forEach(radio => {
                    if (radio.value === val2 && !isNone(radio.value)) {
                        radio.disabled = true;
                        const label = radio.closest('label');
                        if (label) label.classList.add('opacity-50', 'pointer-events-none');
                    } else {
                        radio.disabled = false;
                        const label = radio.closest('label');
                        if (label) label.classList.remove('opacity-50', 'pointer-events-none');
                    }
                });
            }

            // Update disabled state for Field 2 based on Field 1 value
            if (select2) {
                select2.querySelectorAll('option').forEach(opt => {
                    if (opt.value && opt.value === val1 && !isNone(opt.value)) {
                        opt.disabled = true;
                    } else {
                        if (opt.value !== "") {
                            opt.disabled = false;
                        }
                    }
                });
            } else if (radios2.length > 0) {
                radios2.forEach(radio => {
                    if (radio.value === val1 && !isNone(radio.value)) {
                        radio.disabled = true;
                        const label = radio.closest('label');
                        if (label) label.classList.add('opacity-50', 'pointer-events-none');
                    } else {
                        radio.disabled = false;
                        const label = radio.closest('label');
                        if (label) label.classList.remove('opacity-50', 'pointer-events-none');
                    }
                });
            }

            refreshSelectUI(select1);
            refreshSelectUI(select2);
        }

        function enforceUniqueTours(e) {
            enforcePairUnique('tuesday_oc_1781509825370', 'friday_oct_1781509923368', 'Tuesday', 'Friday', e);
            enforcePairUnique('wednesday__1781510095333', 'thursday_o_1781510140867', 'Wednesday', 'Thursday', e);
        }

        form.addEventListener('change', enforceUniqueTours);
        enforceUniqueTours();

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            formErrors.classList.add('hidden');
            errorList.innerHTML = '';

            for (const [phoneInput, phoneIti] of itiInstances) {
                if (phoneInput.value.trim() && !phoneIti.isValidNumber()) {
                    formErrors.classList.remove('hidden');
                    const li = document.createElement('li');
                    li.innerText = 'Please enter a valid phone number.';
                    errorList.appendChild(li);
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    return;
                }
            }

            const missingSelects = [];
            form.querySelectorAll('.field-wrapper').forEach(wrapper => {
                if (wrapper.classList.contains('hidden')) return;
                const sel = wrapper.querySelector('select[required]');
                if (sel && !sel.value) missingSelects.push({
                    sel,
                    wrapper
                });
            });
            if (missingSelects.length) {
                formErrors.classList.remove('hidden');
                missingSelects.forEach(({
                    sel,
                    wrapper
                }) => {
                    const labelEl = wrapper.querySelector('label');
                    const li = document.createElement('li');
                    li.innerText =
                        `Please select ${labelEl ? labelEl.textContent.replace('*', '').trim() : 'a value'}.`;
                    errorList.appendChild(li);
                });
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                return;
            }

            // Confirm email validation check
            const emailInput = form.querySelector('[name="email"]');
            const confirmEmailInput = form.querySelector('[name="confirm_em_1784541957707"]') || form.querySelector('[name*="confirm_em"]');
            if (emailInput && confirmEmailInput && confirmEmailInput.value.trim() !== '' && emailInput.value.trim().toLowerCase() !== confirmEmailInput.value.trim().toLowerCase()) {
                formErrors.classList.remove('hidden');
                const li = document.createElement('li');
                li.innerText = 'Confirm Email Address must match Email Address.';
                errorList.appendChild(li);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
                return;
            }

            submittingModal.classList.remove('hidden');
            if (submitBtn) submitBtn.disabled = true;

            const formData = new FormData(form);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });

            for (const [phoneInput, phoneIti] of itiInstances) {
                if (!phoneInput.value.trim()) continue;

                // RegPlus expects phone fields as { country_code, country_short_code, value }
                const countryData = phoneIti.getSelectedCountryData();
                const dialCode = '+' + countryData.dialCode;
                data[phoneInput.name] = {
                    country_code: dialCode,
                    country_short_code: (countryData.iso2 || '').toUpperCase(),
                    value: phoneIti.getNumber().replace(dialCode, '').replace(/\D/g, ''),
                };
            }

            fetch("{{ route('web.register.submit') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(async response => {
                    let resData;
                    try {
                        resData = await response.json();
                    } catch (e) {
                        throw { message: 'Server returned invalid response. Please try again.' };
                    }
                    if (response.ok && resData.status === 'success') {
                        const targetPaymentLink = resData.data?.payment_link || '';
                        if (targetPaymentLink) {
                            submittingModal.classList.add('hidden');
                            window.location.href = targetPaymentLink;
                        } else {
                            const firstName = encodeURIComponent(document.querySelector(
                                '[name="first_name"]')?.value || 'Demo');
                            const lastName = encodeURIComponent(document.querySelector('[name="last_name"]')
                                ?.value || 'User');
                            window.location.href = thankYouUrlTemplate.replace('__CODE__',
                                    encodeURIComponent(
                                        resData.data.unique_code)) +
                                `?first_name=${firstName}&last_name=${lastName}`;
                        }
                    } else {
                        throw resData;
                    }
                })
                .catch(err => {
                    submittingModal.classList.add('hidden');
                    if (submitBtn) submitBtn.disabled = false;
                    console.error('Registration processing error:', err);

                    const message = err.message || 'Registration failed. Please check inputs and try again.';
                    const validationErrors = err.errors || {};

                    const mainLi = document.createElement('li');
                    mainLi.innerText = message;
                    errorList.appendChild(mainLi);

                    Object.keys(validationErrors).forEach(field => {
                        validationErrors[field].forEach(item => {
                            const li = document.createElement('li');
                            li.innerText = `${item}`;
                            errorList.appendChild(li);
                        });
                    });

                    formErrors.classList.remove('hidden');
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
        });

        // Dynamic Country, State, and City dropdown implementation
        (async function() {
            try {
                // Fetch countries and states JSON arrays
                const countriesRes = await fetch("{{ asset('public/json/countries.json') }}");
                const statesRes = await fetch("{{ asset('public/json/states.json') }}");

                if (!countriesRes.ok || !statesRes.ok) {
                    console.warn("Country or State JSON files could not be loaded.");
                    return;
                }

                const countries = await countriesRes.json();
                const allStates = await statesRes.json();

                const form = document.getElementById('conclaveRegistrationForm');
                if (!form) return;

                // Helper to convert inputs/textareas to select dropdown
                function convertToSelect(inputEl, placeholderText) {
                    if (inputEl.tagName === 'SELECT') {
                        enhanceSelect(inputEl);
                        return inputEl;
                    }

                    const selectEl = document.createElement('select');
                    selectEl.name = inputEl.name;
                    selectEl.id = inputEl.id;

                    // Copy classes and strip mt-2 to prevent double margin-top
                    let classes = inputEl.className || '';
                    classes = classes.replace(/\bmt-2\b/g, '').trim();
                    selectEl.className = classes +
                        ' searchable-select appearance-none cursor-pointer pr-10 w-full rounded-lg border border-neutral-200 bg-white px-4 text-sm outline-none focus:border-black transition-all';
                    selectEl.required = inputEl.required;

                    // Copy custom attributes
                    Array.from(inputEl.attributes).forEach(attr => {
                        if (attr.name !== 'type' && attr.name !== 'value' && attr.name !== 'class' && attr
                            .name !== 'name' && attr.name !== 'id') {
                            selectEl.setAttribute(attr.name, attr.value);
                        }
                    });

                    // Add default empty option
                    const defaultOpt = document.createElement('option');
                    defaultOpt.value = '';
                    defaultOpt.textContent = placeholderText || 'Select';
                    defaultOpt.disabled = true;
                    defaultOpt.selected = true;
                    defaultOpt.hidden = true;
                    selectEl.appendChild(defaultOpt);

                    // Wrap select in relative container with arrow indicator
                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative mt-2';

                    const arrow = document.createElement('div');
                    arrow.className =
                        'absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-xs text-gray-400';
                    arrow.innerHTML = '&#9660;';

                    // Replace the element
                    inputEl.parentNode.insertBefore(wrapper, inputEl);
                    wrapper.appendChild(selectEl);
                    wrapper.appendChild(arrow);

                    // Remove original input
                    inputEl.parentNode.removeChild(inputEl);

                    enhanceSelect(selectEl);

                    return selectEl;
                }

                // Identify and convert State and City fields
                const inputs = Array.from(form.querySelectorAll('input, select, textarea'));

                const stateInputs = inputs.filter(el => {
                    const name = el.name.toLowerCase();
                    return name.includes('state') || name.includes('region');
                });

                // Only turn City into a dropdown when a State field exists to drive it
                const cityInputs = stateInputs.length === 0 ? [] : inputs.filter(el => {
                    const name = el.name.toLowerCase();
                    return name.includes('city');
                });

                // Convert identified elements to select
                const stateSelects = stateInputs.map(el => convertToSelect(el, 'Select'));
                const citySelects = cityInputs.map(el => convertToSelect(el, 'Select'));

                // Helper to find associated Country element
                function findCountryEl(stateEl) {
                    const name = stateEl.name.toLowerCase();
                    const countryEls = Array.from(form.querySelectorAll('select, input')).filter(el => {
                        const n = el.name.toLowerCase();
                        return n.includes('country') || n.includes('passport_i_');
                    });

                    if (countryEls.length === 0) return null;
                    if (countryEls.length === 1) return countryEls[0];

                    // Match by keyword "spouse"
                    const isSpouse = name.includes('spouse') || name.includes('passport');
                    const matched = countryEls.find(el => {
                        const n = el.name.toLowerCase();
                        const elIsSpouse = n.includes('spouse') || n.includes('passport');
                        return isSpouse === elIsSpouse;
                    });

                    if (matched) return matched;

                    // Close position in DOM fallback
                    let closest = countryEls[0];
                    let minDistance = Infinity;
                    const statePos = stateEl.getBoundingClientRect().top;
                    countryEls.forEach(el => {
                        const d = Math.abs(statePos - el.getBoundingClientRect().top);
                        if (d < minDistance) {
                            minDistance = d;
                            closest = el;
                        }
                    });
                    return closest;
                }

                // Helper to find associated State element
                function findStateEl(cityEl) {
                    const name = cityEl.name.toLowerCase();
                    const matchSelects = Array.from(form.querySelectorAll('select')).filter(el => {
                        const n = el.name.toLowerCase();
                        return n.includes('state') || n.includes('region');
                    });

                    if (matchSelects.length === 0) return null;
                    if (matchSelects.length === 1) return matchSelects[0];

                    const isSpouse = name.includes('spouse');
                    const matched = matchSelects.find(el => {
                        const n = el.name.toLowerCase();
                        const elIsSpouse = n.includes('spouse');
                        return isSpouse === elIsSpouse;
                    });

                    if (matched) return matched;

                    let closest = matchSelects[0];
                    let minDistance = Infinity;
                    const cityPos = cityEl.getBoundingClientRect().top;
                    matchSelects.forEach(el => {
                        const d = Math.abs(cityPos - el.getBoundingClientRect().top);
                        if (d < minDistance) {
                            minDistance = d;
                            closest = el;
                        }
                    });
                    return closest;
                }

                // Populate states when country is selected
                stateSelects.forEach(stateSel => {
                    const countrySel = findCountryEl(stateSel);
                    if (!countrySel) return;

                    const citySel = citySelects.find(c => findStateEl(c) === stateSel);

                    async function onCountryChange() {
                        // Reset state select
                        stateSel.innerHTML =
                            '<option value="" disabled selected hidden>Select</option>';
                        if (citySel) {
                            citySel.innerHTML =
                                '<option value="" disabled selected hidden>Select</option>';
                            refreshSelectUI(citySel);
                        }
                        refreshSelectUI(stateSel);

                        const selectedCountryName = countrySel.value;
                        if (!selectedCountryName) return;

                        // Find country code and ID
                        const countryObj = countries.find(c => c.name.toLowerCase() ===
                            selectedCountryName.toLowerCase());
                        if (!countryObj) return;

                        // Filter states belonging to selected country
                        const states = allStates.filter(s => s.country_id === countryObj.id || s
                            .country_code === countryObj.iso2);

                        // Populate State Select options
                        states.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.name;
                            opt.textContent = s.name;
                            opt.setAttribute('data-state-id', s.id);
                            opt.setAttribute('data-state-code', s.iso2);
                            opt.setAttribute('data-country-code', countryObj.iso2);
                            stateSel.appendChild(opt);
                        });
                        refreshSelectUI(stateSel);
                    }

                    countrySel.addEventListener('change', onCountryChange);
                    // Trigger initial change check on load (if pre-selected)
                    if (countrySel.value) {
                        onCountryChange();
                    }
                });

                // Populate cities when country (or state) is selected
                citySelects.forEach(citySel => {
                    const countrySel = findCountryEl(citySel);
                    const stateSel = findStateEl(citySel);
                    if (!countrySel && !stateSel) return;

                    async function updateCities() {
                        citySel.innerHTML =
                            '<option value="" disabled selected hidden>Select</option>';
                        refreshSelectUI(citySel);

                        let countryCode = '';
                        let stateId = null;

                        if (stateSel && stateSel.value) {
                            const selectedOption = stateSel.options[stateSel.selectedIndex];
                            if (selectedOption) {
                                stateId = selectedOption.getAttribute('data-state-id');
                                countryCode = selectedOption.getAttribute('data-country-code') || '';
                            }
                        }

                        if (!countryCode && countrySel && countrySel.value) {
                            const selectedCountryName = countrySel.value;
                            const countryObj = countries.find(c => c.name.toLowerCase() ===
                                selectedCountryName.toLowerCase());
                            if (countryObj) {
                                countryCode = countryObj.iso2;
                            }
                        }

                        if (!countryCode) return;

                        // UAE has no separate Emirate field on this form, so show the 7 emirates
                        // (from states.json) instead of the ~39 raw sub-city entries in cities/AE.json
                        if (!stateSel && countryCode.toUpperCase() === 'AE') {
                            const emirates = allStates.filter(s => s.country_code === 'AE');
                            emirates.forEach(s => {
                                const opt = document.createElement('option');
                                opt.value = s.name;
                                opt.textContent = s.name;
                                citySel.appendChild(opt);
                            });
                            refreshSelectUI(citySel);
                            return;
                        }

                        // Fetch country-specific cities JSON
                        try {
                            const citiesUrl =
                                `{{ asset('public/json/cities') }}/${countryCode.toUpperCase()}.json`;
                            const citiesRes = await fetch(citiesUrl);
                            if (!citiesRes.ok) return;

                            const cities = await citiesRes.json();
                            let filteredCities = cities;

                            if (stateId) {
                                filteredCities = cities.filter(c => c.state_id === stateId);
                            }

                            const addedNames = new Set();
                            filteredCities.forEach(c => {
                                const cityName = c.name;
                                if (cityName && !addedNames.has(cityName)) {
                                    addedNames.add(cityName);
                                    const opt = document.createElement('option');
                                    opt.value = cityName;
                                    opt.textContent = cityName;
                                    citySel.appendChild(opt);
                                }
                            });
                            refreshSelectUI(citySel);
                        } catch (e) {
                            console.error("Error loading cities: ", e);
                        }
                    }

                    if (countrySel) {
                        countrySel.addEventListener('change', updateCities);
                        if (countrySel.value) updateCities();
                    }
                    if (stateSel) {
                        stateSel.addEventListener('change', updateCities);
                    }
                });

            } catch (e) {
                console.error("Dynamic location loading error: ", e);
            }
        })();

        // ─── Camera, Cropper & Media Upload Logic ───────────
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-xl shadow-lg border border-neutral-100 font-sans'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        function showToastError(msg) {
            Toast.fire({
                icon: 'error',
                title: msg || 'An error occurred'
            });
        }

        let profileStream = null;
        let signaturePad = null;
        let cropper = null;
        let cropCallback = null;
        let cropType = null;

        // Cropper functions
        function openCropper(imageSrc, aspectRatio, callback, type) {
            const modal = document.getElementById('cropperModal');
            const img = document.getElementById('cropperImage');
            img.src = imageSrc;
            modal.classList.remove('hidden');
            cropCallback = callback;
            cropType = type;

            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(img, {
                aspectRatio: aspectRatio,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
            });
        }

        function switchMediaTab(section, tab) {
            // UI Tab styling
            $(`button[onclick="switchMediaTab('${section}', 'upload')"]`).removeClass('bg-black text-white').addClass(
                'bg-neutral-200 text-black');
            $(`button[onclick="switchMediaTab('${section}', 'camera')"]`).removeClass('bg-black text-white').addClass(
                'bg-neutral-200 text-black');

            $(`button[onclick="switchMediaTab('${section}', '${tab}')"]`).removeClass('bg-neutral-200 text-black').addClass(
                'bg-black text-white');

            // Section visibility
            if (section === 'profile') {
                $('#profile_upload_tab').addClass('hidden');
                $('#profile_camera_tab').addClass('hidden');
                $(`#profile_${tab}_tab`).removeClass('hidden');

                // Stop camera if leaving tab
                if (tab !== 'camera' && typeof profileStream !== 'undefined' && profileStream) {
                    profileStream.getTracks().forEach(track => track.stop());
                    $('#profile_video').addClass('hidden')[0].srcObject = null;
                    $('#profile_video_container').addClass('hidden');
                    $('#profile_bg_instruction').addClass('hidden');
                    $('#profile_capture_btn').addClass('hidden');
                    $('#profile_mirror_btn').addClass('hidden');
                    $('#profile_start_camera').removeClass('hidden');
                    $('#profile_canvas').addClass('hidden');
                }
            }
        }

        function closeCropper() {
            const modal = document.getElementById('cropperModal');
            modal.classList.add('hidden');
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        // Setup Event Listeners for Cropper buttons
        $('#closeCropperModal, #cancelCropBtn').on('click', function() {
            closeCropper();
        });

        $('#confirmCropBtn').on('click', async function() {
            if (!cropper || !cropCallback) return;

            const croppedCanvas = cropper.getCroppedCanvas({
                width: 800,
                height: 800,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });
            const croppedDataUrl = croppedCanvas.toDataURL('image/jpeg', 0.9);

            const savedCallback = cropCallback;
            const savedType = cropType;

            if (savedType === 'profile_picture') {
                closeCropper();

                // Show validation spinner using existing loading element
                const fieldName = $('#profile_media_section').find('input[id$="_media_id"]').attr('id').replace(
                    '_media_id', '');
                $(`#${fieldName}_loading`).removeClass('hidden');
                $(`#${fieldName}_loading p`).text('Validating photo quality…');

                const result = await validateProfilePhoto(croppedDataUrl);

                $(`#${fieldName}_loading`).addClass('hidden');

                if (!result.valid) {
                    Swal.fire({
                        title: 'Photo Quality Check Failed',
                        html: '<ul class="text-left text-sm space-y-2 mt-2">' +
                            result.errors.map(e =>
                                `<li class="flex items-start gap-2"><span class="text-red-500 shrink-0 mt-0.5">✕</span><span>${e}</span></li>`
                            ).join('') +
                            '</ul>',
                        icon: 'warning',
                        confirmButtonText: 'Retake Photo',
                        confirmButtonColor: '#000000'
                    });
                    return; // upload blocked
                }

                // Validation passed — proceed to upload
                savedCallback(croppedDataUrl);
                return;
            }

            savedCallback(croppedDataUrl);
            closeCropper();
        });

        // Mirror Toggle State
        let isMirrored = true;

        // Mirror Toggle Button Click
        $('#profile_mirror_btn').on('click', function() {
            isMirrored = !isMirrored;
            const video = document.getElementById('profile_video');
            if (isMirrored) {
                $(video).css('transform', 'scaleX(-1)');
                $(this).removeClass('bg-neutral-100 text-neutral-700 border-neutral-200').addClass(
                    'bg-black text-white border-black hover:bg-neutral-800');
            } else {
                $(video).css('transform', 'scaleX(1)');
                $(this).removeClass('bg-black text-white border-black hover:bg-neutral-800').addClass(
                    'bg-neutral-100 text-neutral-700 border-neutral-200');
            }
        });

        // Camera Logic
        async function startProfileCamera() {
            try {
                profileStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: {
                            ideal: 640
                        },
                        height: {
                            ideal: 640
                        },
                        aspectRatio: 1
                    }
                });
                const video = document.getElementById('profile_video');
                video.srcObject = profileStream;
                $('#profile_video_container').removeClass('hidden');
                $(video).removeClass('hidden');

                if (isMirrored) {
                    $(video).css('transform', 'scaleX(-1)');
                    $('#profile_mirror_btn').removeClass(
                        'bg-neutral-100 text-neutral-700 border-neutral-200').addClass(
                        'bg-black text-white border-black hover:bg-neutral-800');
                } else {
                    $(video).css('transform', 'scaleX(1)');
                    $('#profile_mirror_btn').removeClass(
                        'bg-black text-white border-black hover:bg-neutral-800').addClass(
                        'bg-neutral-100 text-neutral-700 border-neutral-200');
                }

                $('#profile_start_camera').addClass('hidden');
                $('#profile_capture_btn').removeClass('hidden');
                $('#profile_mirror_btn').removeClass('hidden');
                $('#profile_canvas').addClass('hidden');
                $('#profile_bg_instruction').removeClass('hidden');
            } catch (err) {
                showToastError('Camera access denied or not available.');
            }
        }

        /* Photo requirement guidelines modal — disabled for now, Start Camera opens the camera directly
        function enableGuidelinesBtn() {
            $('#profile_proceed_camera').removeClass('opacity-40 pointer-events-none').prop('disabled', false);
            $('#profile_guidelines_hint').addClass('hidden');
        }

        $('#profile_start_camera').on('click', function() {
            const scrollEl = document.getElementById('profile_guidelines_scroll');
            if (scrollEl) {
                scrollEl.scrollTop = 0;
            }

            // Lock button by default
            $('#profile_proceed_camera').addClass('opacity-40 pointer-events-none').prop('disabled', true);
            $('#profile_guidelines_hint').removeClass('hidden');

            // Show modal as flex (removeClass('hidden') alone won't apply flex display)
            $('#profile_guidelines').css('display', 'flex');

            // If content doesn't overflow (no scroll needed), enable button immediately
            if (scrollEl && scrollEl.scrollHeight <= scrollEl.clientHeight + 8) {
                enableGuidelinesBtn();
            }
        });

        // Reveal button when scroll reaches the bottom
        const guidelinesScrollEl = document.getElementById('profile_guidelines_scroll');
        if (guidelinesScrollEl) {
            guidelinesScrollEl.addEventListener('scroll', function() {
                if (this.scrollHeight - this.scrollTop <= this.clientHeight + 8) {
                    enableGuidelinesBtn();
                }
            });
        }

        $('#profile_proceed_camera').on('click', function() {
            $('#profile_guidelines').css('display', 'none');
            startProfileCamera();
        });
        */

        $('#profile_start_camera').on('click', function() {
            startProfileCamera();
        });

        $('#profile_capture_btn').on('click', function() {
            const video = document.getElementById('profile_video');
            const canvas = document.getElementById('profile_canvas');

            const width = video.videoWidth || 640;
            const height = video.videoHeight || 480;
            canvas.width = width;
            canvas.height = height;

            const ctx = canvas.getContext('2d');

            if (isMirrored) {
                ctx.translate(width, 0);
                ctx.scale(-1, 1);
            }

            ctx.drawImage(video, 0, 0, width, height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.9);

            // Stop video stream
            if (profileStream) {
                profileStream.getTracks().forEach(track => track.stop());
                profileStream = null;
            }
            $('#profile_video_container').addClass('hidden');
            $(video).addClass('hidden')[0].srcObject = null;
            $('#profile_capture_btn').addClass('hidden');
            $('#profile_mirror_btn').addClass('hidden');
            $('#profile_start_camera').removeClass('hidden');
            $('#profile_bg_instruction').addClass('hidden');

            // Get dynamic profile picture field name
            const fieldName = $('#profile_media_section').find('input[id$="_media_id"]').attr('id')
                .replace('_media_id', '');

            // Crop camera capture (always aspect ratio 3.5/4.5 for passport profile picture)
            openCropper(dataUrl, 3.5 / 4.5, function(croppedDataUrl) {
                uploadMediaAjax(croppedDataUrl, true, fieldName, 'profile_picture', 'captured_photo.jpg');
            }, 'profile_picture');
        });

        // Handle file input changes via AJAX upload
        $('input[type="file"]').on('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const id = $(this).attr('id');
            const fieldName = id.replace('_input', '');
            const type = $(this).attr('data-media-type') || 'profile_picture';

            if (type !== 'profile_picture') {
                uploadMediaAjax(file, false, fieldName, type, file.name);
                return;
            }

            const aspect = 3.5 / 4.5;

            const reader = new FileReader();
            reader.onload = function(event) {
                openCropper(event.target.result, aspect, function(croppedDataUrl) {
                    uploadMediaAjax(croppedDataUrl, true, fieldName, type, file.name);
                }, type);
            };
            reader.readAsDataURL(file);
        });

        // Drag and Drop implementation
        const dropZone = $('.media-dropzone');
        if (dropZone.length) {
            dropZone.on('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('border-black bg-neutral-50');
            });

            dropZone.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('border-black bg-neutral-50');
            });

            dropZone.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('border-black bg-neutral-50');

                const files = e.originalEvent.dataTransfer.files;
                if (files && files.length > 0) {
                    const file = files[0];
                    const fileInput = $(this).find('input[type="file"]');
                    if (fileInput.length) {
                        const id = fileInput.attr('id');
                        const fieldName = id.replace('_input', '');
                        const type = fileInput.attr('data-media-type') || 'profile_picture';

                        if (type !== 'profile_picture') {
                            uploadMediaAjax(file, false, fieldName, type, file.name);
                            return;
                        }

                        const aspect = 3.5 / 4.5;

                        const reader = new FileReader();
                        reader.onload = function(event) {
                            openCropper(event.target.result, aspect, function(croppedDataUrl) {
                                uploadMediaAjax(croppedDataUrl, true, fieldName, type, file.name);
                            }, type);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });
        }

        // ─── MediaPipe Face Detection ─────────────────────────────────────
        let faceDetector = null;
        const MEDIAPIPE_WASM_URL = 'https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.3/wasm';
        const FACE_MODEL_URL =
            'https://storage.googleapis.com/mediapipe-models/face_detector/blaze_face_short_range/float16/1/blaze_face_short_range.tflite';

        async function getFaceDetector() {
            if (faceDetector) return faceDetector;
            const {
                FaceDetector,
                FilesetResolver
            } = window;
            if (!FaceDetector || !FilesetResolver) throw new Error('MediaPipe not loaded');
            const vision = await FilesetResolver.forVisionTasks(MEDIAPIPE_WASM_URL);
            faceDetector = await FaceDetector.createFromOptions(vision, {
                baseOptions: {
                    modelAssetPath: FACE_MODEL_URL,
                    delegate: 'CPU'
                },
                runningMode: 'IMAGE'
            });
            return faceDetector;
        }

        // ─── Canvas helpers ───────────────────────────────────────────────
        function loadImageFromDataUrl(dataUrl) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = reject;
                img.src = dataUrl;
            });
        }

        function toGrayscaleData(canvas) {
            const ctx = canvas.getContext('2d');
            const {
                data,
                width,
                height
            } = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const gray = new Uint8Array(width * height);
            for (let i = 0; i < gray.length; i++) {
                const p = i * 4;
                gray[i] = 0.299 * data[p] + 0.587 * data[p + 1] + 0.114 * data[p + 2];
            }
            return {
                gray,
                width,
                height
            };
        }

        function laplacianVariance(gray, width, height) {
            const kernel = [0, 1, 0, 1, -4, 1, 0, 1, 0];
            let sum = 0,
                sumSq = 0,
                count = 0;
            for (let y = 1; y < height - 1; y++) {
                for (let x = 1; x < width - 1; x++) {
                    let val = 0;
                    for (let ky = -1; ky <= 1; ky++) {
                        for (let kx = -1; kx <= 1; kx++) {
                            val += gray[(y + ky) * width + (x + kx)] * kernel[(ky + 1) * 3 + (kx + 1)];
                        }
                    }
                    sum += val;
                    sumSq += val * val;
                    count++;
                }
            }
            const mean = sum / count;
            return (sumSq / count) - (mean * mean);
        }

        async function validateProfilePhoto(dataUrl) {
            const errors = [];

            const img = await loadImageFromDataUrl(dataUrl);
            const canvas = document.createElement('canvas');
            canvas.width = img.naturalWidth;
            canvas.height = img.naturalHeight;
            canvas.getContext('2d').drawImage(img, 0, 0);

            // 1. Face detection via MediaPipe
            try {
                const detector = await getFaceDetector();
                const result = detector.detect(canvas);
                const faces = result.detections;

                if (faces.length === 0) {
                    errors.push('No face detected — ensure your face is clearly visible and well-lit.');
                } else if (faces.length > 1) {
                    errors.push('Multiple faces detected — only one person is allowed in the frame.');
                } else {
                    const box = faces[0].boundingBox;
                    const faceRatio = box.height / canvas.height;
                    if (faceRatio < 0.25) {
                        errors.push('Move closer — your face should fill most of the frame (passport-style).');
                    }
                }
            } catch (e) {
                console.warn('Face detection unavailable:', e);
            }

            // 2. Blur detection (Laplacian variance)
            /* const { gray, width, height } = toGrayscaleData(canvas);
            const blurScore = laplacianVariance(gray, width, height);
            if (blurScore < 80) {
                errors.push('Photo is blurry — hold the device steady and retake.');
            } */

            return {
                valid: errors.length === 0,
                errors
            };
        }

        function dataURItoBlob(dataURI) {
            let byteString;
            if (dataURI.split(',')[0].indexOf('base64') >= 0) {
                byteString = atob(dataURI.split(',')[1]);
            } else {
                byteString = unescape(dataURI.split(',')[1]);
            }

            const mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
            const ia = new Uint8Array(byteString.length);
            for (let i = 0; i < byteString.length; i++) {
                ia[i] = byteString.charCodeAt(i);
            }
            return new Blob([ia], {
                type: mimeString
            });
        }

        function uploadMediaAjax(fileOrBase64, isBase64, fieldName, type, fileName = null) {
            $(`#${fieldName}_loading`).removeClass('hidden');
            const uploadTabId = type === 'profile_picture' ? 'profile_upload_tab' : `${fieldName}_upload_tab`;

            $(`#${uploadTabId}`).addClass('hidden');

            const form = new FormData();
            form.append("type", type);

            if (!isBase64) {
                if (!(fileOrBase64 instanceof File)) {
                    showToastError("Invalid file object");
                    resetUploadSection(fieldName, type);
                    return;
                }
                form.append("media", fileOrBase64, fileOrBase64.name);
            } else {
                const blob = dataURItoBlob(fileOrBase64);
                form.append("media", blob, fileName || "upload.png");
            }

            $.ajax({
                url: "{{ route('web.upload-media') }}",
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: form,
                processData: false,
                contentType: false,
                cache: false,
                enctype: 'multipart/form-data',
                success: function(res) {
                    $(`#${fieldName}_loading`).addClass('hidden');

                    if (typeof res === "string") {
                        try {
                            res = JSON.parse(res);
                        } catch (e) {}
                    }

                    if (res && res.data && res.data.media_id) {
                        const mediaId = res.data.media_id;
                        const url = res.data.url;

                        $(`#${fieldName}_base64`).val(url);
                        $(`#${fieldName}_media_id`).val(mediaId);
                        $(`#${fieldName}_url`).val(url);

                        $(`#${fieldName}_preview_img`).attr('src', url);
                        $(`#${fieldName}_preview_name`).text(fileName || "uploaded_file");
                        $(`#${fieldName}_preview_container`).removeClass('hidden');
                    } else {
                        const msg = res.message || 'Media upload failed.';
                        showToastError(msg);
                        resetUploadSection(fieldName, type);
                    }
                },
                error: function(xhr, status, error) {
                    $(`#${fieldName}_loading`).addClass('hidden');
                    let errMsg = 'Connection error during upload.';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) errMsg = response.message;
                    } catch (e) {}
                    showToastError(errMsg);
                    resetUploadSection(fieldName, type);
                }
            });
        }

        function resetUploadSection(fieldName, type) {
            $(`#${fieldName}_base64`).val('');
            $(`#${fieldName}_media_id`).val('');
            $(`#${fieldName}_url`).val('');
            $(`#${fieldName}_input`).val('');
            $(`#${fieldName}_preview_container`).addClass('hidden');
            $(`#${fieldName}_loading`).addClass('hidden');

            const uploadTabId = type === 'profile_picture' ? 'profile_upload_tab' : `${fieldName}_upload_tab`;
            $(`#${uploadTabId}`).removeClass('hidden');
        }

        function removeUploadedMedia(fieldName, section) {
            const type = section === 'profile' ? 'profile_picture' : 'attachment';

            if (section === 'profile' && profileStream) {
                profileStream.getTracks().forEach(track => track.stop());
                profileStream = null;
            }

            resetUploadSection(fieldName, type);
        }
    </script>
@endpush
