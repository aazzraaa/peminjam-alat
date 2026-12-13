<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { router, useForm } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const props = defineProps({
    kategori: {
        type: Array,
        default: () => [],
    },
});

const search = ref("");
const showModal = ref(false);
const editMode = ref(false);
const selectedKategori = ref(null);

const form = useForm({
    nama_kategori: "",
    deskripsi: "",
});

const filteredKategori = computed(() => {
    const keyword = search.value.toLowerCase().trim();

    if (!keyword) {
        return props.kategori;
    }

    return props.kategori.filter(
        (item) =>
            item.nama_kategori?.toLowerCase().includes(keyword) ||
            item.deskripsi?.toLowerCase().includes(keyword),
    );
});

const openAddModal = () => {
    editMode.value = false;
    selectedKategori.value = null;

    form.reset();
    form.clearErrors();

    showModal.value = true;
};

const openEditModal = (item) => {
    editMode.value = true;
    selectedKategori.value = item;

    form.nama_kategori = item.nama_kategori;
    form.deskripsi = item.deskripsi || "";

    form.clearErrors();

    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editMode.value) {
        form.put(
            route("admin.kategori.update", selectedKategori.value.id_kategori),
            {
                preserveScroll: true,
                onSuccess: () => {
                    closeModal();
                },
            },
        );

        return;
    }

    form.post(route("admin.kategori.store"), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
        },
    });
};

const deleteKategori = (item) => {
    const confirmed = window.confirm(`Hapus kategori "${item.nama_kategori}"?`);

    if (!confirmed) {
        return;
    }

    router.delete(route("admin.kategori.destroy", item.id_kategori), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AdminLayout>
        <div class="page">
            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <p class="eyebrow">MASTER DATA</p>
                    <h1>Kategori Alat</h1>
                    <p class="subtitle">
                        Kelola kategori alat yang tersedia dalam sistem.
                    </p>
                </div>

                <button type="button" class="btn-primary" @click="openAddModal">
                    <span>+</span>
                    Tambah Kategori
                </button>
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
                        placeholder="Cari kategori..."
                    />
                </div>

                <div class="total-data">
                    {{ filteredKategori.length }} kategori
                </div>
            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th width="80">No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(item, index) in filteredKategori"
                                :key="item.id_kategori"
                            >
                                <td>
                                    <span class="number">
                                        {{ index + 1 }}
                                    </span>
                                </td>

                                <td>
                                    <div class="category-name">
                                        <div class="category-icon">
                                            {{
                                                item.nama_kategori
                                                    ?.charAt(0)
                                                    ?.toUpperCase()
                                            }}
                                        </div>

                                        <strong>
                                            {{ item.nama_kategori }}
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <span class="description">
                                        {{
                                            item.deskripsi ||
                                            "Tidak ada deskripsi"
                                        }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">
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
                                            @click="deleteKategori(item)"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <tr v-if="filteredKategori.length === 0">
                                <td colspan="4">
                                    <div class="empty">
                                        <div class="empty-icon">—</div>

                                        <strong>
                                            Data kategori tidak ditemukan
                                        </strong>

                                        <span>
                                            Belum ada kategori atau pencarian
                                            tidak menemukan hasil.
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
            <div class="modal">
                <div class="modal-header">
                    <div>
                        <p class="eyebrow">
                            {{ editMode ? "EDIT DATA" : "DATA BARU" }}
                        </p>

                        <h2>
                            {{ editMode ? "Edit Kategori" : "Tambah Kategori" }}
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

                <form @submit.prevent="submit">
                    <div class="form-group">
                        <label>
                            Nama Kategori
                            <span>*</span>
                        </label>

                        <input
                            v-model="form.nama_kategori"
                            type="text"
                            placeholder="Contoh: Elektronik"
                            autocomplete="off"
                        />

                        <small v-if="form.errors.nama_kategori" class="error">
                            {{ form.errors.nama_kategori }}
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>

                        <textarea
                            v-model="form.deskripsi"
                            rows="4"
                            placeholder="Masukkan deskripsi kategori..."
                        ></textarea>

                        <small v-if="form.errors.deskripsi" class="error">
                            {{ form.errors.deskripsi }}
                        </small>
                    </div>

                    <div class="modal-actions">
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
                                      : "Simpan Kategori"
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
* {
    box-sizing: border-box;
}

.page {
    padding: 30px;
    min-height: 100vh;
    background: #f8f4f5;
}

.page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.eyebrow {
    margin: 0 0 6px;
    color: #8f263f;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

h1 {
    margin: 0;
    color: #42101d;
    font-size: 27px;
    font-weight: 800;
}

.subtitle {
    margin: 7px 0 0;
    color: #806871;
    font-size: 13px;
}

.btn-primary {
    border: 0;
    padding: 11px 17px;
    border-radius: 10px;
    background: #6f172d;
    color: white;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.btn-primary:hover {
    background: #571124;
}

.btn-primary span {
    margin-right: 7px;
    font-size: 16px;
}

.toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 15px;
}

.search-box {
    width: 340px;
    height: 42px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 13px;
    border: 1px solid #eadde1;
    border-radius: 10px;
    background: white;
}

.search-box svg {
    width: 18px;
    height: 18px;
    color: #9d7d87;
    flex-shrink: 0;
}

.search-box input {
    width: 100%;
    border: 0;
    outline: 0;
    background: transparent;
    color: #42101d;
    font-size: 12px;
}

.total-data {
    color: #806871;
    font-size: 12px;
}

.card {
    overflow: hidden;
    border: 1px solid #eadde1;
    border-radius: 14px;
    background: white;
    box-shadow: 0 8px 25px rgba(74, 18, 33, 0.05);
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #faf6f7;
}

th {
    padding: 14px 17px;
    border-bottom: 1px solid #eadde1;
    color: #80616b;
    font-size: 10px;
    font-weight: 800;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: 0.7px;
}

td {
    padding: 15px 17px;
    border-bottom: 1px solid #f0e7e9;
    color: #51222e;
    font-size: 12px;
}

tbody tr:last-child td {
    border-bottom: 0;
}

.number {
    color: #9a7780;
    font-weight: 700;
}

.category-name {
    display: flex;
    align-items: center;
    gap: 10px;
}

.category-icon {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #f5e4e8;
    color: #771d35;
    font-size: 13px;
    font-weight: 800;
}

.category-name strong {
    color: #42101d;
    font-size: 12px;
}

.description {
    color: #806871;
}

.actions {
    display: flex;
    gap: 7px;
}

.btn-edit,
.btn-delete {
    padding: 7px 10px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.btn-edit {
    border: 1px solid #dec0c8;
    background: #fff;
    color: #741d35;
}

.btn-delete {
    border: 1px solid #e5c3ca;
    background: #fff7f8;
    color: #a22a43;
}

.btn-edit:hover,
.btn-delete:hover {
    opacity: 0.75;
}

.empty {
    min-height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 7px;
}

.empty-icon {
    margin-bottom: 5px;
    color: #b28d97;
    font-size: 30px;
}

.empty strong {
    color: #5b303b;
    font-size: 13px;
}

.empty span {
    color: #9a7d85;
    font-size: 11px;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(45, 8, 18, 0.55);
}

.modal {
    width: 100%;
    max-width: 500px;
    padding: 24px;
    border-radius: 16px;
    background: white;
    box-shadow: 0 25px 70px rgba(38, 7, 16, 0.25);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
}

.modal-header h2 {
    margin: 0;
    color: #42101d;
    font-size: 20px;
    font-weight: 800;
}

.close-button {
    width: 32px;
    height: 32px;
    border: 0;
    border-radius: 8px;
    background: #f7edef;
    color: #6f172d;
    font-size: 21px;
    cursor: pointer;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #54222e;
    font-size: 11px;
    font-weight: 700;
}

.form-group label span {
    color: #a22a43;
}

.form-group input,
.form-group textarea {
    width: 100%;
    border: 1px solid #dfd0d4;
    border-radius: 9px;
    outline: none;
    padding: 11px 12px;
    color: #42101d;
    background: white;
    font-family: inherit;
    font-size: 12px;
    transition: 0.2s;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #8f263f;
    box-shadow: 0 0 0 3px rgba(143, 38, 63, 0.08);
}

.form-group textarea {
    resize: vertical;
}

.error {
    display: block;
    margin-top: 5px;
    color: #b4233f;
    font-size: 10px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    margin-top: 25px;
}

.btn-cancel {
    border: 1px solid #dfd0d4;
    padding: 11px 16px;
    border-radius: 9px;
    background: white;
    color: #6e5059;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.btn-primary:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

@media (max-width: 700px) {
    .page {
        padding: 20px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .search-box {
        width: 100%;
    }
}
</style>
