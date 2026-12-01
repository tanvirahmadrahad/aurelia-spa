<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPackageController extends Controller
{
    /**
     * Display a listing of membership packages.
     */
    public function index(): View
    {
        $packages = MembershipPlan::orderBy('monthly_price')->get();

        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Show form for creating a package.
     */
    public function create(): View
    {
        return view('admin.packages.create');
    }

    /**
     * Store a newly created package.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:500'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'billing_period' => ['required', 'string', 'max:50'],
            'perks_raw' => ['required', 'string'],
            'badge' => ['nullable', 'string', 'max:50'],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $perks = $this->parseLines($validated['perks_raw']);

        MembershipPlan::create([
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'],
            'monthly_price' => $validated['monthly_price'],
            'billing_period' => $validated['billing_period'],
            'perks' => $perks,
            'badge' => $validated['badge'],
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Membership package "'.$validated['name'].'" created.');
    }

    /**
     * Show form for editing package.
     */
    public function edit(MembershipPlan $package): View
    {
        return view('admin.packages.edit', compact('package'));
    }

    /**
     * Update specified package.
     */
    public function update(Request $request, MembershipPlan $package): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:500'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'billing_period' => ['required', 'string', 'max:50'],
            'perks_raw' => ['required', 'string'],
            'badge' => ['nullable', 'string', 'max:50'],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $perks = $this->parseLines($validated['perks_raw']);

        $package->update([
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'],
            'monthly_price' => $validated['monthly_price'],
            'billing_period' => $validated['billing_period'],
            'perks' => $perks,
            'badge' => $validated['badge'],
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Membership package "'.$package->name.'" updated.');
    }

    /**
     * Delete package.
     */
    public function destroy(MembershipPlan $package): RedirectResponse
    {
        $name = $package->name;
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Membership package "'.$name.'" deleted.');
    }

    /**
     * Parse raw lines into array.
     *
     * @return list<string>
     */
    private function parseLines(string $input): array
    {
        $lines = preg_split('/[\r\n]+/', $input);
        $clean = [];
        foreach ($lines as $line) {
            $trimmed = trim($line, " \t\n\r\0\x0B•-");
            if (! empty($trimmed)) {
                $clean[] = $trimmed;
            }
        }

        return $clean;
    }
}
