<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkshopRegistration;
use Illuminate\Http\JsonResponse;

class WorkshopController extends Controller
{
    public function info(): JsonResponse
    {
        $capacity = 80;
        $registeredCount = WorkshopRegistration::query()->count();
        $remainingSeat = max($capacity - $registeredCount, 0);

        return response()->json([
            'success' => true,
            'data' => [
                'theme' => 'Workshop Mobile App Development with Flutter & Cyber Security Essentials',
                'date' => '2026-03-14',
                'time' => '08:30 - 16:30 WIB',
                'location' => 'Innovation Lab, Jakarta',
                'capacity' => $capacity,
                'registered' => $registeredCount,
                'remaining_seat' => $remainingSeat,
                'modules' => [
                    [
                        'title' => 'Flutter UI Foundations',
                        'description' => 'Layout, widget composition, responsive patterns, and clean design systems.',
                    ],
                    [
                        'title' => 'Form & API Integration',
                        'description' => 'Build robust form flows, validation, REST API consumption, and error handling.',
                    ],
                    [
                        'title' => 'Cyber Security Essentials',
                        'description' => 'Secure coding, API security basics, data validation, and least-privilege principles.',
                    ],
                ],
            ],
        ]);
    }
}
