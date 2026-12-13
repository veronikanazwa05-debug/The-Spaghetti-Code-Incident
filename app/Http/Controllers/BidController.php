<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class BidController extends Controller
{
    /** Developer mengajukan penawaran. */
    public function store(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('bid', $project);

        if (! $project->isOpen()) {
            return back()->with('error', 'Lelang sudah ditutup; penawaran tidak dapat diajukan.');
        }

        $data = $request->validate([
            'price' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'proposal' => ['required', 'string', 'max:5000'],
        ]);

        $developerId = $request->user()->id; // dari sesi, bukan dari form

        if ($project->bids()->where('developer_id', $developerId)->exists()) {
            return back()->with('error', 'Anda sudah mengajukan penawaran pada proyek ini.');
        }

        try {
            $project->bids()->create($data + ['developer_id' => $developerId]);
        } catch (UniqueConstraintViolationException) {
            // Jaga-jaga bila dua permintaan masuk bersamaan; unique index di database yang menang.
            return back()->with('error', 'Anda sudah mengajukan penawaran pada proyek ini.');
        }

        return redirect()->route('projects.show', $project)->with('status', 'Penawaran berhasil dikirim.');
    }

    /** Klien memilih pemenang: satu transaksi, baris proyek dikunci. */
    public function pick(Request $request, Project $project, Bid $bid): RedirectResponse
    {
        Gate::authorize('pick', $project);
        abort_unless($bid->project_id === $project->id, 404);

        $error = DB::transaction(function () use ($project, $bid): ?string {
            $locked = Project::whereKey($project->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'open') {
                return 'Pemenang sudah dipilih atau lelang sudah ditutup.';
            }

            $locked->bids()->where('id', '!=', $bid->id)->update(['status' => 'rejected']);
            $locked->bids()->whereKey($bid->id)->update(['status' => 'accepted']);
            $locked->update(['status' => 'closed']);

            return null;
        });

        return $error
            ? back()->with('error', $error)
            : back()->with('status', 'Pemenang berhasil dipilih.');
    }
}
