<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MeetingController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $query = DB::table('meetings')
            ->join('users', 'meetings.created_by', '=', 'users.id')
            ->select('meetings.*', 'users.name as creator_name');

        if ($category) {
            $query->where('meetings.category', $category);
        }

        $meetings = $query->orderBy('meetings.meeting_date', 'desc')->get();

        return view('meetings.index', compact('meetings', 'category'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|in:rutin,koordinasi,evaluasi',
            'meeting_date' => 'required|date',
            'location_or_link' => 'required|string|max:255',
        ], [
            'title.required' => 'Agenda rapat wajib diisi.',
            'meeting_date.required' => 'Tanggal & jam rapat wajib ditentukan.',
            'location_or_link.required' => 'Lokasi ruang atau link Video Call wajib diisi.',
        ]);

        try {
            DB::table('meetings')->insert([
                'created_by' => Auth::id(),
                'title' => $request->title,
                'category' => $request->category,
                'meeting_date' => $request->meeting_date,
                'location_or_link' => $request->location_or_link,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Jadwal rapat rutin berhasil disimpan!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan jadwal rapat: ' . $e->getMessage()]);
        }
    }
}