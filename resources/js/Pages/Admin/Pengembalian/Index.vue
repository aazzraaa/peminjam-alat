<script setup>
import { computed, ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import AdminLayout from "@/Layouts/AdminLayout.vue";

const props = defineProps({
    pengembalian: {
        type: Array,
        default: () => [],
    },
});

const search = ref("");
const showModal = ref(false);
const selectedPengembalian = ref(null);

const form = useForm({
    denda: 0,
});

const filteredPengembalian = computed(() => {
    const keyword = search.value.toLowerCase().trim();

    if (!keyword) {
        return props.pengembalian;
    }

    return props.pengembalian.filter((item) => {
        const nama = item.peminjaman?.user?.nama ?? "";
        const username = item.peminjaman?.user?.username ?? "";
        const alat = item.peminjaman?.alat?.nama_alat ?? "";
        const kode = item.peminjaman?.alat?.kode_alat ?? "";

        return (
            nama.toLowerCase().includes(keyword) ||
            username.toLowerCase().includes(keyword) ||
            alat.toLowerCase().includes(keyword) ||
            kode.toLowerCase().includes(keyword)
        );
    });
});

const formatRupiah = (value) => {
    const number = Number(value || 0);

    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    }).format(number);
};

const formatTanggal = (tanggal) => {
    if (!tanggal) {
        return "-";
    }

    return new Date(tanggal).toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
    });
};

const getKondisiLabel = (kondisi) => {
    const labels = {
        baik: "Baik",
        rusak_ringan: "Rusak Ringan",
        rusak_berat: "Rusak Berat",
        hilang: "Hilang",
    };

    return labels[kondisi] || kondisi;
};

const getKondisiClass = (kondisi) => {
    const classes = {
        baik: "condition-good",
        rusak_ringan: "condition-light",
        rusak_berat: "condition-heavy",
        hilang: "condition-missing",
    };

    return classes[kondisi] || "";
};

const openDendaModal = (item) => {
    selectedPengembalian.value = item;

    form.denda = Number(item.denda || 0);

    form.clearErrors();

    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selectedPengembalian.value = null;

    form.reset();
    form.clearErrors();
};

const submitDenda = () => {
    if (!selectedPengembalian.value) {
        return;
    }

    form.put(
        route(
            "admin.pengembalian.denda",
            selectedPengembalian.value.id_pengembalian,
        ),
        {
            preserveScroll: true,

            onSuccess: () => {
                closeModal();
            },
        },
    );
};
</script>

<template>
    <AdminLayout>
        <div class="page">
            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <p class="eyebrow">TRANSAKSI</p>

                    <h1>Pengembalian</h1>

                    <p class="subtitle">
                        Kelola pengembalian alat dan tentukan nominal denda.
                    </p>
                </div>
            </div>

            <!-- INFO -->
            <div class="info-card">
                <div class="info-icon">!</div>

                <div>
                    <strong>Denda ditentukan oleh Admin</strong>

                    <p>
                        Petugas hanya mencatat tanggal dan kondisi pengembalian.
                        Admin menentukan nominal denda berdasarkan hasil
                        pemeriksaan.
                    </p>
                </div>
            </div>

            <!-- TOOLBAR -->
            <div class="toolbar">
                <div class="search-box">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle
                            cx="11"
                            cy="11"
                            r="7"
                            stroke="currentColor"
                            stroke-width="1.8"
                        />

                        <path
                            d="M16 16L21 21"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />
                    </svg>

                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari nama peminjam atau alat..."
                    />
                </div>
            </div>

            <!-- INFO DATA -->
            <div class="table-info">
                Menampilkan
                <strong>{{ filteredPengembalian.length }}</strong>
                dari
                <strong>{{ pengembalian.length }}</strong>
                data pengembalian
            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th width="55">No</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Tanggal Kembali</th>
                                <th>Kondisi</th>
                                <th>Denda</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(item, index) in filteredPengembalian"
                                :key="item.id_pengembalian"
                            >
                                <td>
                                    {{ index + 1 }}
                                </td>

                                <td>
                                    <div class="user-cell">
                                        <div class="avatar">
                                            {{
                                                (
                                                    item.peminjaman?.user
                                                        ?.nama || "U"
                                                )
                                                    .charAt(0)
                                                    .toUpperCase()
                                            }}
                                        </div>

                                        <div>
                                            <strong>
                                                {{
                                                    item.peminjaman?.user
                                                        ?.nama || "-"
                                                }}
                                            </strong>

                                            <span>
                                                {{
                                                    item.peminjaman?.user
                                                        ?.username || "-"
                                                }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="alat-cell">
                                        <strong>
                                            {{
                                                item.peminjaman?.alat
                                                    ?.nama_alat || "-"
                                            }}
                                        </strong>

                                        <span>
                                            {{
                                                item.peminjaman?.alat
                                                    ?.kode_alat || "-"
                                            }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    {{ formatTanggal(item.tanggal_kembali) }}
                                </td>

                                <td>
                                    <span
                                        class="condition-badge"
                                        :class="
                                            getKondisiClass(
                                                item.kondisi_kembali,
                                            )
                                        "
                                    >
                                        {{
                                            getKondisiLabel(
                                                item.kondisi_kembali,
                                            )
                                        }}
                                    </span>
                                </td>

                                <td>
                                    <span
                                        v-if="Number(item.denda || 0) > 0"
                                        class="denda-value"
                                    >
                                        {{ formatRupiah(item.denda) }}
                                    </span>

                                    <span v-else class="denda-empty">
                                        Belum ditentukan
                                    </span>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn-denda"
                                        @click="openDendaModal(item)"
                                    >
                                        {{
                                            Number(item.denda || 0) > 0
                                                ? "Edit Denda"
                                                : "Beri Denda"
                                        }}
                                    </button>
                                </td>
                            </tr>

                            <tr v-if="filteredPengembalian.length === 0">
                                <td colspan="7" class="empty-state">
                                    Belum ada data pengembalian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL DENDA -->
        <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
            <div class="modal">
                <div class="modal-header">
                    <div>
                        <p class="eyebrow">PENGATURAN DENDA</p>

                        <h2>
                            {{
                                Number(selectedPengembalian?.denda || 0) > 0
                                    ? "Edit Denda"
                                    : "Beri Denda"
                            }}
                        </h2>
                    </div>

                    <button
                        type="button"
                        class="close-button"
                        @click="closeModal"
                    >
                        ×
                    </button>
                </div>

                <div class="modal-body">
                    <!-- DETAIL -->
                    <div class="detail-card">
                        <div class="detail-row">
                            <span>Peminjam</span>

                            <strong>
                                {{
                                    selectedPengembalian?.peminjaman?.user
                                        ?.nama || "-"
                                }}
                            </strong>
                        </div>

                        <div class="detail-row">
                            <span>Alat</span>

                            <strong>
                                {{
                                    selectedPengembalian?.peminjaman?.alat
                                        ?.nama_alat || "-"
                                }}
                            </strong>
                        </div>

                        <div class="detail-row">
                            <span>Kondisi Kembali</span>

                            <strong>
                                {{
                                    getKondisiLabel(
                                        selectedPengembalian?.kondisi_kembali,
                                    )
                                }}
                            </strong>
                        </div>

                        <div class="detail-row">
                            <span>Tanggal Kembali</span>

                            <strong>
                                {{
                                    formatTanggal(
                                        selectedPengembalian?.tanggal_kembali,
                                    )
                                }}
                            </strong>
                        </div>
                    </div>

                    <!-- INPUT DENDA -->
                    <div class="form-group">
                        <label for="denda"> Nominal Denda </label>

                        <div class="input-money">
                            <span>Rp</span>

                            <input
                                id="denda"
                                v-model="form.denda"
                                type="number"
                                min="0"
                                step="1000"
                                placeholder="Masukkan nominal denda"
                            />
                        </div>

                        <p v-if="form.errors.denda" class="error-message">
                            {{ form.errors.denda }}
                        </p>
                    </div>

                    <div class="denda-note">
                        <strong>Catatan</strong>

                        <p>
                            Masukkan nominal denda yang telah ditentukan oleh
                            Admin. Masukkan 0 jika tidak ada denda.
                        </p>
                    </div>
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn-cancel"
                        @click="closeModal"
                    >
                        Batal
                    </button>

                    <button
                        type="button"
                        class="btn-save"
                        :disabled="form.processing"
                        @click="submitDenda"
                    >
                        {{ form.processing ? "Menyimpan..." : "Simpan Denda" }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.page {
    padding-bottom: 40px;
}

.page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 24px;
}

.eyebrow {
    margin: 0 0 6px;
    color: #be185d;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

h1 {
    margin: 0;
    color: #831843;
    font-size: 30px;
    font-weight: 800;
}

.subtitle {
    margin: 7px 0 0;
    color: #9d174d;
    font-size: 14px;
}

.info-card {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    padding: 18px 20px;
    margin-bottom: 22px;
    border: 1px solid #fbcfe8;
    border-radius: 16px;
    background: #fdf2f8;
}

.info-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #be185d;
    color: white;
    font-weight: 800;
}

.info-card strong {
    display: block;
    margin-bottom: 4px;
    color: #831843;
    font-size: 14px;
}

.info-card p {
    margin: 0;
    color: #9d174d;
    font-size: 13px;
    line-height: 1.6;
}

.toolbar {
    display: flex;
    justify-content: space-between;
    margin-bottom: 14px;
}

.search-box {
    display: flex;
    align-items: center;
    width: 380px;
    height: 44px;
    padding: 0 14px;
    border: 1px solid #fbcfe8;
    border-radius: 12px;
    background: white;
}

.search-box svg {
    width: 19px;
    height: 19px;
    margin-right: 9px;
    color: #be185d;
}

.search-box input {
    width: 100%;
    border: 0;
    outline: none;
    background: transparent;
    color: #4a044e;
    font-size: 13px;
}

.table-info {
    margin-bottom: 12px;
    color: #9d174d;
    font-size: 13px;
}

.table-info strong {
    color: #831843;
}

.card {
    overflow: hidden;
    border: 1px solid #fbcfe8;
    border-radius: 18px;
    background: white;
    box-shadow: 0 8px 25px rgba(190, 24, 93, 0.06);
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #fdf2f8;
}

th {
    padding: 15px 16px;
    color: #831843;
    font-size: 12px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
}

td {
    padding: 16px;
    border-top: 1px solid #fce7f3;
    color: #4a044e;
    font-size: 13px;
    vertical-align: middle;
}

.user-cell,
.alat-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #fce7f3;
    color: #be185d;
    font-weight: 800;
}

.user-cell strong,
.alat-cell strong {
    display: block;
    color: #831843;
    font-size: 13px;
}

.user-cell span,
.alat-cell span {
    display: block;
    margin-top: 3px;
    color: #a8557a;
    font-size: 11px;
}

.condition-badge {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}

.condition-good {
    background: #dcfce7;
    color: #166534;
}

.condition-light {
    background: #fef3c7;
    color: #92400e;
}

.condition-heavy {
    background: #fee2e2;
    color: #991b1b;
}

.condition-missing {
    background: #ede9fe;
    color: #6b21a8;
}

.denda-value {
    color: #be185d;
    font-weight: 800;
}

.denda-empty {
    color: #a8a29e;
    font-size: 12px;
    font-style: italic;
}

.btn-denda {
    padding: 8px 13px;
    border: 0;
    border-radius: 9px;
    background: #be185d;
    color: white;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
}

.btn-denda:hover {
    background: #9d174d;
}

.empty-state {
    padding: 50px 20px;
    color: #a8557a;
    text-align: center;
}

.modal-overlay {
    position: fixed;
    z-index: 1000;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(74, 4, 78, 0.35);
}

.modal {
    width: 100%;
    max-width: 520px;
    overflow: hidden;
    border-radius: 20px;
    background: white;
    box-shadow: 0 25px 70px rgba(74, 4, 78, 0.2);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 22px 24px;
    border-bottom: 1px solid #fce7f3;
}

.modal-header h2 {
    margin: 0;
    color: #831843;
    font-size: 21px;
    font-weight: 800;
}

.close-button {
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 9px;
    background: #fce7f3;
    color: #be185d;
    cursor: pointer;
    font-size: 22px;
}

.modal-body {
    padding: 22px 24px;
}

.detail-card {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid #fbcfe8;
    border-radius: 13px;
    background: #fdf2f8;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 8px 0;
}

.detail-row + .detail-row {
    border-top: 1px solid #fbcfe8;
}

.detail-row span {
    color: #a8557a;
    font-size: 12px;
}

.detail-row strong {
    color: #831843;
    font-size: 12px;
    text-align: right;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #831843;
    font-size: 13px;
    font-weight: 700;
}

.input-money {
    display: flex;
    align-items: center;
    overflow: hidden;
    border: 1px solid #f9a8d4;
    border-radius: 11px;
    background: white;
}

.input-money span {
    padding: 0 12px;
    color: #be185d;
    font-size: 14px;
    font-weight: 800;
}

.input-money input {
    width: 100%;
    height: 45px;
    border: 0;
    outline: none;
    color: #4a044e;
    font-size: 14px;
}

.error-message {
    margin: 6px 0 0;
    color: #dc2626;
    font-size: 12px;
}

.denda-note {
    padding: 13px 15px;
    border-radius: 11px;
    background: #fff7ed;
}

.denda-note strong {
    color: #9a3412;
    font-size: 12px;
}

.denda-note p {
    margin: 4px 0 0;
    color: #9a3412;
    font-size: 12px;
    line-height: 1.5;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 24px;
    border-top: 1px solid #fce7f3;
}

.btn-cancel,
.btn-save {
    padding: 10px 17px;
    border: 0;
    border-radius: 10px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
}

.btn-cancel {
    background: #fce7f3;
    color: #9d174d;
}

.btn-save {
    background: #be185d;
    color: white;
}

.btn-save:hover {
    background: #9d174d;
}

.btn-save:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

@media (max-width: 700px) {
    .search-box {
        width: 100%;
    }

    .toolbar {
        display: block;
    }

    .page-header h1 {
        font-size: 25px;
    }
}
</style>
