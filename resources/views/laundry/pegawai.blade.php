@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 p-3">
    <h3 class="text-primary fw-bold mb-4">Data Pegawai</h3>
    
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Pegawai</th>
                    <th>Email</th>
                    <th>Terakhir Login</th> {{-- Kolom Baru --}}
                </tr>
            </thead>
            <tbody>
                @forelse($users as $no => $u)
                <tr>
                    <td class="text-center">{{ $no + 1 }}</td>
                    <td class="fw-bold text-capitalize">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td class="text-center">
                        @if($u->last_login_at)
                            @php
                                // Mengatur bahasa Carbon ke Indonesia
                                \Carbon\Carbon::setLocale('id');
                            @endphp
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark">
                                    {{ \Carbon\Carbon::parse($u->last_login_at)->translatedFormat('l, d F Y') }}
                                </span>
                                <small class="text-muted">
                                    Pukul {{ \Carbon\Carbon::parse($u->last_login_at)->format('H:i') }} WIB
                                </small>
                            </div>
                        @else
                            <span class="badge bg-light text-danger border">Belum pernah login</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted p-4">Belum ada data pegawai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection