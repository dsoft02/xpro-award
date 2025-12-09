<?php

namespace App\Http\Controllers\Api;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Get all settings (for admin panel)
     */
    public function index()
    {
        $settings = Setting::getAllSettings();
        return response()->json([
            'success' => true,
            'settings' => $settings
        ]);
    }

    /**
     * Get frontend settings (for public voting page)
     */
    public function frontend()
    {
        $settings = Setting::getFrontendSettings();

        return response()->json([
            'success' => true,
            'settings' => $settings,
            'current_time' => now()->toDateTimeString(),
            'server_timezone' => config('app.timezone')
        ]);
    }

    /**
     * Check if voting is enabled
     */
    public function checkVotingStatus()
    {
        $isEnabled = Setting::isVotingEnabled();
        $endTime = Setting::getValue('voting_end_time');

        return response()->json([
            'success' => true,
            'voting_enabled' => $isEnabled,
            'voting_end_time' => $endTime,
            'current_time' => now()->toDateTimeString(),
            'message' => $isEnabled ? 'Voting is currently enabled' : 'Voting is disabled or has ended'
        ]);
    }

    /**
     * Get system status
     */
    public function systemStatus()
    {
        return response()->json([
            'success' => true,
            'status' => [
                'voting_enabled' => Setting::isVotingEnabled(),
                'declare_winner_enabled' => Setting::isDeclareWinnerEnabled(),
                'server_time' => now()->toDateTimeString(),
                'timezone' => config('app.timezone'),
                'app_name' => config('app.name'),
                'app_env' => config('app.env')
            ]
        ]);
    }
}
