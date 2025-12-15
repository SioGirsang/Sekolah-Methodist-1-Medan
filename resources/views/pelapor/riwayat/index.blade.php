@extends('layout.user.app')

@section('title', 'Riwayat Pengaduan')

@section('content')


<div class="riwayat-wrapper">

    <!-- HEADER -->
    <div class="riwayat-header">
        <h2>Riwayat Pengaduan</h2>
        <p>
            Berikut adalah daftar laporan yang telah Anda kirimkan.
            Anda dapat memantau status dan melihat detail penanganannya.
        </p>
    </div>

    <!-- TABLE -->
    <div class="table-card">
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Status Admin</th>
                    <th>Status Satgas</th>
                    <th>Tanggal Lapor</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($pengaduan as $item)
                <tr>
                    <td>#{{ $item->id_pengaduan }}</td>

                    <td class="status-admin">
                        {{ $item->status_admin }}
                    </td>

                    <td>
                        @if($item->status_satgas == 'Diterima')
                            <span class="status-satgas disetujui">
                                Disetujui
                            </span><br>
                            <span class="jadwal">
                                Jadwal Pertemuan:
                                {{ $item->tanggal_pertemuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pertemuan)->format('d M Y H:i')
                                    : 'Belum ditentukan'
                                }}
                            </span>
                        @elseif($item->status_satgas == 'Ditolak')
                            <span class="status-satgas ditolak">
                                Ditolak
                            </span>
                        @else
                            <span class="status-satgas pending">
                                {{ $item->status_satgas }}
                            </span>
                        @endif
                    </td>

                    <td>{{ $item->created_at->format('d M Y') }}</td>

                    <td>
                        <a href="{{ route('pelapor.riwayat.detail', $item->id_pengaduan) }}"
                           class="btn-detail">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-data">
                        Belum ada laporan pengaduan.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

</div>


    {{-- ================= PRE FOOTER ================= --}}
    <section class="pre-footer">

        <div class="pre-footer-grid">

            {{-- BRAND --}}
            <div>
                <h4>Satgas PPKPT</h4>
                <p>
                    Website Resmi Satgas Pencegahan dan Penanganan Kekerasan
                    di Universitas Methodist Indonesia.
                </p>

                <div class="footer-social">
                    <a href="#">
                        <div class="logo">
                            <img src="{{ asset('assets/img/fb.png') }}">
                        </div>
                    </a>
                    <a href="#">
                        <div class="logo">
                            <img src="{{ asset('assets/img/ig.png') }}">
                        </div>
                    </a>
                    <a href="#">
                        <div class="logo">
                            <img src="{{ asset('assets/img/yt.png') }}">
                        </div>
                    </a>
                </div>
            </div>

            {{-- TAUTAN TERKAIT --}}
            <div>
                <h4>Tautan Terkait</h4>
                <ul>
                    <li><a href="https://www.methodist.ac.id/home.do">Website Universitas</a></li>
                    <li><a href="https://kemendikdasmen.go.id/">Kemendikbudristek</a></li>
                    <li><a href="https://kemdiktisaintek.go.id/">Portal Sahabat</a></li>
                    <li><a href="https://www.lapor.go.id/">Layanan LAPOR!</a></li>
                </ul>
            </div>

            {{-- KEBIJAKAN --}}
            <div>
                <h4>Kebijakan</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Disclaimer</a></li>
                    <li><a href="#">Terms & Conditions</a></li>

                    </li>
                </ul>
            </div>

            {{-- HUBUNGI KAMI --}}
            <div class="contact-box">
                <h4>Hubungi Kami</h4>

                <div class="contact-item">
                    📍 Universitas Methodist Indonesia<br>
                    Medan, Sumatera Utara
                </div>

                <div class="contact-item">
                    📞 (061) 123456
                </div>

                <div class="contact-item">
                    ✉️ satgasppkpt@methodist.ac.id
                </div>

                <div class="footer-cta">
                    @auth
                <a href="{{ route('pelapor.dashboard') }}" class="primary" >
                    ⚠️ Buat Laporan
                </a>
            @endauth
                    <a href="#" class="secondary">💬 Konsultasi</a>
                </div>
            </div>

        </div>

    </section>

    {{-- ================= FOOTER ================= --}}
    <footer>
        <p>
            &copy; 2026
            <span class="footer-bold">Satgas PPKPT - Universitas Methodist Indonesia</span>.
            <span class="footer-fade">All Rights Reserved. | Made By Saputra</span>
        </p>
    </footer>

@endsection
