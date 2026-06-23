<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchShiftRequirement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BranchController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:hrd')->except('index');
    }

    public function index()
    {
        $branches = Branch::orderBy('name')->withCount('users')->get();
        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        return view('branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'code' => 'required|max:20|unique:branches',
            'address' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_meters' => 'nullable|integer|min:10|max:1000',
        ]);

        Branch::create($validated);
        return redirect()->route('branches.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'code' => 'required|max:20|unique:branches,code,' . $branch->id,
            'address' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius_meters' => 'nullable|integer|min:10|max:1000',
            'is_active' => 'boolean',
        ]);

        $branch->update($validated);
        return redirect()->route('branches.index')->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->route('branches.index')->with('success', 'Cabang berhasil dihapus.');
    }

    public function requirements(Branch $branch)
    {
        $requirements = BranchShiftRequirement::where('branch_id', $branch->id)
            ->orderBy('day_type')->orderBy('start_time')->get();

        return view('branches.requirements', compact('branch', 'requirements'));
    }

    public function updateRequirements(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'requirements' => 'required|array',
            'requirements.*.day_type' => 'required|in:weekday,weekend,holiday',
            'requirements.*.shift_name' => 'required|max:50',
            'requirements.*.start_time' => 'required',
            'requirements.*.end_time' => 'required',
            'requirements.*.min_kasir' => 'required|integer|min:0',
            'requirements.*.min_dapur' => 'required|integer|min:0',
            'requirements.*.min_total' => 'required|integer|min:1',
        ]);

        $branch->shiftRequirements()->delete();

        foreach ($data['requirements'] as $req) {
            $branch->shiftRequirements()->create($req);
        }

        return redirect()->back()->with('success', 'Kebutuhan shift berhasil diperbarui.');
    }
}
