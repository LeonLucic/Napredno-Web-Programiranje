
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detalji projekta
        </h2>
    </x-slot>

    <div style="max-width:900px; margin:30px auto; padding:20px;">

        @if(session('success'))
            <div style="background:#dcfce7; padding:15px; border-radius:8px; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fee2e2; padding:15px; border-radius:8px; margin-bottom:20px;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 2px 10px #00000012;">

            <h1 style="font-size:26px; font-weight:bold; margin-bottom:20px;">
                {{ $project->naziv }}
            </h1>

            <p style="margin-bottom:12px;">
                <strong>Opis:</strong> {{ $project->opis }}
            </p>

            <p style="margin-bottom:12px;">
                <strong>Cijena:</strong>
                {{ number_format($project->cijena, 2) }} EUR
            </p>

            <p style="margin-bottom:12px;">
                <strong>Voditelj:</strong>
                {{ $project->voditelj->name }}
            </p>

            <p style="margin-bottom:12px;">
                <strong>Datum pocetka:</strong>
                {{ $project->datum_pocetka->format('d.m.Y.') }}
            </p>

            <p style="margin-bottom:20px;">
                <strong>Datum zavrsetka:</strong>
                {{ $project->datum_zavrsetka?->format('d.m.Y.') ?? 'Nije odreden' }}
            </p>

            <h3 style="font-weight:bold; font-size:18px; margin-bottom:10px;">
                Clanovi tima
            </h3>

            <ul style="margin-left:20px; margin-bottom:25px; list-style:disc;">
                @forelse($project->clanovi as $clan)
                    <li>{{ $clan->name }}</li>
                @empty
                    <li>Nema dodanih clanova.</li>
                @endforelse
            </ul>

            <h3 style="font-weight:bold; font-size:18px; margin-bottom:10px;">
                Obavljeni poslovi
            </h3>

            <p style="margin-bottom:25px; white-space:pre-line;">
                {{ $project->obavljeni_poslovi ?: 'Nema upisanih poslova.' }}
            </p>

            @if($project->user_id === auth()->id())

                <a href="{{ route('projects.edit', $project) }}"
                    style="display:inline-block; background:#2563eb; color:white; padding:12px 22px; border-radius:7px; text-decoration:none; margin-right:10px;">
                    Uredi cijeli projekt
                </a>

                <form method="POST"
                    action="{{ route('projects.destroy', $project) }}"
                    style="display:inline-block;"
                    onsubmit="return confirm('Obrisati projekt?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        style="background:#dc2626; color:white; border:none; padding:12px 22px; border-radius:7px; cursor:pointer;">
                        Obrisi projekt
                    </button>
                </form>

            @else

                <form method="POST"
                    action="{{ route('projects.tasks', $project) }}">
                    @csrf
                    @method('PATCH')

                    <label style="display:block; font-weight:bold; margin-bottom:10px;">
                        Uredi obavljene poslove:
                    </label>

                    <textarea name="obavljeni_poslovi" rows="5"
                        style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:15px;">{{ old('obavljeni_poslovi', $project->obavljeni_poslovi) }}</textarea>

                    <button type="submit"
                        style="background:#16a34a; color:white; border:none; padding:12px 22px; border-radius:7px; cursor:pointer;">
                        Spremi poslove
                    </button>
                </form>

            @endif

            <div style="margin-top:30px;">
                <a href="{{ route('projects.index') }}"
                    style="color:#2563eb; text-decoration:underline;">
                    Povratak na moje projekte
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
