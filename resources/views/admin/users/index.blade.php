@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="container">

    {{-- HEADER --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5 text-dark">
            <i class="bi bi-people-fill text-purple"></i> Manajemen Akun
        </h1>
        <p class="text-muted fs-5">Daftar lengkap seluruh akun Pelanggan</p>
    </div>

    {{-- SEARCH + ADD --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">

        {{-- SEARCH --}}
        <input type="text" id="userSearch" class="form-control w-100 w-md-50 py-2" 
               placeholder="Cari berdasarkan nama, email, atau role...">

       
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                        <th>Diperbarui</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="userTable">
                    @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>

                        <td class="fw-semibold">{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>
                            @if ($user->role === 'admin')
                                <span class="badge bg-danger">ADMIN</span>
                            @else
                                <span class="badge bg-success">USER</span>
                            @endif
                        </td>

                        <td>{{ $user->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $user->updated_at->format('d M Y, H:i') }}</td>

                        <td class="text-center">

                            {{-- EDIT --}}
                            <a href="#" class="btn btn-primary btn-sm px-3">Edit</a>

                            {{-- COPY --}}
                            <button 
                                onclick="navigator.clipboard.writeText('{{ $user->email }}')"
                                class="btn btn-secondary btn-sm px-3">
                                Copy
                            </button>

                            {{-- DELETE --}}
                            <form action="" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm px-3">Delete</button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- SIMPLE SEARCH SCRIPT --}}
<script>
document.getElementById('userSearch').addEventListener('input', function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll('#userTable tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) 
            ? '' 
            : 'none';
    });
});
</script>

@endsection