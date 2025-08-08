<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fukushuu;
use App\Models\FukushuuMeet;

class FukushuuMeetController extends Controller
{
    public function create($fukushuu_id)
    {
        $fukushuu = Fukushuu::findOrFail($fukushuu_id);
        return view('backend.admin.fukushuu_meet.create', compact('fukushuu'));
    }

    public function store(Request $request, $fukushuu_id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'meeting_link' => 'required|url',
            'scheduled_at' => 'required|date',
            'description' => 'nullable|string',
        ]);

        FukushuuMeet::create([
            'fukushuu_id' => $fukushuu_id,
            'title' => $request->title,
            'meeting_link' => $request->meeting_link,
            'scheduled_at' => $request->scheduled_at,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.fukushuu.show', $fukushuu_id)->with('success', 'Meet created!');
    }

    public function destroy($id)
    {
        $meet = FukushuuMeet::findOrFail($id);
        $meet->delete();

        return redirect()->back()->with('success', 'Meet deleted successfully!');
    }

    public function edit($id)
    {
        $meet = FukushuuMeet::findOrFail($id);
        return view('backend.admin.fukushuu_meet.edit', compact('meet'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'meeting_link' => 'required|url',
            'scheduled_at' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $meet = FukushuuMeet::findOrFail($id);

        $meet->update([
            'title' => $request->title,
            'meeting_link' => $request->meeting_link,
            'scheduled_at' => $request->scheduled_at,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.fukushuu.show', $meet->fukushuu_id)
            ->with('success', 'Meet updated successfully!');
    }
}
