<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = $request->user()->schedules()->orderBy('day')->orderBy('start_time')->get();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('schedules.form', ['schedule' => new Schedule]);
    }

    public function store(Request $request)
    {
        $request->user()->schedules()->create($this->validated($request));

        return redirect()->route('schedules.index')->with('success', 'Jadwal dibuka.');
    }

    public function edit(Request $request, Schedule $schedule)
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);

        return view('schedules.form', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);
        $schedule->update($this->validated($request, $schedule->id));

        return redirect()->route('schedules.index')->with('success', 'Jadwal diperbarui.');
    }

    public function destroy(Request $request, Schedule $schedule)
    {
        abort_unless($schedule->user_id === $request->user()->id, 403);
        $schedule->delete(); // sesi yang sudah dipesan tetap ada karena datanya disalin

        return back()->with('success', 'Jadwal dihapus. Pesanan yang sudah masuk tetap berlaku.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'day' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'mode' => ['required', 'in:online,offline'],
            'location' => $request->mode === 'online'
                ? ['required', 'url', 'max:255', 'regex:#^https://([a-z0-9-]+\.)*(meet\.google\.com|zoom\.us|teams\.microsoft\.com|teams\.live\.com)/#i']
                : ['required', 'string', 'max:255'],
        ], ['location.regex' => 'Untuk online, pakai link https dari Google Meet, Zoom, atau Teams.']);

        $overlap = $request->user()->schedules()
            ->where('day', $data['day'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $data['end_time'].':00')
            ->where('end_time', '>', $data['start_time'].':00')
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages(['start_time' => 'Bentrok dengan jadwalmu yang lain.']);
        }

        return $data;
    }
}
