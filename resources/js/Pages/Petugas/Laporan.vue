<script setup>
import PetugasLayout from "@/Layouts/PetugasLayout.vue";
import { Head } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const props = defineProps({
    peminjaman: {
        type: Array,
        default: () => [],
    },

    stats: {
        type: Object,
        default: () => ({
            totalPeminjaman: 0,
            totalDisetujui: 0,
            totalDipinjam: 0,
            totalSelesai: 0,
            totalDitolak: 0,
            totalDenda: 0,
        }),
    },
});

const search = ref("");
const statusFilter = ref("semua");

const formatTanggal = (tanggal) => {
    if (!tanggal) return "-";

    return new Date(tanggal).toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
};

const formatRupiah = (nominal) => {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
    }).format(nominal || 0);
};

const statusLabel = (status) => {
    const labels = {
        menunggu: "Menunggu",
        disetujui: "Disetujui",
        ditolak: "Ditolak",
        dipinjam: "Dipinjam",
        selesai: "Selesai",
    };

    return labels[status] || status;
};

const filteredData = computed(() => {
    return props.peminjaman.filter((item) => {
        const keyword = search.value.toLowerCase();

        const matchesSearch =
            !keyword ||
            item.user?.nama?.toLowerCase().includes(keyword) ||
            item.user?.username?.toLowerCase().includes(keyword) ||
            item.alat?.nama_alat?.toLowerCase().includes(keyword) ||
            item.alat?.kode_alat?.toLowerCase().includes(keyword);

        const matchesStatus =
            statusFilter.value === "semua" ||
            item.status === statusFilter.value;

        return matchesSearch && matchesStatus;
    });
});

const cetakLaporan = () => {
    window.print();
};
</script>

<template>
    <Head title="Laporan" />

    <PetugasLayout>
        <div class="page">
            <!-- HEADER -->
            <div class="page-header no-print">
                <div>
                    <p class="eyebrow">PETUGAS</p>

                    <h1>Laporan Peminjaman</h1>

                    <p class="subtitle">
                        Rekap data peminjaman dan pengembalian alat.
                    </p>
                </div>

                <button
                    type="button"
                    class="print-button"
                    @click="cetakLaporan"
                >
                    Cetak Laporan
                </button>
            </div>

            <!-- JUDUL CETAK -->
            <div class="print-title">
                <h1>LAPORAN PEMINJAMAN ALAT</h1>

                <p>Sistem Informasi Peminjaman Alat</p>

                <p>
                    Tanggal Cetak:
                    {{ new Date().toLocaleDateString("id-ID") }}
                </p>
            </div>

            <!-- STATISTIK -->
            <div class="stats-grid no-print">
                <div class="stat-card">
                    <div class="stat-icon pink">P</div>

                    <div>
                        <span>Total Peminjaman</span>

                        <strong>
                            {{ stats.totalPeminjaman }}
                        </strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">S</div>

                    <div>
                        <span>Disetujui</span>

                        <strong>
                            {{ stats.totalDisetujui }}
                        </strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">D</div>

                    <div>
                        <span>Sedang Dipinjam</span>

                        <strong>
                            {{ stats.totalDipinjam }}
                        </strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">S</div>

                    <div>
                        <span>Selesai</span>

                        <strong>
                            {{ stats.totalSelesai }}
                        </strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">T</div>

                    <div>
                        <span>Ditolak</span>

                        <strong>
                            {{ stats.totalDitolak }}
                        </strong>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon dark">Rp</div>

                    <div>
                        <span>Total Denda</span>

                        <strong>
                            {{ formatRupiah(stats.totalDenda) }}
                        </strong>
                    </div>
                </div>
            </div>

            <!-- FILTER -->
            <div class="filter-card no-print">
                <div class="search-box">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari peminjam atau alat..."
                    />
                </div>

                <select v-model="statusFilter">
                    <option value="semua">Semua Status</option>

                    <option value="menunggu">Menunggu</option>

                    <option value="disetujui">Disetujui</option>

                    <option value="dipinjam">Dipinjam</option>

                    <option value="selesai">Selesai</option>

                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <!-- TABLE -->
            <section class="report-card">
                <div class="report-header no-print">
                    <div>
                        <h2>Data Peminjaman</h2>

                        <p>Menampilkan {{ filteredData.length }} data.</p>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tgl Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th>Denda</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(item, index) in filteredData"
                                :key="item.id_peminjaman"
                            >
                                <td>
                                    {{ index + 1 }}
                                </td>

                                <td>
                                    <strong>
                                        {{ item.user?.nama || "-" }}
                                    </strong>

                                    <small>
                                        @{{ item.user?.username || "-" }}
                                    </small>
                                </td>

                                <td>
                                    <strong>
                                        {{ item.alat?.nama_alat || "-" }}
                                    </strong>

                                    <small>
                                        {{ item.alat?.kode_alat || "-" }}
                                    </small>
                                </td>

                                <td>
                                    {{ item.jumlah }}
                                </td>

                                <td>
                                    {{ formatTanggal(item.tanggal_pinjam) }}
                                </td>

                                <td>
                                    {{
                                        formatTanggal(
                                            item.tanggal_rencana_kembali,
                                        )
                                    }}
                                </td>

                                <td>
                                    {{
                                        formatTanggal(
                                            item.pengembalian?.tanggal_kembali,
                                        )
                                    }}
                                </td>

                                <td>
                                    <span class="status" :class="item.status">
                                        {{ statusLabel(item.status) }}
                                    </span>
                                </td>

                                <td>
                                    {{
                                        formatRupiah(
                                            item.pengembalian?.denda || 0,
                                        )
                                    }}
                                </td>
                            </tr>

                            <tr v-if="filteredData.length === 0">
                                <td colspan="9" class="empty">
                                    Tidak ada data laporan.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- FOOTER CETAK -->
            <div class="print-footer">
                <div>
                    <p>Petugas</p>
                    <br />
                    <br />
                    <strong> ______________________ </strong>
                </div>
            </div>
        </div>
    </PetugasLayout>
</template>

<style scoped>
.page {
    max-width: 1450px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 25px;
}

.eyebrow {
    margin: 0 0 6px;
    color: #db2777;
    font-size: 12px;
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
    margin-top: 7px;
    color: #9d174d;
}

.print-button {
    border: none;
    border-radius: 11px;
    background: #db2777;
    color: white;
    padding: 12px 18px;
    cursor: pointer;
    font-weight: 700;
}

.print-button:hover {
    background: #be185d;
}

.print-title {
    display: none;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 14px;
    margin-bottom: 22px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px;
    background: white;
    border: 1px solid #fbcfe8;
    border-radius: 15px;
    box-shadow: 0 7px 20px rgba(190, 24, 93, 0.06);
}

.stat-icon {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 11px;
    font-size: 12px;
    font-weight: 800;
}

.stat-icon.pink {
    background: #fce7f3;
    color: #db2777;
}

.stat-icon.purple {
    background: #f3e8ff;
    color: #9333ea;
}

.stat-icon.orange {
    background: #ffedd5;
    color: #ea580c;
}

.stat-icon.green {
    background: #dcfce7;
    color: #16a34a;
}

.stat-icon.red {
    background: #ffe4e6;
    color: #e11d48;
}

.stat-icon.dark {
    background: #fce7f3;
    color: #9d174d;
}

.stat-card span {
    display: block;
    color: #9d174d;
    font-size: 11px;
}

.stat-card strong {
    display: block;
    margin-top: 3px;
    color: #831843;
    font-size: 18px;
}

.filter-card {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
}

.search-box {
    flex: 1;
}

.filter-card input,
.filter-card select {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #f9a8d4;
    border-radius: 10px;
    padding: 11px 13px;
    outline: none;
    background: white;
    color: #4a044e;
}

.filter-card select {
    width: 180px;
}

.filter-card input:focus,
.filter-card select:focus {
    border-color: #db2777;
    box-shadow: 0 0 0 3px #fce7f3;
}

.report-card {
    background: white;
    border: 1px solid #fbcfe8;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(190, 24, 93, 0.07);
}

.report-header {
    padding: 22px 25px;
    border-bottom: 1px solid #fce7f3;
}

.report-header h2 {
    margin: 0;
    color: #831843;
    font-size: 19px;
}

.report-header p {
    margin: 5px 0 0;
    color: #9d174d;
    font-size: 13px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    padding: 14px 13px;
    background: #fff7fb;
    color: #9d174d;
    text-align: left;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

td {
    padding: 14px 13px;
    border-top: 1px solid #fce7f3;
    color: #4a044e;
    font-size: 13px;
}

td strong {
    display: block;
    color: #831843;
}

td small {
    display: block;
    margin-top: 3px;
    color: #be185d;
    font-size: 11px;
}

.status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
}

.status.menunggu {
    background: #fef3c7;
    color: #92400e;
}

.status.disetujui {
    background: #ede9fe;
    color: #6d28d9;
}

.status.dipinjam {
    background: #ffedd5;
    color: #c2410c;
}

.status.selesai {
    background: #dcfce7;
    color: #15803d;
}

.status.ditolak {
    background: #ffe4e6;
    color: #be123c;
}

.empty {
    padding: 50px !important;
    text-align: center;
    color: #9d174d;
}

.print-footer {
    display: none;
}

@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 700px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 15px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .filter-card {
        flex-direction: column;
    }

    .filter-card select {
        width: 100%;
    }
}

@media print {
    @page {
        size: landscape;
        margin: 12mm;
    }

    body {
        background: white !important;
    }

    .no-print {
        display: none !important;
    }

    .print-title {
        display: block;
        text-align: center;
        margin-bottom: 25px;
    }

    .print-title h1 {
        margin: 0;
        font-size: 20px;
        color: #111;
    }

    .print-title p {
        margin: 4px 0;
        color: #333;
        font-size: 12px;
    }

    .report-card {
        border: none;
        box-shadow: none;
        border-radius: 0;
    }

    table {
        font-size: 10px;
    }

    th {
        background: #eee !important;
        color: #111 !important;
        padding: 8px;
    }

    td {
        color: #111 !important;
        padding: 8px;
        border-color: #ccc;
    }

    td strong,
    td small {
        color: #111 !important;
    }

    .status {
        background: transparent !important;
        color: #111 !important;
        padding: 0;
    }

    .print-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 40px;
        text-align: center;
        color: #111;
    }
}
</style>
