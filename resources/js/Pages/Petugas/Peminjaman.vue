<script setup>
import PetugasLayout from "@/Layouts/PetugasLayout.vue";
import { Head, router } from "@inertiajs/vue3";
import { ref, computed } from "vue";

const props = defineProps({
    peminjaman: {
        type: Array,
        default: () => [],
    },
});

const search = ref("");
const filterStatus = ref("semua");
const processingId = ref(null);

const filteredPeminjaman = computed(() => {
    return props.peminjaman.filter((item) => {
        const keyword = search.value.toLowerCase();

        const cocokSearch =
            item.user?.nama?.toLowerCase().includes(keyword) ||
            item.alat?.nama_alat?.toLowerCase().includes(keyword) ||
            item.alat?.kode_alat?.toLowerCase().includes(keyword);

        const cocokStatus =
            filterStatus.value === "semua" ||
            item.status === filterStatus.value;

        return cocokSearch && cocokStatus;
    });
});

const approve = (id) => {
    if (processingId.value) return;

    processingId.value = id;

    router.put(
        route("petugas.peminjaman.approve", id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                processingId.value = null;
            },
        },
    );
};

const reject = (id) => {
    if (processingId.value) return;

    processingId.value = id;

    router.put(
        route("petugas.peminjaman.reject", id),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                processingId.value = null;
            },
        },
    );
};

const formatTanggal = (tanggal) => {
    if (!tanggal) return "-";

    return new Date(tanggal).toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
};

const statusLabel = (status) => {
    const labels = {
        menunggu: "Menunggu",
        disetujui: "Disetujui",
        ditolak: "Ditolak",
        dipinjam: "Dipinjam",
        selesai: "Selesai",
    };

    return labels[status] ?? status;
};
</script>

<template>
    <Head title="Persetujuan Peminjaman" />

    <PetugasLayout>
        <div class="page">
            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <p class="eyebrow">PETUGAS</p>

                    <h1>Persetujuan Peminjaman</h1>

                    <p>Periksa dan proses pengajuan peminjaman alat.</p>
                </div>

                <div class="total-card">
                    <span>Total Pengajuan</span>
                    <strong>{{ peminjaman.length }}</strong>
                </div>
            </div>

            <!-- FILTER -->
            <div class="filter-card">
                <div class="search-box">
                    <span>⌕</span>

                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari peminjam atau alat..."
                    />
                </div>

                <select v-model="filterStatus">
                    <option value="semua">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="selesai">Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="item in filteredPeminjaman"
                                :key="item.id_peminjaman"
                            >
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar">
                                            {{
                                                item.user?.nama
                                                    ?.charAt(0)
                                                    ?.toUpperCase() ?? "P"
                                            }}
                                        </div>

                                        <div>
                                            <strong>
                                                {{ item.user?.nama ?? "-" }}
                                            </strong>

                                            <small>
                                                {{ item.user?.username ?? "-" }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="alat-cell">
                                        <strong>
                                            {{ item.alat?.nama_alat ?? "-" }}
                                        </strong>

                                        <small>
                                            {{ item.alat?.kode_alat ?? "-" }}
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    <span class="jumlah">
                                        {{ item.jumlah }}
                                    </span>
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
                                    <span
                                        class="status"
                                        :class="'status-' + item.status"
                                    >
                                        {{ statusLabel(item.status) }}
                                    </span>
                                </td>

                                <td>
                                    <div
                                        v-if="item.status === 'menunggu'"
                                        class="actions"
                                    >
                                        <button
                                            class="btn-approve"
                                            :disabled="
                                                processingId ===
                                                item.id_peminjaman
                                            "
                                            @click="approve(item.id_peminjaman)"
                                        >
                                            {{
                                                processingId ===
                                                item.id_peminjaman
                                                    ? "..."
                                                    : "Setujui"
                                            }}
                                        </button>

                                        <button
                                            class="btn-reject"
                                            :disabled="
                                                processingId ===
                                                item.id_peminjaman
                                            "
                                            @click="reject(item.id_peminjaman)"
                                        >
                                            Tolak
                                        </button>
                                    </div>

                                    <span v-else class="processed">
                                        Sudah diproses
                                    </span>
                                </td>
                            </tr>

                            <tr v-if="filteredPeminjaman.length === 0">
                                <td colspan="7" class="empty">
                                    <div class="empty-icon">▤</div>

                                    <strong> Data tidak ditemukan </strong>

                                    <p>
                                        Belum ada pengajuan yang sesuai dengan
                                        pencarian.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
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
    font-size: 28px;
    font-weight: 800;
}

.page-header p {
    margin: 7px 0 0;
    color: #9f7890;
    font-size: 13px;
}

.total-card {
    min-width: 150px;
    padding: 15px 20px;
    border-radius: 16px;
    background: white;
    border: 1px solid #fce7f3;
    box-shadow: 0 7px 22px rgba(157, 23, 77, 0.05);
}

.total-card span {
    display: block;
    color: #a47e91;
    font-size: 11px;
}

.total-card strong {
    display: block;
    margin-top: 3px;
    color: #be185d;
    font-size: 25px;
}

.filter-card {
    display: flex;
    gap: 12px;
    margin-bottom: 18px;
    padding: 16px;
    background: white;
    border: 1px solid #fce7f3;
    border-radius: 16px;
    box-shadow: 0 7px 22px rgba(157, 23, 77, 0.04);
}

.search-box {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 0 13px;
    height: 42px;
    border: 1px solid #f9d5e8;
    border-radius: 10px;
}

.search-box span {
    color: #be185d;
    font-size: 20px;
}

.search-box input {
    width: 100%;
    border: 0;
    outline: 0;
    color: #831843;
    font-size: 12px;
}

.search-box input::placeholder {
    color: #c2a0b2;
}

select {
    min-width: 180px;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #f9d5e8;
    border-radius: 10px;
    outline: 0;
    color: #831843;
    background: white;
    font-size: 12px;
}

.table-card {
    overflow: hidden;
    background: white;
    border: 1px solid #fce7f3;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(157, 23, 77, 0.05);
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1000px;
    border-collapse: collapse;
}

thead {
    background: #fdf2f8;
}

th {
    padding: 14px 16px;
    color: #9d174d;
    font-size: 10px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

td {
    padding: 15px 16px;
    border-top: 1px solid #fdf2f8;
    color: #72566a;
    font-size: 12px;
    white-space: nowrap;
}

.user-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #fce7f3;
    color: #be185d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
}

.user-cell strong,
.alat-cell strong {
    display: block;
    color: #831843;
    font-size: 12px;
}

.user-cell small,
.alat-cell small {
    display: block;
    margin-top: 3px;
    color: #b08b9f;
    font-size: 10px;
}

.jumlah {
    display: inline-flex;
    min-width: 28px;
    height: 28px;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #fce7f3;
    color: #9d174d;
    font-weight: 800;
}

.status {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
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
    background: #ede9fe;
    color: #6d28d9;
}

.status-selesai {
    background: #dcfce7;
    color: #166534;
}

.status-ditolak {
    background: #fee2e2;
    color: #991b1b;
}

.actions {
    display: flex;
    gap: 6px;
}

.actions button {
    border: 0;
    border-radius: 8px;
    padding: 7px 10px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s ease;
}

.actions button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-approve {
    background: #fce7f3;
    color: #9d174d;
}

.btn-approve:hover:not(:disabled) {
    background: #fbcfe8;
}

.btn-reject {
    background: #fee2e2;
    color: #991b1b;
}

.btn-reject:hover:not(:disabled) {
    background: #fecaca;
}

.processed {
    color: #b08b9f;
    font-size: 10px;
}

.empty {
    padding: 60px 20px;
    text-align: center;
}

.empty-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 10px;
    border-radius: 13px;
    background: #fce7f3;
    color: #be185d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.empty strong {
    color: #831843;
    font-size: 13px;
}

.empty p {
    margin: 5px 0 0;
    color: #a47e91;
    font-size: 11px;
}

@media (max-width: 700px) {
    .page-header {
        flex-direction: column;
    }

    .filter-card {
        flex-direction: column;
    }

    select {
        width: 100%;
    }
}
</style>
