@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Pesan Masuk</h2>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tombol Hapus Terpilih --}}
    <div class="d-flex justify-content-end mb-3">
        <button id="deleteSelected" class="btn-lucu btn-hapus" disabled>
            <i class="fas fa-trash"></i> Hapus Terpilih
        </button>
    </div>

    {{-- Tabel Pesan --}}
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th class="text-center fw-bold">Aksi</th>
                </tr>
            </thead>
            <tbody id="pesanTableBody">
                @forelse($pesans->reverse() as $pesan)
                    <tr class="{{ $pesan->is_read ? '' : 'table-warning' }}">
                        <td><input type="checkbox" class="message-checkbox" value="{{ $pesan->id }}"></td>
                        <td>{{ $pesan->name }}</td>
                        <td>
                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $pesan->email }}&su=Tanggapan%20dari%20Perumda%20Pasar&body=Halo%20{{ urlencode($pesan->name) }},%0AKami%20telah%20menerima%20pesan%20Anda."
                               target="_blank"
                               class="text-decoration-none text-primary">
                               {{ $pesan->email }}
                            </a>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($pesan->message, 50) }}</td>
                        <td>{{ $pesan->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.pesan.show', $pesan->id) }}" class="btn-lucu btn-lihat" title="Lihat Pesan">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Tidak ada pesan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <audio id="notification-sound" src="{{ asset('audio/notif.mp3') }}"></audio>
</div>

{{-- Style --}}
<style>
    .table-warning {
        background-color: #fff3cd;
    }
    .btn-lucu {
        border-radius: 12px;
        font-weight: 500;
        padding: 8px 16px;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        text-decoration: none;
        user-select: none;
        border: 1px solid transparent;
    }
    .btn-hapus {
        background-color: #DC5F5F;
        color: #fff;
        border: 1px solid #b84747;
    }
    .btn-hapus:disabled {
        background-color: #ccc;
        color: #888;
        cursor: not-allowed;
        border: 1px solid #aaa;
    }
    .btn-hapus:not(:disabled):hover {
        opacity: 0.9;
        transform: scale(1.02);
    }
    .btn-lihat {
        background-color: #3BAFDA;
        color: #fff;
        padding: 6px 12px;
        font-size: 14px;
        border-radius: 12px;
        border: 1px solid #2997c6;
    }
    .btn-lihat:hover {
        opacity: 0.9;
        transform: scale(1.02);
        color: #fff;
        text-decoration: none;
    }
</style>

{{-- Script --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('selectAll');
    const deleteSelectedButton = document.getElementById('deleteSelected');
    const pesanTableBody = document.querySelector('#pesanTableBody');
    const sound = new Audio('{{ asset('audio/notif.mp3') }}');
    let lastCheck = Date.now();

    function toggleDeleteButton() {
        const anyChecked = document.querySelectorAll('.message-checkbox:checked').length > 0;
        deleteSelectedButton.disabled = !anyChecked;
    }

    selectAll.addEventListener('change', () => {
        document.querySelectorAll('.message-checkbox').forEach(cb => cb.checked = selectAll.checked);
        toggleDeleteButton();
    });

    document.addEventListener('change', e => {
        if (e.target.classList.contains('message-checkbox')) {
            const allChecked = document.querySelectorAll('.message-checkbox').length === document.querySelectorAll('.message-checkbox:checked').length;
            selectAll.checked = allChecked;
            toggleDeleteButton();
        }
    });

    deleteSelectedButton.addEventListener('click', () => {
        const selectedIds = Array.from(document.querySelectorAll('.message-checkbox:checked')).map(cb => cb.value);

        if (!confirm('Apakah Anda yakin ingin menghapus pesan yang dipilih?')) return;

        fetch('{{ route('admin.pesan.bulkDelete') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ ids: selectedIds })
        })
        .then(res => res.ok ? location.reload() : alert('Gagal menghapus pesan.'))
        .catch(() => alert('Terjadi kesalahan jaringan.'));
    });

    setInterval(() => {
        fetch('{{ route('admin.pesan.checkNew') }}?since=' + lastCheck)
            .then(res => res.json())
            .then(data => {
                if (data.newMessages.length > 0) {
                    sound.currentTime = 0;
                    sound.play().catch(e => console.log('Gagal play suara:', e));

                    data.newMessages.forEach(msg => {
                        const tr = document.createElement('tr');
                        tr.className = 'table-warning';
                        tr.innerHTML = `
                            <td><input type="checkbox" class="message-checkbox" value="${msg.id}"></td>
                            <td>${msg.name}</td>
                            <td><a href="https://mail.google.com/mail/?view=cm&fs=1&to=${msg.email}&su=Tanggapan%20dari%20Perumda%20Pasar&body=Halo%20${encodeURIComponent(msg.name)},%0AKami%20telah%20menerima%20pesan%20Anda." target="_blank" class="text-decoration-none text-primary">${msg.email}</a></td>
                            <td>${msg.message.substring(0,50)}...</td>
                            <td>${msg.created_at}</td>
                            <td class="text-center">
                                <a href="/admin/pesan/${msg.id}" class="btn-lucu btn-lihat"><i class="fas fa-eye"></i> Lihat</a>
                            </td>
                        `;
                        pesanTableBody.prepend(tr);
                    });

                    toggleDeleteButton();
                }

                lastCheck = Date.now();
            })
            .catch(err => console.error('Polling error:', err));
    }, 5000);

    try {
        const badge = parent.document.getElementById('pesan-badge');
        if (badge) {
            badge.textContent = '0';
            badge.style.display = 'none';
        }
    } catch (e) {
        console.log('Tidak bisa reset badge (bukan iframe)');
    }
});
</script>
@endsection
