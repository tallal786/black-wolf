<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.services.index', ['services' => Service::orderBy('sort')->get()]);
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service(['icon' => '✨', 'is_active' => true, 'sort' => Service::max('sort') + 1])]);
    }

    public function store(Request $request)
    {
        Service::create($this->data($request));
        return redirect()->route('admin.services.index')->with('ok', 'Service created.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->data($request));
        return redirect()->route('admin.services.index')->with('ok', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('ok', 'Service deleted.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'icon' => ['required', 'string', 'max:16'],
            'description' => ['nullable', 'string', 'max:800'],
            'tags' => ['nullable', 'string', 'max:300'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ]);
        $d['tags'] = array_values(array_filter(array_map('trim', explode(',', $d['tags'] ?? ''))));
        $d['sort'] = $d['sort'] ?? 0;
        $d['is_active'] = $request->boolean('is_active');
        return $d;
    }
}
