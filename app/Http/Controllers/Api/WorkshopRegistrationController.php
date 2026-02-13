<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkshopRegistration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkshopRegistrationController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $registrations = WorkshopRegistration::query()
            ->latest('registered_at')
            ->take(20)
            ->get([
                'id',
                'full_name',
                'email',
                'phone',
                'institution',
                'experience_level',
                'selected_topics',
                'notes',
                'agreed_to_terms',
                'registered_at',
            ]);

        return response()->json([
            'success' => true,
            'data' => $registrations,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $registration = WorkshopRegistration::query()->create([
            ...$validated,
            'registered_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil dikirim.',
            'data' => $registration,
        ], 201);
    }

    public function update(Request $request, WorkshopRegistration $registration): JsonResponse
    {
        $validated = $request->validate($this->rules($registration->id));

        $registration->fill($validated);
        $registration->save();

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil diperbarui.',
            'data' => $registration->fresh(),
        ]);
    }

    public function destroy(WorkshopRegistration $registration): JsonResponse
    {
        $registration->delete();

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil dihapus.',
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?int $registrationId = null): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('workshop_registrations', 'email')->ignore($registrationId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'institution' => ['required', 'string', 'max:160'],
            'experience_level' => ['required', Rule::in(['beginner', 'intermediate', 'advanced'])],
            'selected_topics' => ['required', 'array', 'min:1'],
            'selected_topics.*' => ['required', 'string', Rule::in([
                'Flutter Layout & Widget',
                'State Management',
                'Secure API Integration',
                'Authentication & Authorization',
                'OWASP Mobile Top 10',
            ])],
            'notes' => ['nullable', 'string', 'max:600'],
            'agreed_to_terms' => ['accepted'],
        ];
    }
}
