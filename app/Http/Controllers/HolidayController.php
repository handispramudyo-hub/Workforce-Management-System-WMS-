<?php

namespace App\Http\Controllers;

use App\Models\NationalHoliday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:hrd');
    }

    public function index()
    {
        $holidays = NationalHoliday::orderBy('date')->paginate(20);
        return view('holidays.index', compact('holidays'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:national_holidays,date',
            'name' => 'required|max:150',
            'is_national' => 'boolean',
        ]);

        NationalHoliday::create($validated);
        return redirect()->route('holidays.index')->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function destroy(NationalHoliday $holiday)
    {
        $holiday->delete();
        return redirect()->route('holidays.index')->with('success', 'Hari libur berhasil dihapus.');
    }
}
