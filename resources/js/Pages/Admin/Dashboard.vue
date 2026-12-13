<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";

defineProps({
    stats: {
        type: Object,
        default: () => ({
            totalUser: 0,
            totalAlat: 0,
            totalKategori: 0,
            peminjamanAktif: 0,
        }),
    },

    aktivitasTerbaru: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <AdminLayout>
        <!-- =========================================
             WELCOME
        ========================================== -->

        <div class="welcome-section">
            <div class="welcome-content">
                <p class="welcome-label">OVERVIEW</p>

                <h1>Selamat Datang, Administrator</h1>

                <p class="welcome-description">
                    Kelola sistem peminjaman alat melalui panel administrasi.
                </p>
            </div>
        </div>

        <!-- =========================================
             STATISTICS
        ========================================== -->

        <div class="stats-grid">
            <!-- TOTAL USER -->
            <div class="stat-card">
                <div class="stat-icon maroon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path
                            d="M16 21V19C16 16.79 14.21 15 12 15H6C3.79 15 2 16.79 2 19V21"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <circle
                            cx="9"
                            cy="7"
                            r="4"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M22 21V19C22 17.18 20.78 15.65 19.1 15.18"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <path
                            d="M16.9 3.18C18.58 3.65 19.8 5.18 19.8 7C19.8 8.82 18.58 10.35 16.9 10.82"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="stat-content">
                    <span> Total User </span>

                    <strong>
                        {{ stats.totalUser }}
                    </strong>

                    <small> Pengguna terdaftar </small>
                </div>
            </div>

            <!-- TOTAL KATEGORI -->
            <div class="stat-card">
                <div class="stat-icon brown">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path
                            d="M4 6.5C4 5.67 4.67 5 5.5 5H10L12 7H18.5C19.33 7 20 7.67 20 8.5V17.5C20 18.33 19.33 19 18.5 19H5.5C4.67 19 4 18.33 4 17.5V6.5Z"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="stat-content">
                    <span> Total Kategori </span>

                    <strong>
                        {{ stats.totalKategori }}
                    </strong>

                    <small> Kategori alat </small>
                </div>
            </div>

            <!-- TOTAL ALAT -->
            <div class="stat-card">
                <div class="stat-icon rose">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path
                            d="M13.5 3.5C14.33 2.67 15.67 2.67 16.5 3.5L20.5 7.5C21.33 8.33 21.33 9.67 20.5 10.5L17.5 13.5L10.5 6.5L13.5 3.5Z"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M3 21L9.5 14.5"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <path
                            d="M8.5 9.5L3.5 14.5C2.67 15.33 2.67 16.67 3.5 17.5L6.5 20.5C7.33 21.33 8.67 21.33 9.5 20.5L14.5 15.5"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div class="stat-content">
                    <span> Total Alat </span>

                    <strong>
                        {{ stats.totalAlat }}
                    </strong>

                    <small> Alat terdaftar </small>
                </div>
            </div>

            <!-- PEMINJAMAN AKTIF -->
            <div class="stat-card">
                <div class="stat-icon dark">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect
                            x="4"
                            y="3"
                            width="16"
                            height="18"
                            rx="2"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M8 7H16"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <path
                            d="M8 11H16"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <path
                            d="M8 15H13"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="stat-content">
                    <span> Peminjaman Aktif </span>

                    <strong>
                        {{ stats.peminjamanAktif }}
                    </strong>

                    <small> Transaksi berjalan </small>
                </div>
            </div>
        </div>

        <!-- =========================================
             CONTENT GRID
        ========================================== -->

        <div class="content-grid">
            <!-- =====================================
                 QUICK ACCESS
            ====================================== -->

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Akses Cepat</h3>

                        <p>Kelola data utama sistem</p>
                    </div>
                </div>

                <div class="quick-grid">
                    <!-- USER -->
                    <a href="/admin/users" class="quick-item">
                        <div class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle
                                    cx="9"
                                    cy="7"
                                    r="4"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />

                                <path
                                    d="M2 21C2 17.69 5.13 15 9 15C12.87 15 16 17.69 16 21"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong> Kelola User </strong>

                            <span> Data pengguna </span>
                        </div>
                    </a>

                    <!-- KATEGORI -->
                    <a href="/admin/kategori" class="quick-item">
                        <div class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M4 6.5C4 5.67 4.67 5 5.5 5H10L12 7H18.5C19.33 7 20 7.67 20 8.5V17.5C20 18.33 19.33 19 18.5 19H5.5C4.67 19 4 18.33 4 17.5V6.5Z"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong> Kategori Alat </strong>

                            <span> Kelola kategori </span>
                        </div>
                    </a>

                    <!-- ALAT -->
                    <a href="/admin/alat" class="quick-item">
                        <div class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M13.5 3.5C14.33 2.67 15.67 2.67 16.5 3.5L20.5 7.5C21.33 8.33 21.33 9.67 20.5 10.5L17.5 13.5L10.5 6.5L13.5 3.5Z"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linejoin="round"
                                />

                                <path
                                    d="M3 21L9.5 14.5"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong> Kelola Alat </strong>

                            <span> Inventaris alat </span>
                        </div>
                    </a>

                    <!-- PEMINJAMAN -->
                    <a href="/admin/peminjaman" class="quick-item">
                        <div class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect
                                    x="4"
                                    y="3"
                                    width="16"
                                    height="18"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />

                                <path
                                    d="M8 8H16"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />

                                <path
                                    d="M8 12H16"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />

                                <path
                                    d="M8 16H12"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong> Peminjaman </strong>

                            <span> Kelola transaksi </span>
                        </div>
                    </a>

                    <!-- PENGEMBALIAN -->
                    <a href="/admin/pengembalian" class="quick-item">
                        <div class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M9 7L5 11L9 15"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />

                                <path
                                    d="M5 11H15C17.76 11 20 13.24 20 16V17"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong> Pengembalian </strong>

                            <span> Monitor pengembalian </span>
                        </div>
                    </a>

                    <!-- LOG -->
                    <a href="/admin/log-aktivitas" class="quick-item">
                        <div class="quick-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />

                                <path
                                    d="M12 7V12L15 14"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <strong> Log Aktivitas </strong>

                            <span> Riwayat aktivitas </span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- =====================================
                 AKTIVITAS TERBARU
            ====================================== -->

            <div class="panel activity-panel">
                <div class="panel-header">
                    <div>
                        <h3>Aktivitas Terbaru</h3>

                        <p>Aktivitas terakhir pengguna</p>
                    </div>

                    <a href="/admin/log-aktivitas" class="view-all">
                        Lihat semua
                    </a>
                </div>

                <!-- ADA DATA -->
                <div v-if="aktivitasTerbaru.length" class="activity-list">
                    <div
                        v-for="item in aktivitasTerbaru"
                        :key="item.id_log"
                        class="activity-item"
                    >
                        <div class="activity-dot"></div>

                        <div class="activity-info">
                            <strong>
                                {{ item.user?.nama || "User" }}
                            </strong>

                            <span>
                                {{ item.aktivitas }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- BELUM ADA DATA -->
                <div v-else class="empty-activity">
                    <div class="empty-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                                stroke="currentColor"
                                stroke-width="1.7"
                            />

                            <path
                                d="M12 7V12L15 14"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>
                    </div>

                    <p>Belum ada aktivitas</p>

                    <span> Aktivitas sistem akan muncul di sini. </span>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
/* =========================================
   GENERAL
========================================= */

* {
    box-sizing: border-box;
}

/* =========================================
   WELCOME
========================================= */

.welcome-section {
    margin-bottom: 25px;
}

.welcome-label {
    color: #7b2738;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 1.7px;

    margin: 0 0 7px;
}

.welcome-section h1 {
    color: #3b0a16;

    font-size: 25px;

    font-weight: 750;

    letter-spacing: -0.7px;

    margin: 0;
}

.welcome-description {
    color: #806970;

    font-size: 13px;

    margin: 7px 0 0;
}

/* =========================================
   STATISTICS
========================================= */

.stats-grid {
    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 16px;

    margin-bottom: 22px;
}

.stat-card {
    background: #fff;

    border: 1px solid #eee4e6;

    border-radius: 14px;

    padding: 20px;

    display: flex;

    align-items: flex-start;

    gap: 15px;

    box-shadow: 0 5px 18px rgba(59, 10, 22, 0.035);

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-2px);

    box-shadow: 0 10px 25px rgba(59, 10, 22, 0.07);
}

/* STAT ICON */

.stat-icon {
    width: 45px;
    height: 45px;

    flex-shrink: 0;

    border-radius: 12px;

    display: flex;

    align-items: center;
    justify-content: center;
}

.stat-icon svg {
    width: 22px;
    height: 22px;
}

.stat-icon.maroon {
    background: #f4e5e8;

    color: #69172a;
}

.stat-icon.brown {
    background: #f3e9e5;

    color: #754034;
}

.stat-icon.rose {
    background: #f7e7eb;

    color: #8d2940;
}

.stat-icon.dark {
    background: #ece4e6;

    color: #4a101d;
}

/* STAT CONTENT */

.stat-content span {
    display: block;

    color: #7d6870;

    font-size: 11px;

    font-weight: 600;
}

.stat-content strong {
    display: block;

    color: #3b0a16;

    font-size: 25px;

    font-weight: 750;

    line-height: 1.2;

    margin-top: 5px;
}

.stat-content small {
    display: block;

    color: #a18f95;

    font-size: 9px;

    margin-top: 5px;
}

/* =========================================
   CONTENT GRID
========================================= */

.content-grid {
    display: grid;

    grid-template-columns: 1.25fr 0.75fr;

    gap: 20px;
}

/* =========================================
   PANEL
========================================= */

.panel {
    background: #fff;

    border: 1px solid #eee4e6;

    border-radius: 15px;

    box-shadow: 0 5px 18px rgba(59, 10, 22, 0.035);

    overflow: hidden;
}

.panel-header {
    padding: 20px 21px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border-bottom: 1px solid #f1eaeb;
}

.panel-header h3 {
    margin: 0;

    color: #3b0a16;

    font-size: 14px;

    font-weight: 750;
}

.panel-header p {
    margin: 4px 0 0;

    color: #98878c;

    font-size: 10px;
}

.view-all {
    color: #71182b;

    font-size: 10px;

    font-weight: 700;

    text-decoration: none;
}

.view-all:hover {
    text-decoration: underline;
}

/* =========================================
   QUICK ACCESS
========================================= */

.quick-grid {
    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 1px;

    background: #f1eaeb;
}

.quick-item {
    background: #fff;

    min-height: 105px;

    padding: 20px;

    display: flex;

    align-items: center;

    gap: 14px;

    text-decoration: none;

    transition: background 0.2s ease;
}

.quick-item:hover {
    background: #fbf6f7;
}

/* QUICK ICON */

.quick-icon {
    width: 42px;
    height: 42px;

    border-radius: 11px;

    background: #f5e7ea;

    color: #6f1728;

    display: flex;

    align-items: center;
    justify-content: center;

    flex-shrink: 0;
}

.quick-icon svg {
    width: 20px;
    height: 20px;
}

/* QUICK TEXT */

.quick-item strong {
    display: block;

    color: #4a121e;

    font-size: 12px;

    font-weight: 700;
}

.quick-item span {
    display: block;

    color: #9a878d;

    font-size: 10px;

    margin-top: 4px;
}

/* =========================================
   ACTIVITY
========================================= */

.activity-list {
    padding: 7px 21px;
}

.activity-item {
    min-height: 66px;

    display: flex;

    align-items: center;

    gap: 13px;

    border-bottom: 1px solid #f2eced;
}

.activity-item:last-child {
    border-bottom: none;
}

/* DOT */

.activity-dot {
    width: 8px;
    height: 8px;

    background: #761b2f;

    border-radius: 50%;

    flex-shrink: 0;

    box-shadow: 0 0 0 4px #f5e8eb;
}

/* ACTIVITY TEXT */

.activity-info strong {
    display: block;

    color: #4a121e;

    font-size: 11px;

    font-weight: 700;
}

.activity-info span {
    display: block;

    color: #9a878d;

    font-size: 10px;

    margin-top: 4px;
}

/* =========================================
   EMPTY ACTIVITY
========================================= */

.empty-activity {
    padding: 45px 20px;

    text-align: center;
}

.empty-icon {
    width: 45px;
    height: 45px;

    margin: 0 auto 12px;

    border-radius: 50%;

    background: #f5e9eb;

    color: #7a1b2e;

    display: flex;

    align-items: center;
    justify-content: center;
}

.empty-icon svg {
    width: 21px;
    height: 21px;
}

.empty-activity p {
    color: #5d4249;

    font-size: 12px;

    font-weight: 700;

    margin: 0;
}

.empty-activity span {
    display: block;

    color: #a18f95;

    font-size: 10px;

    margin-top: 5px;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 1100px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .quick-grid {
        grid-template-columns: 1fr;
    }

    .welcome-section h1 {
        font-size: 21px;
    }
}
</style>
