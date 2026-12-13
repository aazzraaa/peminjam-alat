<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { router, useForm } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const props = defineProps({
    alat: {
        type: Array,
        default: () => [],
    },

    kategori: {
        type: Array,
        default: () => [],
    },
});

const search = ref("");
const filterKategori = ref("");
const filterKondisi = ref("");

const showModal = ref(false);
const editMode = ref(false);
const selectedAlat = ref(null);

const imagePreview = ref(null);

const form = useForm({
    id_kategori: "",
    kode_alat: "",
    nama_alat: "",
    jumlah: 1,
    kondisi: "baik",
    deskripsi: "",

    gambar_url: "",
    gambar_file: null,

    // Digunakan untuk Laravel method spoofing
    _method: null,
});

/*
|--------------------------------------------------------------------------
| FILTER DATA
|--------------------------------------------------------------------------
*/

const filteredAlat = computed(() => {
    const keyword = search.value.toLowerCase().trim();

    return props.alat.filter((item) => {
        const matchesSearch =
            !keyword ||
            item.kode_alat?.toLowerCase().includes(keyword) ||
            item.nama_alat?.toLowerCase().includes(keyword);

        const matchesKategori =
            !filterKategori.value ||
            String(item.id_kategori) === String(filterKategori.value);

        const matchesKondisi =
            !filterKondisi.value || item.kondisi === filterKondisi.value;

        return matchesSearch && matchesKategori && matchesKondisi;
    });
});

/*
|--------------------------------------------------------------------------
| KONDISI
|--------------------------------------------------------------------------
*/

const getKondisiLabel = (kondisi) => {
    const labels = {
        baik: "Baik",
        rusak_ringan: "Rusak Ringan",
        rusak_berat: "Rusak Berat",
    };

    return labels[kondisi] || kondisi;
};

const getKondisiClass = (kondisi) => {
    return (
        {
            baik: "condition-good",
            rusak_ringan: "condition-light",
            rusak_berat: "condition-heavy",
        }[kondisi] || ""
    );
};

/*
|--------------------------------------------------------------------------
| GAMBAR
|--------------------------------------------------------------------------
*/

const getImageUrl = (gambar) => {
    if (!gambar) {
        return null;
    }

    if (gambar.startsWith("http://") || gambar.startsWith("https://")) {
        return gambar;
    }

    return `/storage/${gambar}`;
};

/*
|--------------------------------------------------------------------------
| TAMBAH DATA
|--------------------------------------------------------------------------
*/

const openAddModal = () => {
    editMode.value = false;
    selectedAlat.value = null;

    imagePreview.value = null;

    form.reset();

    form.id_kategori = "";
    form.kode_alat = "";
    form.nama_alat = "";
    form.jumlah = 1;
    form.kondisi = "baik";
    form.deskripsi = "";

    form.gambar_url = "";
    form.gambar_file = null;

    // Tambah = POST biasa
    form._method = null;

    form.clearErrors();

    showModal.value = true;
};

/*
|--------------------------------------------------------------------------
| EDIT DATA
|--------------------------------------------------------------------------
*/

const openEditModal = (item) => {
    editMode.value = true;
    selectedAlat.value = item;

    form.id_kategori = item.id_kategori;
    form.kode_alat = item.kode_alat;
    form.nama_alat = item.nama_alat;
    form.jumlah = item.jumlah;
    form.kondisi = item.kondisi;
    form.deskripsi = item.deskripsi || "";

    /*
    |--------------------------------------------------------------------------
    | Jika gambar lama berupa URL
    |--------------------------------------------------------------------------
    */

    if (item.gambar) {
        if (
            item.gambar.startsWith("http://") ||
            item.gambar.startsWith("https://")
        ) {
            // URL lama dimasukkan kembali ke input
            form.gambar_url = item.gambar;

            // Preview URL lama
            imagePreview.value = item.gambar;
        } else {
            /*
            |--------------------------------------------------------------------------
            | Jika gambar lama merupakan file upload
            |--------------------------------------------------------------------------
            */

            form.gambar_url = "";

            imagePreview.value = getImageUrl(item.gambar);
        }
    } else {
        form.gambar_url = "";
        imagePreview.value = null;
    }

    // Jangan membawa file lama ke form
    form.gambar_file = null;

    // Edit = POST + _method PUT
    form._method = "PUT";

    form.clearErrors();

    showModal.value = true;
};

/*
|--------------------------------------------------------------------------
| TUTUP MODAL
|--------------------------------------------------------------------------
*/

const closeModal = () => {
    showModal.value = false;

    editMode.value = false;
    selectedAlat.value = null;

    imagePreview.value = null;

    form.reset();
    form.clearErrors();

    form._method = null;
};

/*
|--------------------------------------------------------------------------
| PILIH FILE GAMBAR
|--------------------------------------------------------------------------
*/

const handleImageChange = (event) => {
    const file = event.target.files[0];

    if (!file) {
        return;
    }

    form.gambar_file = file;

    // Kalau memilih file, URL tidak digunakan
    form.gambar_url = "";

    // Hapus object URL preview sebelumnya
    if (imagePreview.value && imagePreview.value.startsWith("blob:")) {
        URL.revokeObjectURL(imagePreview.value);
    }

    imagePreview.value = URL.createObjectURL(file);
};

/*
|--------------------------------------------------------------------------
| INPUT URL GAMBAR
|--------------------------------------------------------------------------
*/

const handleUrlChange = () => {
    /*
    |--------------------------------------------------------------------------
    | Jika URL diisi
    |--------------------------------------------------------------------------
    */

    if (form.gambar_url.trim() !== "") {
        // File upload dibatalkan
        form.gambar_file = null;

        // Preview URL baru
        imagePreview.value = form.gambar_url;

        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Jika URL dikosongkan ketika edit
    |--------------------------------------------------------------------------
    | Kembalikan preview gambar lama.
    |--------------------------------------------------------------------------
    */

    if (editMode.value && selectedAlat.value?.gambar) {
        imagePreview.value = getImageUrl(selectedAlat.value.gambar);
    } else {
        imagePreview.value = null;
    }
};

/*
|--------------------------------------------------------------------------
| HAPUS / RESET GAMBAR
|--------------------------------------------------------------------------
*/

const removeImage = () => {
    form.gambar_file = null;
    form.gambar_url = "";

    /*
    |--------------------------------------------------------------------------
    | Untuk data baru
    |--------------------------------------------------------------------------
    */

    if (!editMode.value) {
        imagePreview.value = null;
    } else {
        /*
        |--------------------------------------------------------------------------
        | Untuk edit:
        | gambar lama tetap dipertahankan oleh backend
        |--------------------------------------------------------------------------
        */

        if (selectedAlat.value?.gambar) {
            imagePreview.value = getImageUrl(selectedAlat.value.gambar);
        } else {
            imagePreview.value = null;
        }
    }

    const fileInput = document.getElementById("gambar_file");

    if (fileInput) {
        fileInput.value = "";
    }
};

/*
|--------------------------------------------------------------------------
| SUBMIT
|--------------------------------------------------------------------------
*/

const submit = () => {
    /*
    |--------------------------------------------------------------------------
    | TAMBAH DATA
    |--------------------------------------------------------------------------
    */

    if (!editMode.value) {
        form._method = null;

        form.post(route("admin.alat.store"), {
            forceFormData: true,
            preserveScroll: true,

            onSuccess: () => {
                closeModal();
            },
        });

        return;
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT DATA
    |--------------------------------------------------------------------------
    |
    | Menggunakan POST + _method PUT.
    | Ini lebih aman untuk multipart/form-data.
    |
    |--------------------------------------------------------------------------
    */

    form._method = "PUT";

    form.post(route("admin.alat.update", selectedAlat.value.id_alat), {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            closeModal();
        },
    });
};

/*
|--------------------------------------------------------------------------
| HAPUS DATA
|--------------------------------------------------------------------------
*/

const deleteAlat = (item) => {
    const confirmed = window.confirm(`Hapus alat "${item.nama_alat}"?`);

    if (!confirmed) {
        return;
    }

    router.delete(route("admin.alat.destroy", item.id_alat), {
        preserveScroll: true,
    });
};

/*
|--------------------------------------------------------------------------
| RESET FILTER
|--------------------------------------------------------------------------
*/

const resetFilter = () => {
    search.value = "";
    filterKategori.value = "";
    filterKondisi.value = "";
};
</script>

<template>
    <AdminLayout>
        <div class="page">
            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <p class="eyebrow">MASTER DATA</p>

                    <h1>Data Alat</h1>

                    <p class="subtitle">
                        Kelola seluruh alat yang tersedia dalam sistem.
                    </p>
                </div>

                <button type="button" class="btn-primary" @click="openAddModal">
                    <span>+</span>
                    Tambah Alat
                </button>
            </div>

            <!-- FILTER -->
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
                        placeholder="Cari kode atau nama alat..."
                    />
                </div>

                <select v-model="filterKategori">
                    <option value="">Semua Kategori</option>

                    <option
                        v-for="item in kategori"
                        :key="item.id_kategori"
                        :value="item.id_kategori"
                    >
                        {{ item.nama_kategori }}
                    </option>
                </select>

                <select v-model="filterKondisi">
                    <option value="">Semua Kondisi</option>

                    <option value="baik">Baik</option>

                    <option value="rusak_ringan">Rusak Ringan</option>

                    <option value="rusak_berat">Rusak Berat</option>
                </select>

                <button
                    v-if="search || filterKategori || filterKondisi"
                    type="button"
                    class="btn-reset"
                    @click="resetFilter"
                >
                    Reset
                </button>
            </div>

            <!-- INFO -->
            <div class="table-info">
                Menampilkan
                <strong>
                    {{ filteredAlat.length }}
                </strong>
                dari
                <strong>
                    {{ alat.length }}
                </strong>
                data alat
            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th width="55">No</th>
                                <th width="85">Gambar</th>
                                <th>Kode</th>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Tersedia</th>
                                <th>Kondisi</th>
                                <th width="145">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(item, index) in filteredAlat"
                                :key="item.id_alat"
                            >
                                <td>
                                    <span class="number">
                                        {{ index + 1 }}
                                    </span>
                                </td>

                                <!-- GAMBAR -->
                                <td>
                                    <div class="table-image">
                                        <img
                                            v-if="item.gambar"
                                            :src="getImageUrl(item.gambar)"
                                            :alt="item.nama_alat"
                                            @error="
                                                $event.target.style.display =
                                                    'none'
                                            "
                                        />

                                        <span v-else>
                                            {{
                                                item.nama_alat
                                                    ?.charAt(0)
                                                    ?.toUpperCase()
                                            }}
                                        </span>
                                    </div>
                                </td>

                                <!-- KODE -->
                                <td>
                                    <span class="code">
                                        {{ item.kode_alat }}
                                    </span>
                                </td>

                                <!-- NAMA -->
                                <td>
                                    <div class="tool-name">
                                        <div>
                                            <strong>
                                                {{ item.nama_alat }}
                                            </strong>

                                            <span v-if="item.deskripsi">
                                                {{ item.deskripsi }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <!-- KATEGORI -->
                                <td>
                                    <span class="category-badge">
                                        {{
                                            item.kategori?.nama_kategori || "-"
                                        }}
                                    </span>
                                </td>

                                <!-- JUMLAH -->
                                <td>
                                    <strong>
                                        {{ item.jumlah }}
                                    </strong>
                                </td>

                                <!-- TERSEDIA -->
                                <td>
                                    <span
                                        class="stock"
                                        :class="{
                                            'stock-empty': item.tersedia === 0,

                                            'stock-low':
                                                item.tersedia > 0 &&
                                                item.tersedia <= 2,
                                        }"
                                    >
                                        {{ item.tersedia }}
                                    </span>
                                </td>

                                <!-- KONDISI -->
                                <td>
                                    <span
                                        class="condition"
                                        :class="getKondisiClass(item.kondisi)"
                                    >
                                        {{ getKondisiLabel(item.kondisi) }}
                                    </span>
                                </td>

                                <!-- AKSI -->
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
                                            @click="deleteAlat(item)"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- EMPTY -->
                            <tr v-if="filteredAlat.length === 0">
                                <td colspan="9">
                                    <div class="empty">
                                        <div class="empty-icon">—</div>

                                        <strong>
                                            Data alat tidak ditemukan
                                        </strong>

                                        <span>
                                            Belum ada data alat atau filter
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
                <!-- MODAL HEADER -->
                <div class="modal-header">
                    <div>
                        <p class="eyebrow">
                            {{ editMode ? "EDIT DATA" : "DATA BARU" }}
                        </p>

                        <h2>
                            {{
                                editMode ? "Edit Data Alat" : "Tambah Data Alat"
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

                <form @submit.prevent="submit" enctype="multipart/form-data">
                    <!-- KODE + KATEGORI -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>
                                Kode Alat
                                <span>*</span>
                            </label>

                            <input
                                v-model="form.kode_alat"
                                type="text"
                                placeholder="Contoh: ALT-001"
                                autocomplete="off"
                            />

                            <small v-if="form.errors.kode_alat" class="error">
                                {{ form.errors.kode_alat }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Kategori
                                <span>*</span>
                            </label>

                            <select v-model="form.id_kategori">
                                <option value="" disabled>
                                    Pilih kategori
                                </option>

                                <option
                                    v-for="item in kategori"
                                    :key="item.id_kategori"
                                    :value="item.id_kategori"
                                >
                                    {{ item.nama_kategori }}
                                </option>
                            </select>

                            <small v-if="form.errors.id_kategori" class="error">
                                {{ form.errors.id_kategori }}
                            </small>
                        </div>
                    </div>

                    <!-- NAMA -->
                    <div class="form-group">
                        <label>
                            Nama Alat
                            <span>*</span>
                        </label>

                        <input
                            v-model="form.nama_alat"
                            type="text"
                            placeholder="Contoh: Multimeter Digital"
                            autocomplete="off"
                        />

                        <small v-if="form.errors.nama_alat" class="error">
                            {{ form.errors.nama_alat }}
                        </small>
                    </div>

                    <!-- JUMLAH + KONDISI -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>
                                Jumlah
                                <span>*</span>
                            </label>

                            <input
                                v-model.number="form.jumlah"
                                type="number"
                                min="1"
                            />

                            <small v-if="form.errors.jumlah" class="error">
                                {{ form.errors.jumlah }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label>
                                Kondisi
                                <span>*</span>
                            </label>

                            <select v-model="form.kondisi">
                                <option value="baik">Baik</option>

                                <option value="rusak_ringan">
                                    Rusak Ringan
                                </option>

                                <option value="rusak_berat">Rusak Berat</option>
                            </select>

                            <small v-if="form.errors.kondisi" class="error">
                                {{ form.errors.kondisi }}
                            </small>
                        </div>
                    </div>

                    <!-- GAMBAR -->
                    <div class="form-group">
                        <label> Gambar Alat </label>

                        <div class="image-upload-box">
                            <!-- PREVIEW -->
                            <div v-if="imagePreview" class="image-preview">
                                <img
                                    :src="imagePreview"
                                    alt="Preview gambar alat"
                                    @error="imagePreview = null"
                                />

                                <button
                                    type="button"
                                    class="remove-image"
                                    @click="removeImage"
                                >
                                    ×
                                </button>
                            </div>

                            <!-- PLACEHOLDER -->
                            <div v-else class="image-placeholder">
                                <div class="upload-icon">↑</div>

                                <strong> Pilih gambar alat </strong>

                                <span>
                                    JPG, JPEG, PNG, WEBP maksimal 2 MB
                                </span>
                            </div>

                            <!-- FILE INPUT -->
                            <input
                                id="gambar_file"
                                type="file"
                                accept="
                                    .jpg,
                                    .jpeg,
                                    .png,
                                    .webp,
                                    image/jpeg,
                                    image/png,
                                    image/webp
                                "
                                @change="handleImageChange"
                            />
                        </div>

                        <small v-if="form.errors.gambar_file" class="error">
                            {{ form.errors.gambar_file }}
                        </small>

                        <!-- URL -->
                        <div class="image-divider">
                            <span> atau gunakan URL gambar </span>
                        </div>

                        <input
                            v-model="form.gambar_url"
                            type="url"
                            placeholder="https://contoh.com/gambar-alat.jpg"
                            @input="handleUrlChange"
                        />

                        <small v-if="form.errors.gambar_url" class="error">
                            {{ form.errors.gambar_url }}
                        </small>
                    </div>

                    <!-- DESKRIPSI -->
                    <div class="form-group">
                        <label> Deskripsi </label>

                        <textarea
                            v-model="form.deskripsi"
                            rows="3"
                            placeholder="Masukkan deskripsi alat..."
                        ></textarea>

                        <small v-if="form.errors.deskripsi" class="error">
                            {{ form.errors.deskripsi }}
                        </small>
                    </div>

                    <!-- ACTION -->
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
                                      : "Simpan Alat"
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
    min-height: 100vh;
    padding: 30px;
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
    gap: 10px;
    margin-bottom: 10px;
}

.search-box {
    width: 330px;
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

.toolbar select {
    height: 42px;
    min-width: 155px;
    padding: 0 11px;
    border: 1px solid #eadde1;
    border-radius: 10px;
    outline: none;
    background: white;
    color: #5e3a45;
    font-size: 11px;
}

.btn-reset {
    height: 42px;
    padding: 0 13px;
    border: 1px solid #dec0c8;
    border-radius: 10px;
    background: white;
    color: #771d35;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.table-info {
    margin: 12px 2px;
    color: #92747d;
    font-size: 11px;
}

.table-info strong {
    color: #5e2936;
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
    padding: 14px 13px;
    border-bottom: 1px solid #eadde1;
    color: #80616b;
    font-size: 9px;
    font-weight: 800;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

td {
    padding: 14px 13px;
    border-bottom: 1px solid #f0e7e9;
    color: #51222e;
    font-size: 11px;
    vertical-align: middle;
}

tbody tr:last-child td {
    border-bottom: 0;
}

.number {
    color: #9a7780;
    font-weight: 700;
}

.code {
    display: inline-block;
    padding: 5px 7px;
    border-radius: 6px;
    background: #f7ecef;
    color: #771d35;
    font-size: 10px;
    font-weight: 800;
}

/* GAMBAR TABEL */

.table-image {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1px solid #eadde1;
    border-radius: 9px;
    background: #f7ecef;
    color: #771d35;
    font-size: 14px;
    font-weight: 800;
}

.table-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tool-name {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 190px;
}

.tool-name strong {
    display: block;
    color: #42101d;
    font-size: 11px;
}

.tool-name span {
    display: block;
    max-width: 160px;
    margin-top: 3px;
    overflow: hidden;
    color: #9a7d85;
    font-size: 9px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.category-badge {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 7px;
    background: #faf0f2;
    color: #762039;
    font-size: 9px;
    font-weight: 700;
}

.stock {
    color: #4b7a5b;
    font-weight: 800;
}

.stock-low {
    color: #a26a1c;
}

.stock-empty {
    color: #ad2944;
}

.condition {
    display: inline-block;
    padding: 5px 8px;
    border-radius: 7px;
    font-size: 9px;
    font-weight: 700;
}

.condition-good {
    background: #edf7ef;
    color: #39704a;
}

.condition-light {
    background: #fff6e8;
    color: #9a681c;
}

.condition-heavy {
    background: #fdecef;
    color: #a62943;
}

.actions {
    display: flex;
    gap: 6px;
}

.btn-edit,
.btn-delete {
    padding: 7px 9px;
    border-radius: 7px;
    font-size: 9px;
    font-weight: 700;
    cursor: pointer;
}

.btn-edit {
    border: 1px solid #dec0c8;
    background: white;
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

/* MODAL */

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
    max-width: 620px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 24px;
    border-radius: 16px;
    background: white;
    box-shadow: 0 25px 70px rgba(38, 7, 16, 0.25);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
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

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.form-group {
    margin-bottom: 17px;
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
.form-group select,
.form-group textarea {
    width: 100%;
    border: 1px solid #dfd0d4;
    border-radius: 9px;
    outline: none;
    padding: 10px 11px;
    color: #42101d;
    background: white;
    font-family: inherit;
    font-size: 12px;
    transition: 0.2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #8f263f;
    box-shadow: 0 0 0 3px rgba(143, 38, 63, 0.08);
}

.form-group textarea {
    resize: vertical;
}

/* UPLOAD GAMBAR */

.image-upload-box {
    position: relative;
    overflow: hidden;
    border: 1px dashed #d9bfc7;
    border-radius: 11px;
    background: #fcf8f9;
}

.image-upload-box input[type="file"] {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.image-placeholder {
    min-height: 145px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 5px;
    pointer-events: none;
}

.upload-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 4px;
    border-radius: 10px;
    background: #f5e4e8;
    color: #771d35;
    font-size: 18px;
    font-weight: 800;
}

.image-placeholder strong {
    color: #5b303b;
    font-size: 12px;
}

.image-placeholder span {
    color: #9a7d85;
    font-size: 9px;
}

.image-preview {
    position: relative;
    height: 190px;
    background: #f8f4f5;
}

.image-preview img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: contain;
}

.remove-image {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 2;
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 8px;
    background: rgba(66, 16, 29, 0.85);
    color: white;
    font-size: 18px;
    cursor: pointer;
}

.image-divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 13px 0;
    color: #a2878e;
    font-size: 10px;
}

.image-divider::before,
.image-divider::after {
    content: "";
    height: 1px;
    flex: 1;
    background: #eadde1;
}

.image-divider span {
    white-space: nowrap;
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
    margin-top: 22px;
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

@media (max-width: 900px) {
    .toolbar {
        align-items: stretch;
        flex-wrap: wrap;
    }

    .search-box {
        width: 100%;
    }
}

@media (max-width: 650px) {
    .page {
        padding: 20px;
    }

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
}
</style>
