<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class AdminBranchController extends Controller
{
    public function index()
    {
        $branches = Branch::all();
        return view('admin.branches.index', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'email' => 'nullable|email|max:255',
            'phone_numbers' => 'nullable|array',
            'phone_numbers.*' => 'required|string|max:20',
            'direction_url' => 'nullable|url|max:1000',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        if (isset($validated['phone_numbers'])) {
            $validated['phone_numbers'] = array_values(array_filter($validated['phone_numbers']));
        }

        Branch::create($validated);

        return redirect()->route('admin.branches.index')->with('success', 'New branch added successfully.');
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'email' => 'nullable|email|max:255',
            'phone_numbers' => 'nullable|array',
            'phone_numbers.*' => 'required|string|max:20',
            'direction_url' => 'nullable|url|max:1000',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        if (isset($validated['phone_numbers'])) {
            $validated['phone_numbers'] = array_values(array_filter($validated['phone_numbers']));
        }

        $branch->update($validated);

        return redirect()->route('admin.branches.index')->with('success', 'Branch settings updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('admin.branches.index')->with('success', 'Branch removed successfully.');
    }
}
