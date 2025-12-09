<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class VotersController extends Controller
{
    public function index()
    {
        $voters = Voter::all();
        return view('admin.voters.index', compact('voters'));
    }

    public function create()
    {
        return view('admin.voters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:voters,name',
        ]);

        // Create the voter record
        Voter::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.voters.index')->with('success', 'Voter information has been saved successfully!');
    }

    public function edit($id)
    {
        $voter = Voter::findOrFail($id);
        return view('admin.voters.edit', compact('voter'));
    }

    public function update(Request $request, $id)
    {
        $voter = Voter::findOrFail($id);

        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255|unique:voters,name,' . $voter->id,
        ]);

        // Update the voter's information
        $voter->update([
            'name' => $request->name,
        ]);

        // Redirect with success message
        return redirect()->route('admin.voters.index')->with('success', 'Voter updated successfully.');
    }

    public function destroy($id)
    {
        $voter = Voter::findOrFail($id);

        $voter->delete();

        return redirect()->route('admin.voters.index')->with('success', 'Voter deleted successfully.');
    }

}
