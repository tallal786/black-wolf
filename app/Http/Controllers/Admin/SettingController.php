<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', [
            'defs' => config('site.settings'),
            'groups' => config('site.groups'),
        ]);
    }

    public function update(Request $request)
    {
        $defs = config('site.settings');
        $rules = [];
        foreach ($defs as $key => $def) {
            $rules[$key] = ['nullable', 'string', 'max:'.($def['type'] === 'textarea' ? 1500 : 300)];
        }
        $rules['notify_email'] = ['nullable', 'email', 'max:190'];
        $data = $request->validate($rules);

        foreach (array_keys($defs) as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null]);
        }

        return back()->with('ok', 'Site content saved.');
    }
}
