<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\TestType;
use App\Models\User;
use App\Models\ActivityTest;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Tampilkan semua kegiatan
     */
    public function index()
    {
        $activities = Activity::where('created_by', auth()->id())
            ->withCount(['participants', 'submissions'])
            ->latest()
            ->paginate(10);
        
        return view('admin.activities.index', compact('activities'));
    }

    /**
     * Tampilkan formulir untuk membuat kegiatan
     */
    public function create()
    {
        return view('admin.activities.create');
    }

    /**
     * Simpan kegiatan baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,completed',
        ]);

        $activity = Activity::create([
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $validated['status'],
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Kegiatan berhasil dibuat!');
    }

    /**
     * Tampilkan detail kegiatan
     */
    public function show(Activity $activity)
    {
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.activities')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $activity->load(['activityTests.testType', 'participants']);
        $testTypes = TestType::all();
        $availableParticipants = User::where('role', 'peserta')
            ->whereNotIn('id', $activity->participants->pluck('id'))
            ->get();

        return view('admin.activities.show', compact('activity', 'testTypes', 'availableParticipants'));
    }

    /**
     * Tampilkan formulir edit
     */
    public function edit(Activity $activity)
    {
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.activities')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        return view('admin.activities.edit', compact('activity'));
    }

    /**
     * Perbarui kegiatan
     */
    public function update(Request $request, Activity $activity)
    {
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.activities')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,completed',
        ]);

        $activity->update($validated);

        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Kegiatan berhasil diupdate!');
    }

    /**
     * Hapus kegiatan
     */
    public function destroy(Activity $activity)
    {
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.activities')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $activity->delete();

        return redirect()->route('admin.activities')
            ->with('success', 'Kegiatan berhasil dihapus!');
    }

    /**
     * Tambah tes ke kegiatan
     */
    public function addTest(Request $request, Activity $activity)
    {
        if ($activity->created_by !== auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $validated = $request->validate([
            'test_type_id' => 'required|exists:test_types,id',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        // Periksa apakah tes sudah ditambahkan
        $exists = ActivityTest::where('activity_id', $activity->id)
            ->where('test_type_id', $validated['test_type_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Tes ini sudah ditambahkan ke kegiatan!');
        }

        ActivityTest::create([
            'activity_id' => $activity->id,
            'test_type_id' => $validated['test_type_id'],
            'duration_minutes' => $validated['duration_minutes'],
        ]);

        return back()->with('success', 'Tes berhasil ditambahkan!');
    }

    /**
     * Edit tes dalam kegiatan
     */
    public function editTest(Activity $activity, ActivityTest $activityTest)
    {
        if ($activity->created_by !== auth()->id() || $activityTest->activity_id !== $activity->id) {
            return back()->with('error', 'Anda tidak memiliki akses!');
        }

        return view('admin.activities.edit-test', compact('activity', 'activityTest'));
    }

    /**
     * Perbarui tes dalam kegiatan
     */
    public function updateTest(Request $request, Activity $activity, ActivityTest $activityTest)
    {
        if ($activity->created_by !== auth()->id() || $activityTest->activity_id !== $activity->id) {
            return back()->with('error', 'Anda tidak memiliki akses!');
        }

        $validated = $request->validate([
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        $activityTest->update($validated);

        return redirect()->route('admin.activities.show', $activity)
            ->with('success', 'Pengaturan tes berhasil diperbarui!');
    }

    /**
     * Hapus tes dari kegiatan
     */
    public function removeTest(Activity $activity, ActivityTest $activityTest)
    {
        if ($activity->created_by !== auth()->id() || $activityTest->activity_id !== $activity->id) {
            return back()->with('error', 'Anda tidak memiliki akses!');
        }

        $activityTest->delete();

        return back()->with('success', 'Tes berhasil dihapus dari kegiatan!');
    }

    /**
     * Tambah peserta ke kegiatan
     */
    public function addParticipant(Request $request, Activity $activity)
    {
        if ($activity->created_by !== auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($validated['user_id']);

        if ($user->role !== 'peserta') {
            return back()->with('error', 'User ini bukan peserta!');
        }

        if ($activity->hasParticipant($validated['user_id'])) {
            return back()->with('error', 'Peserta sudah terdaftar di kegiatan ini!');
        }

        $activity->participants()->attach($validated['user_id'], [
            'registered_at' => now(),
        ]);

        return back()->with('success', 'Peserta berhasil ditambahkan!');
    }

    /**
     * Hapus peserta dari kegiatan
     */
    public function removeParticipant(Activity $activity, User $user)
    {
        if ($activity->created_by !== auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki akses!');
        }

        $activity->participants()->detach($user->id);

        return back()->with('success', 'Peserta berhasil dihapus dari kegiatan!');
    }

    /**
     * Tampilkan hasil kegiatan
     */
    public function results(Activity $activity)
    {
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.activities')
                ->with('error', 'Anda tidak memiliki akses!');
        }

        $participants = $activity->participants()
            ->withCount('submissions')
            ->get();

        return view('admin.activities.results', compact('activity', 'participants'));
    }

    /**
     * Tampilkan hasil peserta dalam kegiatan
     */
    public function participantResults(Activity $activity, User $user)
    {
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.activities')
                ->with('error', 'Anda tidak memiliki akses!');
        }

        if (!$activity->hasParticipant($user->id)) {
            return back()->with('error', 'User bukan peserta kegiatan ini!');
        }

        $submissions = $activity->submissions()
            ->where('user_id', $user->id)
            ->with(['testType', 'question'])
            ->get()
            ->groupBy('test_type_id');

        return view('admin.activities.participant-results', compact('activity', 'user', 'submissions'));
    }
}
