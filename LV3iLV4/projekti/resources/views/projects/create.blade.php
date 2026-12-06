
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Novi projekt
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

            <form method="POST" action="{{ route('projects.store') }}">
                @csrf

                <label style="display:block; margin-bottom:8px;">Naziv projekta</label>
                <input name="naziv" required
                    value="{{ old('naziv') }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <label style="display:block; margin-bottom:8px;">Opis projekta</label>
                <textarea name="opis" required
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">{{ old('opis') }}</textarea>

                <label style="display:block; margin-bottom:8px;">Cijena projekta (EUR)</label>
                <input type="number" step="0.01" min="0"
                    name="cijena" required
                    value="{{ old('cijena', 0) }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <label style="display:block; margin-bottom:8px;">Obavljeni poslovi</label>
                <textarea name="obavljeni_poslovi"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">{{ old('obavljeni_poslovi') }}</textarea>

                <label style="display:block; margin-bottom:8px;">Datum pocetka</label>
                <input type="date" name="datum_pocetka" required
                    value="{{ old('datum_pocetka') }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <label style="display:block; margin-bottom:8px;">Datum zavrsetka</label>
                <input type="date" name="datum_zavrsetka"
                    value="{{ old('datum_zavrsetka') }}"
                    style="width:100%; border:1px solid #ccc; padding:10px; border-radius:6px; margin-bottom:20px;">

                <h3 style="font-weight:bold; font-size:18px; margin-bottom:15px;">
                    Clanovi tima
                </h3>

                @forelse($korisnici as $korisnik)
                    <label style="display:block; margin-bottom:10px;">
                        <input type="checkbox"
                            name="clanovi[]"
                            value="{{ $korisnik->id }}"
                            @checked(in_array($korisnik->id, old('clanovi', [])))>
                        {{ $korisnik->name }} ({{ $korisnik->email }})
                    </label>
                @empty
                    <p style="color:#64748b;">
                        Nema drugih registriranih korisnika.
                    </p>
                @endforelse

                <div style="margin-top:25px;">
                    <button type="submit"
                        style="background:#2563eb; color:white; border:none; padding:12px 22px; border-radius:7px; cursor:pointer;">
                        Spremi projekt
                    </button>

                    <a href="{{ route('projects.index') }}"
                        style="margin-left:15px; color:#475569;">
                        Odustani
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
