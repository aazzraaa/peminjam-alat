<script setup>
import { Head, Link } from "@inertiajs/vue3";
import PeminjamLayout from "@/Layouts/PeminjamLayout.vue";

defineProps({
    stats: {
        type: Object,
        default: () => ({
            menunggu: 0,
            dipinjam: 0,
            selesai: 0,
            ditolak: 0,
        }),
    },
    alatTersedia: {
        type: Number,
        default: 0,
    },
    aktivitasTerbaru: {
        type: Array,
        default: () => [],
    },
    namaUser: {
        type: String,
        default: "Peminjam",
    },
});

const formatTanggal = (tanggal) => {
    if (!tanggal) return "-";

    return new Date(tanggal).toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
};

const statusClass = (status) => {
    const value = String(status || "").toLowerCase();

    if (value === "menunggu") return "pending";
    if (value === "disetujui" || value === "dipinjam") return "approved";
    if (value === "selesai") return "completed";
    if (value === "ditolak") return "rejected";

    return "pending";
};

const statusLabel = (status) => {
    const labels = {
        menunggu: "Menunggu",
        disetujui: "Disetujui",
        dipinjam: "Sedang Dipinjam",
        selesai: "Selesai",
        ditolak: "Ditolak",
    };

    return labels[String(status || "").toLowerCase()] || status || "-";
};
</script>

<template>
    <Head title="Dashboard Peminjam" />

    <PeminjamLayout>
        <div class="dashboard">
            <div class="welcome">
                <div>
                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span>
                        DASHBOARD PEMINJAM
                    </div>

                    <h1>Halo, {{ namaUser }}! 👋</h1>

                    <p>
                        Selamat datang di portal peminjaman alat laboratorium.
                        Pantau pengajuan dan temukan alat yang kamu butuhkan.
                    </p>
                </div>

                <Link href="/peminjam/alat" class="primary-button">
                    <span>＋</span> Cari Alat
                </Link>
            </div>

            <div class="hero-card">
                <div class="hero-content">
                    <span class="hero-tag">LABORATORY EQUIPMENT</span>
                    <h2>Pinjam alat dengan<br />lebih mudah dan praktis.</h2>
                    <p>
                        Temukan peralatan laboratorium dan ajukan peminjaman
                        melalui satu portal.
                    </p>

                    <Link href="/peminjam/alat" class="hero-button">
                        Jelajahi Katalog <span>→</span>
                    </Link>
                </div>

                <div class="hero-decoration">
                    <div class="circle circle-one"></div>
                    <div class="circle circle-two"></div>
                    <div class="equipment-icon">⚙</div>
                    <div class="floating-card">
                        <span>STOK TERSEDIA</span>
                        <strong>{{ alatTersedia }}</strong>
                        <small>Jenis alat</small>
                    </div>
                </div>
            </div>

            <div class="section-heading">
                <div>
                    <h2>Ringkasan Peminjaman</h2>
                    <p>Pantau aktivitas peminjaman alat milikmu.</p>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon blue">◷</div>
                        <span class="stat-caption">PENGAJUAN</span>
                    </div>
                    <strong class="stat-number">{{ stats.menunggu }}</strong>
                    <span class="stat-name">Menunggu Persetujuan</span>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon orange">▣</div>
                        <span class="stat-caption">AKTIVITAS</span>
                    </div>
                    <strong class="stat-number">{{ stats.dipinjam }}</strong>
                    <span class="stat-name">Sedang Dipinjam</span>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon green">✓</div>
                        <span class="stat-caption">SELESAI</span>
                    </div>
                    <strong class="stat-number">{{ stats.selesai }}</strong>
                    <span class="stat-name">Peminjaman Selesai</span>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon red">×</div>
                        <span class="stat-caption">PENGAJUAN</span>
                    </div>
                    <strong class="stat-number">{{ stats.ditolak }}</strong>
                    <span class="stat-name">Pengajuan Ditolak</span>
                </div>
            </div>

            <div class="content-grid">
                <section class="activity-card">
                    <div class="card-heading">
                        <div>
                            <h2>Aktivitas Terbaru</h2>
                            <p>Riwayat pengajuan peminjamanmu.</p>
                        </div>

                        <Link href="/peminjam/peminjaman" class="text-link">
                            Lihat Semua →
                        </Link>
                    </div>

                    <div v-if="aktivitasTerbaru.length" class="activity-list">
                        <div
                            v-for="item in aktivitasTerbaru"
                            :key="item.id_peminjaman"
                            class="activity-item"
                        >
                            <div class="activity-icon">▦</div>

                            <div class="activity-info">
                                <strong>{{
                                    item.alat?.nama_alat ||
                                    "Alat tidak ditemukan"
                                }}</strong>
                                <span>
                                    {{ item.jumlah }} unit ·
                                    {{ formatTanggal(item.tanggal_pinjam) }}
                                </span>
                            </div>

                            <span
                                class="status-badge"
                                :class="statusClass(item.status)"
                            >
                                {{ statusLabel(item.status) }}
                            </span>
                        </div>
                    </div>

                    <div v-else class="empty-state">
                        <div class="empty-icon">▤</div>
                        <strong>Belum ada aktivitas peminjaman</strong>
                        <p>
                            Pengajuan peminjaman yang kamu lakukan akan muncul
                            di sini.
                        </p>
                        <Link href="/peminjam/alat" class="text-link">
                            Mulai cari alat →
                        </Link>
                    </div>
                </section>

                <section class="quick-card">
                    <div class="quick-heading">
                        <h2>Akses Cepat</h2>
                        <p>Menu yang bisa kamu gunakan.</p>
                    </div>

                    <Link href="/peminjam/alat" class="quick-item">
                        <div class="quick-icon blue">▦</div>
                        <div>
                            <strong>Katalog Alat</strong>
                            <span>Lihat alat yang tersedia</span>
                        </div>
                        <span class="quick-arrow">→</span>
                    </Link>

                    <Link href="/peminjam/peminjaman/create" class="quick-item">
                        <div class="quick-icon purple">＋</div>
                        <div>
                            <strong>Ajukan Peminjaman</strong>
                            <span>Buat pengajuan baru</span>
                        </div>
                        <span class="quick-arrow">→</span>
                    </Link>

                    <Link href="/peminjam/peminjaman" class="quick-item">
                        <div class="quick-icon green">◷</div>
                        <div>
                            <strong>Riwayat Peminjaman</strong>
                            <span>Periksa status pengajuan</span>
                        </div>
                        <span class="quick-arrow">→</span>
                    </Link>
                </section>
            </div>

            <footer class="dashboard-footer">
                © {{ new Date().getFullYear() }} LABTOOLS · Sistem Peminjaman
                Alat Laboratorium
            </footer>
        </div>
    </PeminjamLayout>
</template>

<style scoped>
.dashboard {
    max-width: 1500px;
    margin: auto;
    color: #172b4d;
}

.welcome {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.eyebrow {
    color: #3974c8;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.eyebrow-dot {
    width: 7px;
    height: 7px;
    background: #3974c8;
    border-radius: 50%;
}

.welcome h1 {
    font:
        800 27px "Plus Jakarta Sans",
        sans-serif;
    margin: 10px 0 7px;
    letter-spacing: -0.8px;
}

.welcome p,
.section-heading p,
.card-heading p,
.quick-heading p {
    color: #8996a9;
    font-size: 12px;
    line-height: 1.7;
    margin: 0;
}

.primary-button,
.hero-button {
    text-decoration: none;
    border-radius: 9px;
    padding: 12px 17px;
    background: #2457a7;
    color: white;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    transition: 0.2s;
}

.primary-button:hover,
.hero-button:hover {
    background: #174587;
    transform: translateY(-2px);
}

.primary-button span {
    font-size: 18px;
}

.hero-card {
    min-height: 225px;
    border-radius: 17px;
    background: linear-gradient(110deg, #163a70, #2865b5);
    padding: 30px 35px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    position: relative;
    margin-bottom: 30px;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 440px;
}

.hero-tag {
    font-size: 9px;
    letter-spacing: 1.5px;
    color: #b8d2f7;
    font-weight: 800;
}

.hero-content h2 {
    font:
        800 25px "Plus Jakarta Sans",
        sans-serif;
    line-height: 1.4;
    margin: 11px 0 7px;
}

.hero-content p {
    color: #d0e0f7;
    font-size: 11px;
    line-height: 1.7;
    max-width: 350px;
    margin: 0 0 17px;
}

.hero-button {
    background: white;
    color: #2457a7;
    padding: 10px 14px;
}

.hero-button:hover {
    background: #eaf2ff;
}

.hero-decoration {
    width: 290px;
    height: 200px;
    position: relative;
    display: grid;
    place-items: center;
}

.circle {
    position: absolute;
    border: 1px solid #ffffff25;
    border-radius: 50%;
}

.circle-one {
    width: 190px;
    height: 190px;
}

.circle-two {
    width: 145px;
    height: 145px;
}

.equipment-icon {
    width: 90px;
    height: 90px;
    display: grid;
    place-items: center;
    border-radius: 25px;
    background: #ffffff20;
    border: 1px solid #ffffff40;
    font-size: 50px;
    color: white;
    transform: rotate(-9deg);
}

.floating-card {
    position: absolute;
    right: 0;
    bottom: 1px;
    background: white;
    color: #172b4d;
    padding: 12px 17px;
    border-radius: 12px;
    box-shadow: 0 10px 25px #102b5025;
    min-width: 115px;
}

.floating-card span,
.floating-card small {
    display: block;
    color: #8b99ad;
    font-size: 8px;
    font-weight: 700;
}

.floating-card strong {
    display: block;
    font:
        800 23px "Plus Jakarta Sans",
        sans-serif;
    color: #2457a7;
    margin: 3px 0;
}

.section-heading {
    margin-bottom: 15px;
}

.section-heading h2,
.card-heading h2,
.quick-heading h2 {
    font:
        800 15px "Plus Jakarta Sans",
        sans-serif;
    margin: 0 0 5px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card,
.activity-card,
.quick-card {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 13px;
}

.stat-card {
    padding: 17px;
}

.stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.stat-icon,
.quick-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 19px;
    font-weight: 800;
}

.stat-caption {
    font-size: 8px;
    letter-spacing: 0.8px;
    color: #a0aabd;
    font-weight: 800;
}

.blue {
    background: #eaf2ff;
    color: #3974c8;
}

.orange {
    background: #fff2e3;
    color: #e69a37;
}

.green {
    background: #e7f8ef;
    color: #27a46b;
}

.red {
    background: #fff0f0;
    color: #df6262;
}

.purple {
    background: #f1edff;
    color: #8161ce;
}

.stat-number {
    display: block;
    font:
        800 26px "Plus Jakarta Sans",
        sans-serif;
    margin-bottom: 4px;
}

.stat-name {
    color: #8996a9;
    font-size: 10px;
}

.content-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.6fr) minmax(260px, 1fr);
    gap: 17px;
}

.activity-card,
.quick-card {
    padding: 20px;
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
}

.text-link {
    color: #3974c8;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
    white-space: nowrap;
}

.text-link:hover {
    text-decoration: underline;
}

.activity-list {
    display: grid;
}

.activity-item {
    min-height: 67px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-top: 1px solid #f0f2f6;
}

.activity-icon {
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    border-radius: 10px;
    display: grid;
    place-items: center;
    background: #edf4ff;
    color: #3974c8;
    font-size: 18px;
}

.activity-info {
    flex: 1;
    min-width: 0;
}

.activity-info strong,
.activity-info span {
    display: block;
}

.activity-info strong {
    font-size: 11px;
    margin-bottom: 5px;
}

.activity-info span {
    font-size: 9px;
    color: #96a1b2;
}

.status-badge {
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
    white-space: nowrap;
}

.pending {
    background: #fff5df;
    color: #c58b20;
}

.approved {
    background: #eaf2ff;
    color: #3974c8;
}

.completed {
    background: #e8f8ef;
    color: #259866;
}

.rejected {
    background: #fff0f0;
    color: #d45252;
}

.empty-state {
    min-height: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    border-top: 1px solid #f0f2f6;
    padding: 20px;
}

.empty-icon {
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    background: #edf4ff;
    color: #3974c8;
    border-radius: 13px;
    font-size: 22px;
    margin-bottom: 12px;
}

.empty-state strong {
    font-size: 12px;
}

.empty-state p {
    color: #97a3b5;
    font-size: 10px;
    line-height: 1.6;
}

.quick-heading {
    margin-bottom: 17px;
}

.quick-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 13px 0;
    border-top: 1px solid #f0f2f6;
    text-decoration: none;
    color: #172b4d;
}

.quick-icon {
    flex-shrink: 0;
}

.quick-item > div:nth-child(2) {
    flex: 1;
}

.quick-item strong,
.quick-item span {
    display: block;
}

.quick-item strong {
    font-size: 10px;
    margin-bottom: 5px;
}

.quick-item span {
    font-size: 9px;
    color: #98a3b4;
}

.quick-arrow {
    font-size: 16px !important;
    color: #3974c8 !important;
}

.dashboard-footer {
    color: #a2adbd;
    font-size: 9px;
    text-align: center;
    margin-top: 30px;
}

@media (max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .welcome {
        align-items: flex-start;
        flex-direction: column;
    }

    .welcome h1 {
        font-size: 22px;
    }

    .hero-card {
        padding: 24px;
    }

    .hero-decoration {
        display: none;
    }

    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 430px) {
    .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .stat-card {
        padding: 12px;
    }

    .stat-name {
        font-size: 9px;
    }

    .activity-card,
    .quick-card {
        padding: 14px;
    }
}
</style>
