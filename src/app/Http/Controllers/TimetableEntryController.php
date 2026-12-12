<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Http\Request;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::orderBy('day')
            ->orderBy('period')
            ->get();

        $dayNames = [1 => '月', 2 => '火', 3 => '水', 4 => '木', 5 => '金'];

        return view('entries.index', [
            'entries' => $entries,
            'dayNames' => $dayNames,
        ]);
    }

    public function create()
    {
        return view('entries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'day' => 'required|integer|between:1,5',
            'period' => 'required|integer|between:1,6',
            'title' => 'required|max:255',
            'room' => 'nullable|max:255',
        ], [
            'day.required' => '曜日は1〜5で入力してください',
            'day.integer' => '曜日は1〜5で入力してください',
            'day.between' => '曜日は1〜5で入力してください',
            'period.required' => '時限は1〜6で入力してください',
            'period.integer' => '時限は1〜6で入力してください',
            'period.between' => '時限は1〜6で入力してください',
            'title.required' => '授業名を入力してください',
        ]);

        $taken = TimetableEntry::where('day', $data['day'])
            ->where('period', $data['period'])
            ->exists();

        if ($taken) {
            return back()->withErrors([
                'period' => 'その曜日・時限にはすでに授業が登録されています',
            ])->withInput();
        }

        TimetableEntry::create($data);

        return redirect('/entries');
    }

    public function edit($id)
    {
        $entry = TimetableEntry::findOrFail($id);

        return view('entries.edit', ['entry' => $entry]);
    }

    public function update(Request $request, $id)
    {
        $entry = TimetableEntry::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|max:255',
            'room' => 'nullable|max:255',
        ], [
            'title.required' => '授業名を入力してください',
        ]);

        $entry->update($data);

        return redirect('/entries');
    }

    public function destroy($id)
    {
        $entry = TimetableEntry::findOrFail($id);
        $entry->delete();

        return redirect('/entries');
    }
}
