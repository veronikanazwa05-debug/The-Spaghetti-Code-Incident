<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $term = $request->string('q')->trim()->toString();

        $projects = Project::with('client')
            ->withCount('bids')
            ->search($term)
            ->latest('id')
            ->get();

        return view('projects.index', compact('projects', 'term'));
    }

    public function show(Project $project): View
    {
        $project->load('client');

        $bids = $project->bids()
            ->with('developer')
            ->orderByRaw("status = 'accepted' desc")
            ->orderBy('price')
            ->orderBy('id')
            ->get();

        return view('projects.show', compact('project', 'bids'));
    }

    public function create(): View
    {
        Gate::authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Project::class);

        $data = $request->validate($this->rules(creating: true));

        // client_id selalu dari user yang login, bukan dari form.
        $project = $request->user()->projects()->create($data);

        return redirect()->route('projects.show', $project)->with('status', 'Proyek berhasil dipasang.');
    }

    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $project->update($request->validate($this->rules(creating: false)));

        return redirect()->route('projects.show', $project)->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete(); // penawaran ikut terhapus lewat foreign key cascade

        return redirect()->route('projects.index')->with('status', 'Proyek dihapus.');
    }

    private function rules(bool $creating): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:50'],
            'budget_min' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'budget_max' => ['required', 'integer', 'gte:budget_min', 'max:999999999999'],
            'bid_deadline' => $creating
                ? ['required', 'date', 'after_or_equal:today']
                : ['required', 'date'],
        ];
    }
}
