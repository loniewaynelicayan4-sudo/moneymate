<?php

namespace App\Http\Controllers;

use App\Services\GoogleCalendarService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class GoogleCalendarSyncController extends Controller
{
    public function __construct(private GoogleCalendarService $calendar) {}

    public function sync(Request $request): RedirectResponse
    {
        if ($request->user()->googleAccount === null) {
            return back()->with('status', 'Connect Google before syncing your calendar.');
        }

        try {
            $count = $this->calendar->syncTransactions($request->user());
        } catch (RequestException|RuntimeException) {
            return back()->with('status', 'Google Calendar sync failed. Please reconnect Google.');
        }

        return back()->with('status', "Synced {$count} transaction(s) to Google Calendar.");
    }
}
