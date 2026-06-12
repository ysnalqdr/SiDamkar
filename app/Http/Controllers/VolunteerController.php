<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function store(Request $request)
    {
        $validated = $this->validateVolunteer($request);

        Volunteer::query()->create($validated);

        return back()->with('success', 'Relawan berhasil ditambahkan.');
    }

    public function update(Request $request, Volunteer $volunteer)
    {
        $validated = $this->validateVolunteer($request);

        $volunteer->update($validated);

        return back()->with('success', 'Data relawan berhasil diperbarui.');
    }

    public function destroy(Volunteer $volunteer)
    {
        $volunteer->delete();

        return back()->with('success', 'Relawan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateVolunteer(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'coverage_area' => ['required', 'string', 'max:200'],
            'on_duty' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['on_duty'] = $request->boolean('on_duty');

        return $validated;
    }
}
