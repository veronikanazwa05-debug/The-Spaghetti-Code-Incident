@extends('layouts.app')
@section('title', $project->title)
@section('content')
<div class="card">
    <h1>
        {{ $project->title }}
        <span class="badge {{ $project->status === 'open' ? 'open' : 'closed' }}">{{ $project->status }}</span>
    </h1>
    <p class="muted">
        Kategori: {{ $project->category }} |
        Klien: {{ $project->client->name }} |
        Budget: Rp {{ number_format($project->budget_min, 0, ',', '.') }} - Rp {{ number_format($project->budget_max, 0, ',', '.') }} |
        Batas lelang: {{ $project->bid_deadline->format('Y-m-d') }}
    </p>
    {{-- e() lalu nl2br: teks di-escape dulu (anti XSS), baru baris baru diubah jadi <br> --}}
    <p>{!! nl2br(e($project->description)) !!}</p>

    @can('update', $project)
        <a class="btn sm" href="{{ route('projects.edit', $project) }}">Edit</a>
    @endcan
    @can('delete', $project)
        <form class="inline" method="post" action="{{ route('projects.destroy', $project) }}"
              onsubmit="return confirm('Hapus proyek beserta penawarannya?')">
            @csrf
            @method('DELETE')
            <button class="sm danger" type="submit">Hapus</button>
        </form>
    @endcan
</div>

<div class="card">
    <h2>Penawaran ({{ $bids->count() }})</h2>
    @if ($bids->isEmpty())
        <p>Belum ada penawaran.</p>
    @else
        <table>
            <tr><th>Developer</th><th>Harga</th><th>Durasi</th><th>Proposal</th></tr>
            @foreach ($bids as $bid)
                <tr class="{{ $bid->status === 'accepted' ? 'winner' : '' }}">
                    <td>
                        {{ $bid->developer->name }}
                        @if ($bid->status === 'accepted')
                            <span class="badge win">Pemenang</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($bid->price, 0, ',', '.') }}</td>
                    <td>{{ $bid->duration_days }} hari</td>
                    <td>{!! nl2br(e($bid->proposal)) !!}</td>
                </tr>
            @endforeach
        </table>
    @endif
</div>
@endsection
