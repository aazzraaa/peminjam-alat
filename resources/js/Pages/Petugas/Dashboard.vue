<script setup>
import PetugasLayout from "@/Layouts/PetugasLayout.vue";
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    stats: {
        type: Object,
        default: () => ({
            pengajuanMenunggu: 0,
            sedangDipinjam: 0,
            pengembalianHariIni: 0,
        }),
    },

    aktivitasTerbaru: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Dashboard Petugas" />

    <PetugasLayout>
        <div class="dashboard">
            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <p class="eyebrow">PANEL PETUGAS</p>

                    <h1>Dashboard Petugas</h1>

                    <p class="subtitle">
                        Kelola peminjaman dan pengembalian alat laboratorium.
                    </p>
                </div>

                <div class="header-badge">
                    <span class="status-dot"></span>
                    Sistem Aktif
                </div>
            </div>

            <!-- STATISTICS -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon waiting">⏳</div>

                    <div class="stat-content">
                        <span>Pengajuan Menunggu</span>
                        <strong>{{ stats.pengajuanMenunggu }}</strong>
                        <small>Perlu diproses</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon borrowed">▣</div>

                    <div class="stat-content">
                        <span>Sedang Dipinjam</span>
                        <strong>{{ stats.sedangDipinjam }}</strong>
                        <small>Alat sedang digunakan</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon returned">↩</div>

                    <div class="stat-content">
                        <span>Pengembalian Hari Ini</span>
                        <strong>{{ stats.pengembalianHariIni }}</strong>
                        <small>Pengembalian selesai</small>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTION -->
            <div class="section-title">
                <div>
                    <h2>Aksi Cepat</h2>
                    <p>Kelola aktivitas utama petugas.</p>
                </div>
            </div>

            <div class="quick-grid">
                <Link href="/petugas/peminjaman" class="quick-card">
                    <div class="quick-icon">▣</div>

                    <div>
                        <strong>Persetujuan Peminjaman</strong>
                        <p>Periksa dan proses pengajuan peminjaman.</p>
                    </div>

                    <span class="arrow">→</span>
                </Link>

                <Link href="/petugas/pengembalian" class="quick-card">
                    <div class="quick-icon">↩</div>

                    <div>
                        <strong>Kelola Pengembalian</strong>
                        <p>Monitor alat yang dikembalikan oleh peminjam.</p>
                    </div>

                    <span class="arrow">→</span>
                </Link>

                <Link href="/petugas/laporan" class="quick-card">
                    <div class="quick-icon">▤</div>

                    <div>
                        <strong>Cetak Laporan</strong>
                        <p>Lihat dan cetak laporan transaksi.</p>
                    </div>

                    <span class="arrow">→</span>
                </Link>
            </div>

            <!-- ACTIVITY -->
            <div class="activity-section">
                <div class="section-title">
                    <div>
                        <h2>Aktivitas Peminjaman Terbaru</h2>
                        <p>Data transaksi terbaru dalam sistem.</p>
                    </div>

                    <Link href="/petugas/peminjaman" class="view-all">
                        Lihat Semua
                    </Link>
                </div>

                <div class="activity-card">
                    <div
                        v-if="aktivitasTerbaru.length"
                        v-for="item in aktivitasTerbaru"
                        :key="item.id_peminjaman"
                        class="activity-row"
                    >
                        <div class="activity-avatar">
                            {{
                                item.user?.nama?.charAt(0)?.toUpperCase() ?? "P"
                            }}
                        </div>

                        <div class="activity-info">
                            <strong>
                                {{ item.user?.nama ?? "Peminjam" }}
                            </strong>

                            <span>
                                Mengajukan peminjaman
                                {{ item.alat?.nama_alat ?? "alat" }}
                            </span>
                        </div>

                        <div class="activity-status">
                            <span
                                class="status"
                                :class="'status-' + item.status"
                            >
                                {{ item.status }}
                            </span>
                        </div>
                    </div>

                    <div v-else class="empty-state">
                        <div class="empty-icon">▤</div>

                        <strong>Belum ada aktivitas</strong>

                        <p>Belum terdapat transaksi peminjaman terbaru.</p>
                    </div>
                </div>
            </div>
        </div>
    </PetugasLayout>
</template>

<style scoped>
.dashboard {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
}

.eyebrow {
    margin: 0 0 6px;
    color: #be185d;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.page-header h1 {
    margin: 0;
    color: #831843;
    font-size: 30px;
    font-weight: 800;
}

.subtitle {
    margin: 7px 0 0;
    color: #9f7890;
    font-size: 14px;
}

.header-badge {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border-radius: 30px;
    background: white;
    color: #9d174d;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 5px 20px rgba(157, 23, 77, 0.07);
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 32px;
}

.stat-card {
    background: white;
    border-radius: 18px;
    padding: 22px;
    display: flex;
    align-items: center;
    gap: 16px;
    border: 1px solid #fce7f3;
    box-shadow: 0 8px 25px rgba(157, 23, 77, 0.06);
}

.stat-icon {
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    font-weight: 700;
}

.stat-icon.waiting {
    background: #fce7f3;
    color: #be185d;
}

.stat-icon.borrowed {
    background: #fdf2f8;
    color: #9d174d;
}

.stat-icon.returned {
    background: #fce7f3;
    color: #831843;
}

.stat-content {
    display: flex;
    flex-direction: column;
}

.stat-content span {
    color: #8f6b80;
    font-size: 12px;
}

.stat-content strong {
    margin-top: 3px;
    color: #831843;
    font-size: 27px;
    font-weight: 800;
}

.stat-content small {
    margin-top: 2px;
    color: #b58fa4;
    font-size: 10px;
}

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}

.section-title h2 {
    margin: 0;
    color: #831843;
    font-size: 18px;
    font-weight: 800;
}

.section-title p {
    margin: 4px 0 0;
    color: #a47e91;
    font-size: 12px;
}

.quick-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 32px;
}

.quick-card {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 18px;
    background: white;
    border: 1px solid #fce7f3;
    border-radius: 16px;
    text-decoration: none;
    box-shadow: 0 7px 22px rgba(157, 23, 77, 0.05);
    transition: 0.2s ease;
}

.quick-card:hover {
    transform: translateY(-2px);
    border-color: #f9a8d4;
    box-shadow: 0 12px 28px rgba(157, 23, 77, 0.09);
}

.quick-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #fce7f3;
    color: #be185d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.quick-card strong {
    display: block;
    color: #831843;
    font-size: 13px;
}

.quick-card p {
    margin: 4px 0 0;
    color: #a47e91;
    font-size: 11px;
    line-height: 1.5;
}

.arrow {
    margin-left: auto;
    color: #be185d;
    font-size: 18px;
}

.activity-section {
    margin-top: 5px;
}

.view-all {
    color: #be185d;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.view-all:hover {
    text-decoration: underline;
}

.activity-card {
    background: white;
    border-radius: 18px;
    border: 1px solid #fce7f3;
    box-shadow: 0 8px 25px rgba(157, 23, 77, 0.05);
    overflow: hidden;
}

.activity-row {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px 20px;
    border-bottom: 1px solid #fdf2f8;
}

.activity-row:last-child {
    border-bottom: 0;
}

.activity-avatar {
    width: 39px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #fce7f3;
    color: #9d174d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 800;
}

.activity-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
    flex: 1;
}

.activity-info strong {
    color: #831843;
    font-size: 13px;
}

.activity-info span {
    margin-top: 3px;
    color: #a47e91;
    font-size: 11px;
}

.status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    text-transform: capitalize;
}

.status-menunggu {
    background: #fef3c7;
    color: #92400e;
}

.status-disetujui {
    background: #fce7f3;
    color: #9d174d;
}

.status-dipinjam {
    background: #fdf2f8;
    color: #831843;
}

.status-selesai {
    background: #dcfce7;
    color: #166534;
}

.status-ditolak {
    background: #fee2e2;
    color: #991b1b;
}

.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-icon {
    width: 50px;
    height: 50px;
    margin: 0 auto 12px;
    border-radius: 14px;
    background: #fce7f3;
    color: #be185d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.empty-state strong {
    color: #831843;
    font-size: 14px;
}

.empty-state p {
    margin: 5px 0 0;
    color: #a47e91;
    font-size: 12px;
}

@media (max-width: 1100px) {
    .stats-grid,
    .quick-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {
    .page-header {
        flex-direction: column;
    }

    .page-header h1 {
        font-size: 25px;
    }
}
</style>
