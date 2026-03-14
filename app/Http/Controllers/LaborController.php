<?php

namespace App\Http\Controllers;

use App\Models\Labor;
use Illuminate\Http\Request;

class LaborController extends Controller
{
    public function index()
    {
        $labors = Labor::all();
        return view('labors.index', compact('labors'));
    }

    public function create()
    {
        return view('labors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Labor::create($request->all());

        return redirect()->route('labors.index')->with('success', 'Labor added successfully.');
    }

    public function edit(Labor $labor)
    {
        return view('labors.edit', compact('labor'));
    }

    public function update(Request $request, Labor $labor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $labor->update($request->all());

        return redirect()->route('labors.index')->with('success', 'Labor updated successfully.');
    }

    public function destroy(Labor $labor)
    {
        $labor->delete();
        return redirect()->route('labors.index')->with('success', 'Labor deleted successfully.');
    }
}
