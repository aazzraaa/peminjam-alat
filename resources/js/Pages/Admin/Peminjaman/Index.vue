<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { computed, ref } from "vue";
import { router, useForm } from "@inertiajs/vue3";

const props = defineProps({
    peminjaman: {
        type: Array,
        default: () => [],
    },
    users: {
        type: Array,
        default: () => [],
    },
    alat: {
        type: Array,
        default: () => [],
    },
});

const search = ref("");
const filterStatus = ref("");
const showModal = ref(false);
const editMode = ref(false);
const selectedPeminjaman = ref(null);

const form = useForm({
    id_user: "",
    id_alat: "",
    tanggal_pinjam: "",
    tanggal_rencana_kembali: "",
    jumlah: 1,
    status: "menunggu",
});

const filteredPeminjaman = computed(() => {
    return props.peminjaman.filter((item) => {
        const keyword = search.value.toLowerCase();

        const cocokSearch =
            !keyword ||
            item.user?.nama?.toLowerCase().includes(keyword) ||
            item.alat?.nama_alat?.toLowerCase().includes(keyword) ||
            item.alat?.kode_alat?.toLowerCase().includes(keyword);

        const cocokStatus =
            !filterStatus.value || item.status === filterStatus.value;

        return cocokSearch && cocokStatus;
    });
});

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

const statusClass = (status) => {
    return (
        {
            menunggu: "status-menunggu",
            disetujui: "status-disetujui",
            ditolak: "status-ditolak",
            dipinjam: "status-dipinjam",
            selesai: "status-selesai",
        }[status] || ""
    );
};

const formatDate = (date) => {
    if (!date) return "-";

    const value = new Date(date);

    return value.toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
    });
};

const openAddModal = () => {
    editMode.value = false;
    selectedPeminjaman.value = null;

    form.reset();

    form.id_user = "";
    form.id_alat = "";
    form.tanggal_pinjam = new Date().toISOString().split("T")[0];
    form.tanggal_rencana_kembali = "";
    form.jumlah = 1;
    form.status = "menunggu";

    showModal.value = true;
};

const openEditModal = (item) => {
    editMode.value = true;
    selectedPeminjaman.value = item;

    form.id_user = item.id_user;
    form.id_alat = item.id_alat;
    form.tanggal_pinjam = item.tanggal_pinjam
        ? item.tanggal_pinjam.substring(0, 10)
        : "";
    form.tanggal_rencana_kembali = item.tanggal_rencana_kembali
        ? item.tanggal_rencana_kembali.substring(0, 10)
        : "";
    form.jumlah = item.jumlah;
    form.status = item.status;

    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editMode.value = false;
    selectedPeminjaman.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editMode.value) {
        form.put(
            route(
                "admin.peminjaman.update",
                selectedPeminjaman.value.id_peminjaman,
            ),
            {
                preserveScroll: true,
                onSuccess: () => {
                    closeModal();
                },
            },
        );
    } else {
        form.post(route("admin.peminjaman.store"), {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
        });
    }
};

const deletePeminjaman = (item) => {
    if (
        !confirm(
            `Hapus data peminjaman ${item.alat?.nama_alat || ""} milik ${item.user?.nama || ""}?`,
        )
    ) {
        return;
    }

    router.delete(route("admin.peminjaman.destroy", item.id_peminjaman), {
        preserveScroll: true,
    });
};

const resetFilter = () => {
    search.value = "";
    filterStatus.value = "";
};
</script>

<template>
    <AdminLayout>
        <div class="page-wrapper">
            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <h1>Data Peminjaman</h1>
                    <p>Kelola seluruh data peminjaman alat laboratorium.</p>
                </div>

                <button type="button" class="btn-primary" @click="openAddModal">
                    <span>+</span>
                    Tambah Peminjaman
                </button>
            </div>

            <!-- FILTER -->
            <div class="filter-card">
                <div class="filter-group search-group">
                    <label>Pencarian</label>

                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari nama peminjam, alat, atau kode alat..."
                    />
                </div>

                <div class="filter-group">
                    <label>Status</label>

                    <select v-model="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>

                <button type="button" class="btn-reset" @click="resetFilter">
                    Reset
                </button>
            </div>

            <!-- TABLE -->
            <div class="table-card">
                <div class="table-header">
                    <div>
                        <h2>Daftar Peminjaman</h2>
                        <p>
                            Menampilkan {{ filteredPeminjaman.length }}
                            data peminjaman
                        </p>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th width="55">No</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Tanggal Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(item, index) in filteredPeminjaman"
                                :key="item.id_peminjaman"
                            >
                                <td class="text-center">
                                    {{ index + 1 }}
                                </td>

                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            {{
                                                item.user?.nama
                                                    ?.charAt(0)
                                                    ?.toUpperCase() || "U"
                                            }}
                                        </div>

                                        <div>
                                            <strong>
                                                {{ item.user?.nama || "-" }}
                                            </strong>

                                            <small>
                                                {{ item.user?.username || "-" }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="alat-info">
                                        <strong>
                                            {{ item.alat?.nama_alat || "-" }}
                                        </strong>

                                        <small>
                                            {{ item.alat?.kode_alat || "-" }}
                                        </small>
                                    </div>
                                </td>

                                <td>
                                    {{ formatDate(item.tanggal_pinjam) }}
                                </td>

                                <td>
                                    {{
                                        formatDate(item.tanggal_rencana_kembali)
                                    }}
                                </td>

                                <td class="text-center">
                                    <span class="jumlah-badge">
                                        {{ item.jumlah }}
                                    </span>
                                </td>

                                <td>
                                    <span
                                        class="status-badge"
                                        :class="statusClass(item.status)"
                                    >
                                        {{ statusLabel(item.status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <button
                                            type="button"
                                            class="btn-edit"
                                            @click="openEditModal(item)"
                                        >
                                            Edit
                                        </button>

                                        <button
                                            type="button"
                                            class="btn-delete"
                                            @click="deletePeminjaman(item)"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="filteredPeminjaman.length === 0">
                                <td colspan="8" class="empty-state">
                                    <div class="empty-icon">—</div>

                                    <strong> Belum ada data peminjaman </strong>

                                    <p>Data peminjaman akan muncul di sini.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MODAL -->
            <div
                v-if="showModal"
                class="modal-overlay"
                @click.self="closeModal"
            >
                <div class="modal">
                    <div class="modal-header">
                        <div>
                            <h2>
                                {{
                                    editMode
                                        ? "Edit Peminjaman"
                                        : "Tambah Peminjaman"
                                }}
                            </h2>

                            <p>
                                {{
                                    editMode
                                        ? "Perbarui data peminjaman."
                                        : "Masukkan data peminjaman baru."
                                }}
                            </p>
                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            @click="closeModal"
                        >
                            ×
                        </button>
                    </div>

                    <form @submit.prevent="submit">
                        <div class="form-grid">
                            <!-- PEMINJAM -->
                            <div class="form-group full">
                                <label>
                                    Peminjam
                                    <span>*</span>
                                </label>

                                <select
                                    v-model="form.id_user"
                                    :class="{
                                        'input-error': form.errors.id_user,
                                    }"
                                >
                                    <option value="">Pilih peminjam</option>

                                    <option
                                        v-for="user in users"
                                        :key="user.id_user"
                                        :value="user.id_user"
                                    >
                                        {{ user.nama }}
                                        ({{ user.username }})
                                    </option>
                                </select>

                                <small
                                    v-if="form.errors.id_user"
                                    class="error-text"
                                >
                                    {{ form.errors.id_user }}
                                </small>
                            </div>

                            <!-- ALAT -->
                            <div class="form-group full">
                                <label>
                                    Alat
                                    <span>*</span>
                                </label>

                                <select
                                    v-model="form.id_alat"
                                    :class="{
                                        'input-error': form.errors.id_alat,
                                    }"
                                >
                                    <option value="">Pilih alat</option>

                                    <option
                                        v-for="item in alat"
                                        :key="item.id_alat"
                                        :value="item.id_alat"
                                    >
                                        {{ item.nama_alat }}
                                        —
                                        {{ item.kode_alat }}
                                        (tersedia:
                                        {{ item.tersedia }})
                                    </option>
                                </select>

                                <small
                                    v-if="form.errors.id_alat"
                                    class="error-text"
                                >
                                    {{ form.errors.id_alat }}
                                </small>
                            </div>

                            <!-- TANGGAL PINJAM -->
                            <div class="form-group">
                                <label>
                                    Tanggal Pinjam
                                    <span>*</span>
                                </label>

                                <input
                                    v-model="form.tanggal_pinjam"
                                    type="date"
                                    :class="{
                                        'input-error':
                                            form.errors.tanggal_pinjam,
                                    }"
                                />

                                <small
                                    v-if="form.errors.tanggal_pinjam"
                                    class="error-text"
                                >
                                    {{ form.errors.tanggal_pinjam }}
                                </small>
                            </div>

                            <!-- TANGGAL KEMBALI -->
                            <div class="form-group">
                                <label>
                                    Rencana Kembali
                                    <span>*</span>
                                </label>

                                <input
                                    v-model="form.tanggal_rencana_kembali"
                                    type="date"
                                    :class="{
                                        'input-error':
                                            form.errors.tanggal_rencana_kembali,
                                    }"
                                />

                                <small
                                    v-if="form.errors.tanggal_rencana_kembali"
                                    class="error-text"
                                >
                                    {{ form.errors.tanggal_rencana_kembali }}
                                </small>
                            </div>

                            <!-- JUMLAH -->
                            <div class="form-group">
                                <label>
                                    Jumlah
                                    <span>*</span>
                                </label>

                                <input
                                    v-model.number="form.jumlah"
                                    type="number"
                                    min="1"
                                    :class="{
                                        'input-error': form.errors.jumlah,
                                    }"
                                />

                                <small
                                    v-if="form.errors.jumlah"
                                    class="error-text"
                                >
                                    {{ form.errors.jumlah }}
                                </small>
                            </div>

                            <!-- STATUS -->
                            <div class="form-group">
                                <label>
                                    Status
                                    <span>*</span>
                                </label>

                                <select
                                    v-model="form.status"
                                    :class="{
                                        'input-error': form.errors.status,
                                    }"
                                >
                                    <option value="menunggu">Menunggu</option>

                                    <option value="disetujui">Disetujui</option>

                                    <option value="ditolak">Ditolak</option>

                                    <option value="dipinjam">Dipinjam</option>

                                    <option value="selesai">Selesai</option>
                                </select>

                                <small
                                    v-if="form.errors.status"
                                    class="error-text"
                                >
                                    {{ form.errors.status }}
                                </small>
                            </div>
                        </div>

                        <!-- ERROR UMUM -->
                        <div v-if="form.errors.error" class="form-alert">
                            {{ form.errors.error }}
                        </div>

                        <!-- FOOTER -->
                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn-cancel"
                                @click="closeModal"
                            >
                                Batal
                            </button>

                            <button
                                type="submit"
                                class="btn-primary"
                                :disabled="form.processing"
                            >
                                {{
                                    form.processing
                                        ? "Menyimpan..."
                                        : editMode
                                          ? "Simpan Perubahan"
                                          : "Simpan Peminjaman"
                                }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
* {
    box-sizing: border-box;
}

.page-wrapper {
    min-height: 100%;
    padding: 28px;
    background: #fff7f8;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
}

.page-header h1 {
    margin: 0 0 6px;
    color: #5f172f;
    font-size: 27px;
    font-weight: 800;
}

.page-header p {
    margin: 0;
    color: #8d6876;
    font-size: 14px;
}

.btn-primary {
    border: none;
    border-radius: 10px;
    padding: 11px 17px;
    background: #7f1d3a;
    color: white;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.btn-primary:hover {
    background: #64152d;
    transform: translateY(-1px);
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.btn-primary span {
    margin-right: 5px;
    font-size: 17px;
}

/* FILTER */

.filter-card {
    display: flex;
    align-items: end;
    gap: 15px;
    margin-bottom: 20px;
    padding: 18px;
    border: 1px solid #f0dce2;
    border-radius: 14px;
    background: white;
    box-shadow: 0 3px 15px rgba(95, 23, 47, 0.04);
}

.filter-group {
    min-width: 190px;
}

.search-group {
    flex: 1;
}

.filter-group label,
.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #682039;
    font-size: 12px;
    font-weight: 700;
}

.form-group label span {
    color: #a21d49;
}

.filter-group input,
.filter-group select,
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    border: 1px solid #e6ccd5;
    border-radius: 9px;
    outline: none;
    background: white;
    color: #4b1b2c;
    font-family: inherit;
    font-size: 13px;
    transition: 0.2s;
}

.filter-group input,
.filter-group select,
.form-group input,
.form-group select {
    height: 40px;
    padding: 0 12px;
}

.form-group textarea {
    min-height: 90px;
    padding: 10px 12px;
    resize: vertical;
}

.filter-group input:focus,
.filter-group select:focus,
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #a32b50;
    box-shadow: 0 0 0 3px rgba(163, 43, 80, 0.08);
}

.btn-reset {
    height: 40px;
    padding: 0 16px;
    border: 1px solid #dec3cc;
    border-radius: 9px;
    background: white;
    color: #6d3347;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.btn-reset:hover {
    background: #fff1f4;
}

/* TABLE */

.table-card {
    overflow: hidden;
    border: 1px solid #f0dce2;
    border-radius: 14px;
    background: white;
    box-shadow: 0 3px 15px rgba(95, 23, 47, 0.04);
}

.table-header {
    padding: 20px 22px;
    border-bottom: 1px solid #f1e1e5;
}

.table-header h2 {
    margin: 0 0 5px;
    color: #5f172f;
    font-size: 17px;
}

.table-header p {
    margin: 0;
    color: #987482;
    font-size: 12px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
}

thead {
    background: #fff5f7;
}

th {
    padding: 13px 14px;
    border-bottom: 1px solid #ecdce1;
    color: #6e3448;
    font-size: 11px;
    font-weight: 800;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

td {
    padding: 14px;
    border-bottom: 1px solid #f3e7ea;
    color: #583040;
    font-size: 13px;
}

tbody tr:hover {
    background: #fffafb;
}

.text-center {
    text-align: center;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #f5d6df;
    color: #7f1d3a;
    font-size: 13px;
    font-weight: 800;
}

.user-info strong,
.alat-info strong {
    display: block;
    color: #54172c;
    font-size: 13px;
}

.user-info small,
.alat-info small {
    display: block;
    margin-top: 3px;
    color: #9b7783;
    font-size: 11px;
}

.jumlah-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 28px;
    padding: 0 8px;
    border-radius: 7px;
    background: #f8e4e9;
    color: #7f1d3a;
    font-weight: 800;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
}

.status-menunggu {
    background: #fff2d8;
    color: #996515;
}

.status-disetujui {
    background: #e5f5eb;
    color: #287344;
}

.status-ditolak {
    background: #fde7ea;
    color: #b42342;
}

.status-dipinjam {
    background: #e9e4f8;
    color: #63458d;
}

.status-selesai {
    background: #e3f1f4;
    color: #286d79;
}

.action-buttons {
    display: flex;
    gap: 7px;
}

.btn-edit,
.btn-delete {
    border: none;
    border-radius: 7px;
    padding: 7px 10px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.btn-edit {
    background: #f8e5ea;
    color: #7f1d3a;
}

.btn-edit:hover {
    background: #efd1da;
}

.btn-delete {
    background: #fde8eb;
    color: #b42342;
}

.btn-delete:hover {
    background: #f9d3d9;
}

.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-icon {
    margin-bottom: 10px;
    color: #d5aebc;
    font-size: 30px;
}

.empty-state strong {
    display: block;
    color: #6b3045;
    font-size: 14px;
}

.empty-state p {
    margin: 5px 0 0;
    color: #a0848e;
    font-size: 12px;
}

/* MODAL */

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(55, 15, 30, 0.48);
}

.modal {
    width: min(650px, 100%);
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 16px;
    background: white;
    box-shadow: 0 20px 60px rgba(55, 15, 30, 0.2);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 22px 24px;
    border-bottom: 1px solid #f0dfe4;
}

.modal-header h2 {
    margin: 0 0 5px;
    color: #5f172f;
    font-size: 19px;
}

.modal-header p {
    margin: 0;
    color: #987482;
    font-size: 12px;
}

.btn-close {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 8px;
    background: #fff1f4;
    color: #7f1d3a;
    font-size: 22px;
    line-height: 1;
    cursor: pointer;
}

.btn-close:hover {
    background: #f8dfe6;
}

form {
    padding: 24px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.error-text {
    display: block;
    margin-top: 5px;
    color: #b42342;
    font-size: 11px;
}

.input-error {
    border-color: #c73d5d !important;
    background: #fff8f9 !important;
}

.form-alert {
    margin-top: 18px;
    padding: 11px 13px;
    border: 1px solid #f1cbd3;
    border-radius: 8px;
    background: #fff1f3;
    color: #a52240;
    font-size: 12px;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid #f0dfe4;
}

.btn-cancel {
    height: 40px;
    padding: 0 16px;
    border: 1px solid #dec3cc;
    border-radius: 9px;
    background: white;
    color: #6d3347;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.btn-cancel:hover {
    background: #fff3f5;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .filter-card {
        flex-wrap: wrap;
    }

    .search-group {
        flex: 1 1 100%;
    }

    .filter-group {
        flex: 1;
    }
}

@media (max-width: 650px) {
    .page-wrapper {
        padding: 18px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .filter-card {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-group {
        width: 100%;
    }

    .btn-reset {
        width: 100%;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .modal-overlay {
        padding: 10px;
    }

    .modal {
        max-height: 94vh;
    }
}
</style>
