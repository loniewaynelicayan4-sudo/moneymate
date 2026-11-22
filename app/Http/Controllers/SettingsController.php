<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingsRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('settings.edit', [
            'setting' => $request->user()->setting(),
            'googleAccount' => $request->user()->googleAccount,
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $setting = $request->user()->setting();

        $setting->update([
            ...$request->validated(),
            'weekly_summary_enabled' => $request->boolean('weekly_summary_enabled'),
        ]);

        return redirect()->route('settings.edit')->with('status', 'Settings saved.');
    }
}
