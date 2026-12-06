
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Uredi projekt
        </h2>
    </x-slot>

    <div style="max-width:850px; margin:30px auto; padding:20px;">
        <div style="background:white; padding:30px; border-radius:12px; box-shadow:0 2px 10px #00000012;">

            @if($errors->any())
                <div style="background:#fee2e2; padding:15px; margin-bottom:20px;">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST"
                action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')

                <label style="display:block; margin-bottom:8px;">Naziv projekta</label>
                <input name="naziv" required
                    value="{{ old('naziv', $project->naziv) }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <label style="display:block; margin-bottom:8px;">Opis projekta</label>
                <textarea name="opis" required
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">{{ old('opis', $project->opis) }}</textarea>

                <label style="display:block; margin-bottom:8px;">Cijena (EUR)</label>
                <input type="number" step="0.01" min="0"
                    name="cijena" required
                    value="{{ old('cijena', $project->cijena) }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <label style="display:block; margin-bottom:8px;">Obavljeni poslovi</label>
                <textarea name="obavljeni_poslovi"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">{{ old('obavljeni_poslovi', $project->obavljeni_poslovi) }}</textarea>

                <label style="display:block; margin-bottom:8px;">Datum pocetka</label>
                <input type="date" name="datum_pocetka" required
                    value="{{ old('datum_pocetka', $project->datum_pocetka->format('Y-m-d')) }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <label style="display:block; margin-bottom:8px;">Datum zavrsetka</label>
                <input type="date" name="datum_zavrsetka"
                    value="{{ old('datum_zavrsetka', $project->datum_zavrsetka?->format('Y-m-d')) }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <h3 style="font-weight:bold; font-size:18px; margin-bottom:15px;">
                    Clanovi tima
                </h3>

                @php
                    $odabrani = old(
                        'clanovi',
                        $project->clanovi->pluck('id')->all()
                    );
                @endphp

                @foreach($korisnici as $korisnik)
                    <label style="display:block; margin-bottom:10px;">
                        <input type="checkbox"
                            name="clanovi[]"
                            value="{{ $korisnik->id }}"
                            @checked(in_array($korisnik->id, $odabrani))>
                        {{ $korisnik->name }} ({{ $korisnik->email }})
                    </label>
                @endforeach

                <div style="margin-top:25px;">
                    <button type="submit"
                        style="background:#2563eb; color:white; border:none; padding:12px 22px; border-radius:7px; cursor:pointer;">
                        Spremi promjene
                    </button>

                    <a href="{{ route('projects.show', $project) }}"
                        style="margin-left:15px; color:#475569;">
                        Odustani
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
