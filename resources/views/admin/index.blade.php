@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<div class="card"><h1>Admin</h1></div>

<div class="card">
    <h2>Kelola User</h2>
    <table>
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Peran</th><th>Aksi</th></tr>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    @if ($user->is(auth()->user()))
                        <span class="muted">(akun Anda)</span>
                    @else
                        <form class="inline" method="post" action="{{ route('admin.users.role', $user) }}">
                            @csrf
                            @method('PATCH')
                            <select name="role">
                                @foreach (\App\Models\User::ROLES as $role)
                                    <option value="{{ $role }}" @selected($role === $user->role)>{{ $role }}</option>
                                @endforeach
                            </select>
                            <button class="sm" type="submit">Ubah</button>
                        </form>
                        <form class="inline" method="post" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Hapus user beserta proyek dan penawarannya?')">
                            @csrf
                            @method('DELETE')
                            <button class="sm sec" type="submit">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</div>

<div class="card">
    <h2>Kelola Proyek</h2>
    <table>
        <tr><th>ID</th><th>Judul</th><th>Klien</th><th>Status</th><th>Aksi</th></tr>
        @foreach ($projects as $project)
            <tr>
                <td>{{ $project->id }}</td>
                <td><a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a></td>
                <td>{{ $project->client->name }}</td>
                <td><span class="badge {{ $project->status === 'open' ? 'open' : 'closed' }}">{{ $project->status }}</span></td>
                <td>
                    <form class="inline" method="post" action="{{ route('projects.destroy', $project) }}"
                          onsubmit="return confirm('Hapus proyek beserta penawarannya?')">
                        @csrf
                        @method('DELETE')
                        <button class="sm sec" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
