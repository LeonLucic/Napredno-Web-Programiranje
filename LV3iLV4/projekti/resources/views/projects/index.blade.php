
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Moji projekti
        </h2>
    </x-slot>

    <div style="max-width:1000px; margin:30px auto; padding:20px;">

        @if(session('success'))
            <div style="background:#dcfce7; padding:15px; border-radius:8px; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('projects.create') }}"
           style="display:inline-block; background:#2563eb; color:white; padding:12px 22px; border-radius:7px; text-decoration:none; margin-bottom:25px;">
            + Novi projekt
        </a>

        <h2 style="font-size:22px; font-weight:bold; margin-bottom:20px;">
            Projekti koje vodim
        </h2>

        @forelse($moji as $projekt)
            <div style="background:white; padding:25px; border-radius:10px; margin-bottom:20px; box-shadow:0 2px 8px #00000012;">
                <h3 style="font-size:20px; font-weight:bold;">
                    {{ $projekt->naziv }}
                </h3>

                <p style="margin-top:10px;">{{ $projekt->opis }}</p>
                <p>Cijena: {{ number_format($projekt->cijena, 2) }} EUR</p>
                <p>Clanovi: {{ $projekt->clanovi->count() }}</p>

                <a href="{{ route('projects.show', $projekt) }}"
                   style="display:inline-block; background:#2563eb; color:white; padding:10px 18px; border-radius:6px; text-decoration:none; margin-top:15px;">
                    Otvori projekt
                </a>
            </div>
        @empty
            <p style="margin-bottom:30px;">Jos nemas svojih projekata.</p>
        @endforelse

        <h2 style="font-size:22px; font-weight:bold; margin:30px 0 20px;">
            Projekti na kojima sam clan
        </h2>

        @forelse($timovi as $projekt)
            <div style="background:white; padding:25px; border-radius:10px; margin-bottom:20px; box-shadow:0 2px 8px #00000012;">
                <h3 style="font-size:20px; font-weight:bold;">
                    {{ $projekt->naziv }}
                </h3>

                <p>Voditelj: {{ $projekt->voditelj->name }}</p>

                <a href="{{ route('projects.show', $projekt) }}"
                   style="display:inline-block; background:#2563eb; color:white; padding:10px 18px; border-radius:6px; text-decoration:none; margin-top:15px;">
                    Otvori projekt
                </a>
            </div>
        @empty
            <p>Nisi dodan ni na jedan projekt.</p>
        @endforelse

    </div>
</x-app-layout>
