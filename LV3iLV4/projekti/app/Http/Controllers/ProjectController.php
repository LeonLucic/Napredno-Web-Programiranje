<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    // Moji projekti i projekti na kojima sam clan
    public function index()
    {
        $userId = auth()->id();

        $moji = Project::with('clanovi')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $timovi = Project::with('voditelj')
            ->whereHas('clanovi', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            })
            ->where('user_id', '!=', $userId)
            ->latest()
            ->get();

        return view('projects.index', compact('moji', 'timovi'));
    }

    // Obrazac za novi projekt
    public function create()
    {
        $korisnici = User::where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        return view('projects.create', compact('korisnici'));
    }

    // Spremanje novog projekta
    public function store(Request $request)
    {
        $podaci = $request->validate([
            'naziv' => 'required|string|max:255',
            'opis' => 'required|string',
            'cijena' => 'required|numeric|min:0',
            'obavljeni_poslovi' => 'nullable|string',
            'datum_pocetka' => 'required|date',
            'datum_zavrsetka' => 'nullable|date|after_or_equal:datum_pocetka',
            'clanovi' => 'nullable|array',
            'clanovi.*' => 'integer|distinct|exists:users,id',
        ]);

        $clanovi = array_values(array_filter(
            $podaci['clanovi'] ?? [],
            fn($id) => (int)$id !== (int)auth()->id()
        ));

        unset($podaci['clanovi']);

        DB::transaction(function () use ($podaci, $clanovi) {
            $projekt = Project::create([
                ...$podaci,
                'user_id' => auth()->id(),
            ]);

            $projekt->clanovi()->sync($clanovi);
        });

        return redirect()
            ->route('projects.index')
            ->with('success', 'Projekt je uspjesno dodan!');
    }

    // Detalji projekta
    public function show(Project $project)
    {
        $this->provjeriPristup($project);

        $project->load(['voditelj', 'clanovi']);

        return view('projects.show', compact('project'));
    }

    // Obrazac za uredivanje - samo voditelj
    public function edit(Project $project)
    {
        abort_unless($project->user_id === auth()->id(), 403);

        $korisnici = User::where('id', '!=', auth()->id())
            ->orderBy('name')
            ->get();

        $project->load('clanovi');

        return view('projects.edit', compact('project', 'korisnici'));
    }

    // Azuriranje projekta - samo voditelj
    public function update(Request $request, Project $project)
    {
        abort_unless($project->user_id === auth()->id(), 403);

        $podaci = $request->validate([
            'naziv' => 'required|string|max:255',
            'opis' => 'required|string',
            'cijena' => 'required|numeric|min:0',
            'obavljeni_poslovi' => 'nullable|string',
            'datum_pocetka' => 'required|date',
            'datum_zavrsetka' => 'nullable|date|after_or_equal:datum_pocetka',
            'clanovi' => 'nullable|array',
            'clanovi.*' => 'integer|distinct|exists:users,id',
        ]);

        $clanovi = array_values(array_filter(
            $podaci['clanovi'] ?? [],
            fn($id) => (int)$id !== (int)auth()->id()
        ));

        unset($podaci['clanovi']);

        DB::transaction(function () use ($project, $podaci, $clanovi) {
            $project->update($podaci);
            $project->clanovi()->sync($clanovi);
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Projekt je azuriran!');
    }

    // Clan smije mijenjati SAMO obavljene poslove
    public function updateTasks(Request $request, Project $project)
    {
        $this->provjeriPristup($project);

        $podaci = $request->validate([
            'obavljeni_poslovi' => 'nullable|string',
        ]);

        $project->update([
            'obavljeni_poslovi' => $podaci['obavljeni_poslovi'] ?? null,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Obavljeni poslovi su spremljeni!');
    }

    // Brisanje - samo voditelj
    public function destroy(Project $project)
    {
        abort_unless($project->user_id === auth()->id(), 403);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Projekt je obrisan!');
    }

    // Provjera je li korisnik voditelj ili clan
    private function provjeriPristup(Project $project): void
    {
        $voditelj = $project->user_id === auth()->id();

        $clan = $project->clanovi()
            ->where('users.id', auth()->id())
            ->exists();

        abort_unless($voditelj || $clan, 403);
    }
}
