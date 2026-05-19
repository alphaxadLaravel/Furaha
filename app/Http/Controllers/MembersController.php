<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Relationship;
use Illuminate\Http\Request;

class MembersController extends Controller
{
    public function index()
    {
        $members = Member::orderBy('ref_no')->paginate(10);
        return view('pages.members.index', compact('members'));
    }

    public function create()
    {
        $relationships = Relationship::where('status', 'active')->orderBy('description')->get();
        return view('pages.members.create', compact('relationships'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ref_no' => 'required|string|unique:members,ref_no',
            'nida' => 'nullable|string',
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'doj' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'member_status' => 'nullable|string',
            'account_no' => 'nullable|string',
            'bank_name' => 'nullable|string',
        ]);
        Member::create($validated);
        return redirect()->route('members.index')->with('success', 'Member registered successfully.');
    }

    public function show($id)
    {
        $member = Member::with('dependants.relationship')->findOrFail($id);
        return view('pages.members.show', compact('member'));
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);
        $relationships = Relationship::where('status', 'active')->orderBy('description')->get();
        return view('pages.members.edit', compact('member', 'relationships'));
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $validated = $request->validate([
            'ref_no' => 'required|string|unique:members,ref_no,' . $member->id,
            'nida' => 'nullable|string',
            'first_name' => 'required|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'required|string',
            'doj' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'member_status' => 'nullable|string',
            'account_no' => 'nullable|string',
            'bank_name' => 'nullable|string',
        ]);
        $member->update($validated);
        return redirect()->route('members.show', $member->id)->with('success', 'Member updated successfully.');
    }
}
