<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Services\DreamcastApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function __construct(protected DreamcastApiService $apiService)
    {
    }

    /**
     * Show the Delegate registration form.
     */
    public function index()
    {
        [$category, $ticket] = $this->resolveTicket();

        if (!$ticket) {
            return response()->view('registration.closed', [], 503);
        }

        return view('registration.form', [
            'eventInfo' => $this->getEventInfo(),
            'selectedCategory' => [
                'id' => $ticket['id'],
                'name' => $ticket['title'] ?? 'Attendee',
                'category_name' => $category['title'] ?? 'Delegate',
            ],
            'fields' => $this->fieldsForTicket($ticket['id']),
        ]);
    }

    /**
     * Validate locally, then create the guest on RegPlus.
     */
    public function submitForm(Request $request)
    {
        [$category, $ticket] = $this->resolveTicket();

        if (!$ticket) {
            return response()->json(['status' => 'error', 'message' => 'Registration is not available right now.'], 503);
        }

        $fields = $this->fieldsForTicket($ticket['id']);

        [$rules, $messages] = $this->validationRules($fields);
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please correct the highlighted fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $email = strtolower(trim((string) $request->input('email')));

        if ($email && Attendee::where('email', $email)->where('category_group_id', (string) $ticket['id'])->synced()->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'This email address has already been registered.',
            ], 422);
        }

        $guest = $this->buildGuestPayload($request, $fields, $ticket);
        $guest['email'] = $email;

        DB::beginTransaction();

        try {
            $attendee = Attendee::create([
                'unique_code' => Str::uuid()->toString(),
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'email' => $email,
                'category_group_id' => (string) $ticket['id'],
                'category_name' => trim(($category['title'] ?? 'Delegate') . ' - ' . ($ticket['title'] ?? '')),
                'status' => 0,
                'custom_meta' => array_diff_key($guest, array_flip(['categories'])),
            ]);

            $response = $this->apiService->createGuest($guest, (bool) config('event.send_communications'));

            $created = $response['data'][0] ?? null;

            if (empty($created['uniqueCode'])) {
                DB::rollBack();

                return response()->json([
                    'status' => 'error',
                    'message' => $this->apiErrorMessage($response),
                    'errors' => $this->apiFieldErrors($response, $fields),
                ], 422);
            }

            $paymentLink = $created['order']['paymentLink'] ?? config('event.payment_link') ?: null;

            $attendee->update([
                'unique_code' => $created['uniqueCode'],
                'status' => 1,
                'custom_meta' => array_merge($attendee->custom_meta ?? [], [
                    'guest_id' => $created['id'] ?? null,
                    'mbadge' => $created['mBadge'] ?? null,
                    'guest_status' => $created['status']['label'] ?? null,
                    'payment_link' => $paymentLink,
                ]),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Registration completed successfully!',
                'data' => [
                    'unique_code' => $created['uniqueCode'],
                    'payment_link' => $paymentLink,
                ],
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Registration exception: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred during registration. Please try again.',
            ], 500);
        }
    }

    public function thankYou(Request $request, string $code)
    {
        $attendee = Attendee::where('unique_code', $code)->first();

        $user = (object) [
            'first_name' => $attendee->first_name ?? $request->query('first_name', ''),
            'last_name' => $attendee->last_name ?? $request->query('last_name', ''),
            'category_name' => $attendee->category_name ?? 'Delegate',
            'unique_code' => $code,
        ];

        return view('registration.thank-you', [
            'eventInfo' => $this->getEventInfo(),
            'user' => $user,
            'mBadge' => $attendee->custom_meta['mbadge'] ?? null,
        ]);
    }

    /**
     * Upload a file to RegPlus media (for image/attachment form fields).
     */
    public function uploadMedia(Request $request)
    {
        $request->validate([
            'media' => 'required|file|max:10240|mimes:jpg,jpeg,png,webp,pdf',
            'type' => 'nullable|in:attachment,profile_picture',
        ]);

        $file = $request->file('media');

        return response()->json(
            $this->apiService->uploadMedia($file->getRealPath(), $request->input('type', 'attachment'))
        );
    }

    /* ------------------------------------------------------------------ */

    /**
     * Returns [category, ticket] for the configured Delegate category.
     */
    private function resolveTicket(): array
    {
        $categoryId = (int) config('event.category_id');

        $category = collect($this->apiService->getCategories())->firstWhere('id', $categoryId);

        if (!$category) {
            Log::warning("RegPlus category {$categoryId} not found or inactive.");
            return [null, null];
        }

        $tickets = collect($this->apiService->getSubcategories($categoryId));
        $pinned = config('event.subcategory_id');

        $ticket = $pinned
            ? $tickets->first(fn ($t) => (int) $t['id'] === (int) $pinned)
            : $tickets->sortBy('displayOrder')->first();

        return [$category, $ticket];
    }

    private function getEventInfo(): array
    {
        $event = $this->apiService->getEventDetails();

        return [
            'title' => $event['title'] ?? config('app.name'),
            'banner' => $event['media'][0] ?? $event['banner'] ?? asset('public/default-banner.jpg'),
            'startDate' => $event['startDate'] ?? null,
            'endDate' => $event['endDate'] ?? null,
            'timezone' => $event['timezone'] ?? 'UTC',
            'address' => $event['address'] ?? null,
        ];
    }

    /**
     * Form fields switched on for this ticket, normalised for the view.
     */
    private function fieldsForTicket(int|string $ticketId): array
    {
        $fields = [];

        foreach ($this->apiService->getFormFields() as $field) {
            $setting = collect($field['categorySettings'] ?? [])
                ->first(fn ($s) => (int) ($s['subCategoryId'] ?? 0) === (int) $ticketId);

            if (!$setting || empty($setting['status']) || ($field['type'] ?? '') === 'label') {
                continue;
            }

            $field['required'] = !empty($setting['isRequired']);
            $name = $field['name'];

            if (str_starts_with($name, 'confirm_em')) {
                $field['type'] = 'email';
                $field['confirm_of'] = 'email';
            }

            if (str_starts_with($name, 'country')) {
                $field['type'] = 'select';
                $field['options'] = $this->countryOptions();
            }

            $fields[] = $field;
        }

        usort($fields, fn ($a, $b) => ($a['displayOrder'] ?? 0) <=> ($b['displayOrder'] ?? 0));

        // "If you have selected Others, please state your specialty" -> show only when Specialty = Others
        $specialty = collect($fields)->first(fn ($f) => str_starts_with($f['name'], 'specialty'));
        if ($specialty) {
            foreach ($fields as &$f) {
                if (str_starts_with($f['name'], 'if_you_hav')) {
                    $f['depends_on'] = $specialty['name'];
                    $f['depends_value'] = 'Others';
                }
            }
            unset($f);
        }

        return $fields;
    }

    private function countryOptions(): array
    {
        $path = public_path('json/countries.json');
        $countries = file_exists($path) ? (json_decode(file_get_contents($path), true) ?? []) : [];

        return collect($countries)->pluck('name')->filter()->values()
            ->map(fn ($n) => ['text' => $n, 'value' => $n])->all();
    }

    private function optionValues(array $field): array
    {
        return collect($field['options'] ?? [])
            ->map(fn ($o) => is_array($o) ? ($o['value'] ?? '') : $o)
            ->filter(fn ($v) => $v !== '')
            ->values()->all();
    }

    private function isPhoneField(array $field): bool
    {
        return ($field['validationAs'] ?? null) === 'phone' || $field['name'] === 'phone';
    }

    private function validationRules(array $fields): array
    {
        $rules = [];
        $messages = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            $label = strip_tags($field['label'] ?? $name);
            $type = $field['type'] ?? 'text';

            $presence = !empty($field['depends_on'])
                ? ["required_if:{$field['depends_on']},{$field['depends_value']}", 'nullable']
                : (!empty($field['required']) ? ['required'] : ['nullable']);

            if ($this->isPhoneField($field)) {
                $rules[$name] = [...$presence, 'array'];
                $rules["{$name}.country_code"] = ["required_with:{$name}", 'string', 'regex:/^\+\d{1,4}$/'];
                $rules["{$name}.country_short_code"] = ["required_with:{$name}", 'string', 'size:2'];
                $rules["{$name}.value"] = ["required_with:{$name}", 'string', 'regex:/^\d{4,15}$/'];
                $messages["{$name}.required"] = "{$label} is required.";
                $messages["{$name}.value.*"] = "Please enter a valid {$label}.";
                continue;
            }

            $fieldRules = $presence;

            if ($type === 'checkbox' && empty($field['options'])) {
                $fieldRules = !empty($field['required']) ? ['accepted'] : ['nullable'];
                $messages["{$name}.accepted"] = 'Please accept: ' . Str::limit($label, 80);
            } elseif (in_array($type, ['select', 'radio'], true) && ($values = $this->optionValues($field))) {
                $fieldRules = [...$presence, Rule::in($values)];
            } elseif ($type === 'email') {
                $fieldRules[] = 'email';
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:1000';
            }

            if (!empty($field['confirm_of'])) {
                $fieldRules[] = 'same:' . $field['confirm_of'];
                $messages["{$name}.same"] = "{$label} must match Email Address.";
            }

            $rules[$name] = $fieldRules;
            $messages["{$name}.required"] = "{$label} is required.";
            $messages["{$name}.required_if"] = "{$label} is required.";
            $messages["{$name}.email"] = "Please enter a valid email address.";
            $messages["{$name}.in"] = "Please choose a valid option for {$label}.";
        }

        return [$rules, $messages];
    }

    /**
     * Only the event's form fields may be sent (RegPlus rejects unknown keys).
     */
    private function buildGuestPayload(Request $request, array $fields, array $ticket): array
    {
        $guest = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            $value = $request->input($name);

            if ($this->isPhoneField($field)) {
                if (is_array($value) && !empty($value['value'])) {
                    $guest[$name] = [
                        'country_code' => $value['country_code'],
                        'country_short_code' => strtoupper($value['country_short_code']),
                        'value' => $value['value'],
                    ];
                }
                continue;
            }

            if (($field['type'] ?? '') === 'checkbox' && empty($field['options'])) {
                $guest[$name] = filter_var($value, FILTER_VALIDATE_BOOLEAN);
                continue;
            }

            if ($value === null || $value === '') {
                continue;
            }

            $guest[$name] = is_string($value) ? trim($value) : $value;
        }

        $groupIds = collect($ticket['dates'] ?? [])
            ->filter(fn ($d) => !empty($d['groupId']) && ($d['status'] ?? true))
            ->pluck('groupId')->unique()->values();

        $line = ['categoryId' => (int) $ticket['id'], 'quantity' => 1];
        if ($groupIds->isNotEmpty()) {
            $line['dates'] = $groupIds->map(fn ($g) => ['groupId' => $g])->all();
        }

        $guest['categories'] = [$line];

        return $guest;
    }

    private function apiErrorMessage(array $response): string
    {
        return match ($response['code'] ?? null) {
            'validation_failed' => 'Please correct the highlighted fields.',
            'capacity_exceeded' => 'Sorry, registrations for this category are full.',
            'rate_limited' => 'Too many requests right now. Please try again in a few seconds.',
            'network_error' => 'Could not reach the registration server. Please try again.',
            default => 'Registration could not be completed. Please try again.',
        };
    }

    /**
     * Map RegPlus errors[] ("guests.0.email") to { email: [message] }.
     */
    private function apiFieldErrors(array $response, array $fields): array
    {
        $labels = collect($fields)->pluck('label', 'name');
        $errors = [];

        foreach ($response['errors'] ?? [] as $error) {
            $key = preg_replace('/^guests\.\d+\./', '', (string) ($error['field'] ?? ''));
            $key = explode('.', $key)[0];
            $message = $error['message'] ?? 'Invalid value.';

            if (($error['code'] ?? '') === 'unique' || str_contains(strtolower($message), 'already')) {
                $message = ($labels[$key] ?? 'This value') . ' is already registered.';
            }

            $errors[$key ?: 'form'][] = $message;
        }

        return $errors;
    }
}
