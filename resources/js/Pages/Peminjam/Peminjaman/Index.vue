<script setup>
import { Head, Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";
import PeminjamLayout from "@/Layouts/PeminjamLayout.vue";

const props = defineProps({
    peminjaman: {
        type: Object,
        default: () => ({
            data: [],
            links: [],
            current_page: 1,
            last_page: 1,
            per_page: 10,
            total: 0,
        }),
    },
});

const page = usePage();

const flashSuccess = computed(() => page.props.flash?.success);

const daftarPeminjaman = computed(() => {
    return Array.isArray(props.peminjaman?.data) ? props.peminjaman.data : [];
});

const statusConfig = {
    menunggu: {
        label: "Menunggu",
        class: "waiting",
    },
    disetujui: {
        label: "Disetujui",
        class: "approved",
    },
    ditolak: {
        label: "Ditolak",
        class: "rejected",
    },
    dipinjam: {
        label: "Sedang Dipinjam",
        class: "borrowed",
    },
    selesai: {
        label: "Selesai",
        class: "completed",
    },
};

function statusInfo(status) {
    return (
        statusConfig[status] || {
            label: status || "Tidak diketahui",
            class: "waiting",
        }
    );
}

// Format tanggal dengan aman
function formatTanggal(tanggal) {
    if (tanggal === null || tanggal === undefined || tanggal === "") {
        return "-";
    }

    try {
        // Mengambil bagian tanggal saja agar tidak bergeser karena zona waktu.
        const nilaiTanggal = String(tanggal).trim().slice(0, 10);

        // Memastikan format tanggal YYYY-MM-DD.
        const cocok = nilaiTanggal.match(/^(\d{4})-(\d{2})-(\d{2})$/);

        if (!cocok) {
            return "-";
        }

        const tahun = Number(cocok[1]);
        const bulan = Number(cocok[2]);
        const hari = Number(cocok[3]);

        const date = new Date(tahun, bulan - 1, hari);

        // Memastikan tanggal benar-benar valid.
        if (
            date.getFullYear() !== tahun ||
            date.getMonth() !== bulan - 1 ||
            date.getDate() !== hari
        ) {
            return "-";
        }

        return new Intl.DateTimeFormat("id-ID", {
            day: "2-digit",
            month: "long",
            year: "numeric",
        }).format(date);
    } catch (error) {
        console.error("Gagal memformat tanggal:", tanggal, error);
        return "-";
    }
}

const totalPeminjaman = computed(() => {
    return props.peminjaman?.total ?? daftarPeminjaman.value.length;
});

const nomorAwal = computed(() => {
    const halaman = Number(props.peminjaman?.current_page) || 1;
    const perHalaman = Number(props.peminjaman?.per_page) || 10;

    return (halaman - 1) * perHalaman;
});
</script>

<template>
    <Head title="Riwayat Peminjaman" />

    <PeminjamLayout>
        <div class="page-container">
            <!-- Header halaman -->
            <div class="page-heading">
                <div>
                    <span class="eyebrow">AKTIVITAS PEMINJAMAN</span>
                    <h1>Riwayat Peminjaman</h1>
                    <p>
                        Pantau seluruh pengajuan dan status peminjaman alatmu.
                    </p>
                </div>

                <Link href="/peminjam/peminjaman/create" class="add-button">
                    <span>＋</span>
                    Ajukan Peminjaman
                </Link>
            </div>

            <!-- Notifikasi -->
            <div v-if="flashSuccess" class="success-alert">
                <span class="success-icon">✓</span>
                <span>{{ flashSuccess }}</span>
            </div>

            <!-- Ringkasan -->
            <div class="summary-card">
                <div class="summary-icon">▤</div>

                <div>
                    <span>Total Riwayat Peminjaman</span>
                    <h2>
                        {{ totalPeminjaman }}
                        <small>Pengajuan</small>
                    </h2>
                    <p>Seluruh pengajuan yang pernah kamu buat.</p>
                </div>
            </div>

            <!-- Tabel riwayat -->
            <div class="history-card">
                <div class="history-heading">
                    <div>
                        <h2>Daftar Peminjaman</h2>
                        <p>Informasi lengkap pengajuan peminjaman alat.</p>
                    </div>

                    <span class="total-label">
                        {{ totalPeminjaman }} Data
                    </span>
                </div>

                <div v-if="daftarPeminjaman.length > 0" class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>INFORMASI ALAT</th>
                                <th>TANGGAL PINJAM</th>
                                <th>RENCANA KEMBALI</th>
                                <th>JUMLAH</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(item, index) in daftarPeminjaman"
                                :key="item.id_peminjaman ?? index"
                            >
                                <td class="number">
                                    {{ nomorAwal + index + 1 }}
                                </td>

                                <td>
                                    <div class="tool-info">
                                        <div class="tool-icon">▣</div>

                                        <div>
                                            <strong>
                                                {{
                                                    item.alat?.nama_alat ??
                                                    "Alat tidak ditemukan"
                                                }}
                                            </strong>

                                            <small>
                                                {{
                                                    item.alat?.kode_alat ?? "-"
                                                }}
                                            </small>
                                        </div>
                                    </div>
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
                                    <strong>
                                        {{ item.jumlah ?? 0 }} unit
                                    </strong>
                                </td>

                                <td>
                                    <span
                                        class="status-badge"
                                        :class="statusInfo(item.status).class"
                                    >
                                        {{ statusInfo(item.status).label }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Kondisi kosong -->
                <div v-else class="empty-state">
                    <div class="empty-icon">▤</div>

                    <h3>Belum Ada Riwayat Peminjaman</h3>

                    <p>
                        Kamu belum pernah mengajukan peminjaman alat. Mulai
                        ajukan peminjaman melalui katalog alat.
                    </p>

                    <Link href="/peminjam/alat" class="empty-button">
                        Lihat Katalog Alat
                    </Link>
                </div>

                <!-- Pagination -->
                <div
                    v-if="peminjaman.links && peminjaman.last_page > 1"
                    class="pagination"
                >
                    <Link
                        v-for="(link, index) in peminjaman.links"
                        :key="index"
                        :href="link.url || '#'"
                        class="page-link"
                        :class="{
                            active: link.active,
                            disabled: !link.url,
                        }"
                        v-html="link.label"
                        preserve-scroll
                    />
                </div>
            </div>
        </div>
    </PeminjamLayout>
</template>

<style scoped>
.page-container {
    padding: 30px;
    color: #172b4d;
    font-family: "DM Sans", sans-serif;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 25px;
}

.eyebrow {
    color: #4776b8;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.page-heading h1 {
    margin-top: 7px;
    font-size: 27px;
    font-weight: 800;
}

.page-heading p {
    margin-top: 6px;
    color: #8491a5;
    font-size: 13px;
}

.add-button,
.empty-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 17px;
    border-radius: 9px;
    background: #315b91;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: 0.2s;
}

.add-button:hover,
.empty-button:hover {
    background: #244774;
    transform: translateY(-1px);
}

.success-alert {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 14px 17px;
    margin-bottom: 20px;
    border: 1px solid #ccebd9;
    border-radius: 10px;
    background: #effaf3;
    color: #24784e;
    font-size: 13px;
    font-weight: 600;
}

.success-icon {
    font-size: 19px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 22px;
    margin-bottom: 24px;
    border: 1px solid #e8eef7;
    border-radius: 14px;
    background: white;
}

.summary-icon {
    display: grid;
    place-items: center;
    width: 50px;
    height: 50px;
    border-radius: 13px;
    background: #edf3fc;
    color: #315b91;
    font-size: 23px;
}

.summary-card span {
    color: #8491a5;
    font-size: 12px;
}

.summary-card h2 {
    margin-top: 4px;
    font-size: 21px;
    font-weight: 800;
}

.summary-card h2 small {
    font-size: 13px;
    font-weight: 600;
}

.summary-card p {
    margin-top: 3px;
    color: #8491a5;
    font-size: 11px;
}

.history-card {
    overflow: hidden;
    border: 1px solid #e8eef5;
    border-radius: 14px;
    background: white;
}

.history-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 22px;
}

.history-heading h2 {
    font-size: 16px;
    font-weight: 800;
}

.history-heading p {
    margin-top: 5px;
    color: #8491a5;
    font-size: 12px;
}

.total-label {
    padding: 7px 11px;
    border-radius: 7px;
    background: #edf3fc;
    color: #315b91;
    font-size: 11px;
    font-weight: 700;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
}

thead {
    background: #f7f9fc;
}

th {
    padding: 14px 17px;
    color: #8290a5;
    font-size: 10px;
    font-weight: 800;
    text-align: left;
    letter-spacing: 0.5px;
}

td {
    padding: 16px 17px;
    border-top: 1px solid #edf0f5;
    color: #526178;
    font-size: 12px;
}

tbody tr {
    transition: background 0.2s;
}

tbody tr:hover {
    background: #fafcff;
}

.number {
    color: #8491a5;
}

.tool-info {
    display: flex;
    align-items: center;
    gap: 11px;
}

.tool-icon {
    display: grid;
    place-items: center;
    width: 37px;
    height: 37px;
    border-radius: 9px;
    background: #edf3fc;
    color: #315b91;
    font-size: 17px;
}

.tool-info strong,
.tool-info small {
    display: block;
}

.tool-info strong {
    color: #263750;
    font-size: 12px;
}

.tool-info small {
    margin-top: 4px;
    color: #98a3b3;
    font-size: 10px;
}

.status-badge {
    display: inline-block;
    padding: 7px 10px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 800;
}

.waiting {
    background: #fff5df;
    color: #a87516;
}

.approved {
    background: #eaf2ff;
    color: #3868ad;
}

.rejected {
    background: #fff0f0;
    color: #c34d4d;
}

.borrowed {
    background: #f0eefe;
    color: #7057bd;
}

.completed {
    background: #e8f7ef;
    color: #27815c;
}

.empty-state {
    padding: 65px 20px;
    text-align: center;
}

.empty-icon {
    display: grid;
    place-items: center;
    width: 65px;
    height: 65px;
    margin: 0 auto 18px;
    border-radius: 18px;
    background: #edf3fc;
    color: #315b91;
    font-size: 29px;
}

.empty-state h3 {
    font-size: 16px;
    font-weight: 800;
}

.empty-state p {
    max-width: 380px;
    margin: 9px auto 20px;
    color: #8491a5;
    font-size: 12px;
    line-height: 1.7;
}

.pagination {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 6px;
    padding: 18px 22px;
    border-top: 1px solid #edf0f5;
}

.page-link {
    min-width: 34px;
    padding: 9px;
    border-radius: 7px;
    background: #f4f6fa;
    color: #53647d;
    text-align: center;
    text-decoration: none;
    font-size: 11px;
}

.page-link.active {
    background: #315b91;
    color: white;
}

.page-link.disabled {
    opacity: 0.4;
    pointer-events: none;
}

@media (max-width: 700px) {
    .page-container {
        padding: 18px;
    }

    .page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .history-heading {
        padding: 17px;
    }
}
</style>
