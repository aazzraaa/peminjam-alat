<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import { router, useForm } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const props = defineProps({
    users: {
        type: Array,
        default: () => [],
    },
});

const showModal = ref(false);
const editingUser = ref(null);
const search = ref("");

const form = useForm({
    nama: "",
    username: "",
    password: "",
    role: "peminjam",
    status: "aktif",
});

const filteredUsers = computed(() => {
    const keyword = search.value.toLowerCase().trim();

    if (!keyword) {
        return props.users;
    }

    return props.users.filter((user) => {
        return (
            user.nama?.toLowerCase().includes(keyword) ||
            user.username?.toLowerCase().includes(keyword) ||
            user.role?.toLowerCase().includes(keyword) ||
            user.status?.toLowerCase().includes(keyword)
        );
    });
});

const openCreate = () => {
    editingUser.value = null;

    form.reset();

    form.nama = "";
    form.username = "";
    form.password = "";
    form.role = "peminjam";
    form.status = "aktif";

    form.clearErrors();

    showModal.value = true;
};

const openEdit = (user) => {
    editingUser.value = user;

    form.nama = user.nama;
    form.username = user.username;
    form.password = "";
    form.role = user.role;
    form.status = user.status;

    form.clearErrors();

    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingUser.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editingUser.value) {
        form.put(route("admin.users.update", editingUser.value.id_user), {
            preserveScroll: true,
            onSuccess: () => {
                closeModal();
            },
        });

        return;
    }

    form.post(route("admin.users.store"), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
        },
    });
};

const deleteUser = (user) => {
    if (confirm(`Hapus user "${user.nama}"?`)) {
        router.delete(route("admin.users.destroy", user.id_user), {
            preserveScroll: true,
        });
    }
};

const roleLabel = (role) => {
    const labels = {
        admin: "Admin",
        petugas: "Petugas",
        peminjam: "Peminjam",
    };

    return labels[role] || role;
};
</script>

<template>
    <AdminLayout>
        <!-- HEADER -->

        <div class="page-header">
            <div>
                <p class="page-label">MANAJEMEN SISTEM</p>

                <h1>Data User</h1>

                <p class="page-description">
                    Kelola akun pengguna dan hak akses sistem.
                </p>
            </div>

            <button type="button" class="btn-primary" @click="openCreate">
                <svg viewBox="0 0 24 24" fill="none">
                    <path
                        d="M12 5V19"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    />

                    <path
                        d="M5 12H19"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    />
                </svg>

                Tambah User
            </button>
        </div>

        <!-- CONTENT -->

        <div class="content-card">
            <!-- TOOLBAR -->

            <div class="toolbar">
                <div class="toolbar-title">
                    <h2>Daftar Pengguna</h2>

                    <span class="total-badge">
                        {{ filteredUsers.length }} User
                    </span>
                </div>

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
                            d="M20 20L16 16"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />
                    </svg>

                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari user..."
                    />
                </div>
            </div>

            <!-- TABLE -->

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th width="70">No</th>

                            <th>Nama</th>

                            <th>Username</th>

                            <th>Role</th>

                            <th>Status</th>

                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="(user, index) in filteredUsers"
                            :key="user.id_user"
                        >
                            <td class="number">
                                {{ index + 1 }}
                            </td>

                            <td>
                                <div class="user-cell">
                                    <div class="avatar">
                                        {{
                                            user.nama?.charAt(0)?.toUpperCase()
                                        }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ user.nama }}
                                        </strong>

                                        <span> ID #{{ user.id_user }} </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="username">
                                    {{ user.username }}
                                </span>
                            </td>

                            <td>
                                <span class="role-badge" :class="user.role">
                                    {{ roleLabel(user.role) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge" :class="user.status">
                                    <span class="status-dot"></span>

                                    {{
                                        user.status === "aktif"
                                            ? "Aktif"
                                            : "Nonaktif"
                                    }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="action edit"
                                        title="Edit"
                                        @click="openEdit(user)"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M12 20H21"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                            />

                                            <path
                                                d="M16.5 3.5C17.33 2.67 18.67 2.67 19.5 3.5C20.33 4.33 20.33 5.67 19.5 6.5L8 18L3 19L4 14L16.5 3.5Z"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linejoin="round"
                                            />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="action delete"
                                        title="Hapus"
                                        @click="deleteUser(user)"
                                    >
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M4 7H20"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                            />

                                            <path
                                                d="M10 11V17"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                            />

                                            <path
                                                d="M14 11V17"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                            />

                                            <path
                                                d="M6 7L7 20H17L18 7"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linejoin="round"
                                            />

                                            <path
                                                d="M9 7V4H15V7"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linejoin="round"
                                            />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- EMPTY -->

                        <tr v-if="filteredUsers.length === 0">
                            <td colspan="6" class="empty-state">
                                <div class="empty-icon">
                                    <svg viewBox="0 0 24 24" fill="none">
                                        <circle
                                            cx="11"
                                            cy="11"
                                            r="7"
                                            stroke="currentColor"
                                            stroke-width="1.7"
                                        />

                                        <path
                                            d="M20 20L16 16"
                                            stroke="currentColor"
                                            stroke-width="1.7"
                                            stroke-linecap="round"
                                        />
                                    </svg>
                                </div>

                                <strong> Data tidak ditemukan </strong>

                                <span>
                                    Tidak ada user yang sesuai dengan pencarian.
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- =========================================
             MODAL
        ========================================== -->

        <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
            <div class="modal">
                <!-- MODAL HEADER -->

                <div class="modal-header">
                    <div>
                        <p class="modal-label">
                            {{ editingUser ? "EDIT DATA" : "DATA BARU" }}
                        </p>

                        <h2>
                            {{ editingUser ? "Edit User" : "Tambah User" }}
                        </h2>
                    </div>

                    <button
                        type="button"
                        class="close-button"
                        @click="closeModal"
                    >
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 6L18 18"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            />

                            <path
                                d="M18 6L6 18"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                            />
                        </svg>
                    </button>
                </div>

                <!-- FORM -->

                <form @submit.prevent="submit">
                    <div class="modal-body">
                        <!-- NAMA -->

                        <div class="form-group">
                            <label> Nama Lengkap </label>

                            <input
                                v-model="form.nama"
                                type="text"
                                placeholder="Masukkan nama lengkap"
                            />

                            <span v-if="form.errors.nama" class="error">
                                {{ form.errors.nama }}
                            </span>
                        </div>

                        <!-- USERNAME -->

                        <div class="form-group">
                            <label> Username </label>

                            <input
                                v-model="form.username"
                                type="text"
                                placeholder="Masukkan username"
                            />

                            <span v-if="form.errors.username" class="error">
                                {{ form.errors.username }}
                            </span>
                        </div>

                        <!-- ROLE -->

                        <div class="form-row">
                            <div class="form-group">
                                <label> Role </label>

                                <select v-model="form.role">
                                    <option value="peminjam">Peminjam</option>

                                    <option value="petugas">Petugas</option>

                                    <option value="admin">Admin</option>
                                </select>

                                <span v-if="form.errors.role" class="error">
                                    {{ form.errors.role }}
                                </span>
                            </div>

                            <!-- STATUS -->

                            <div class="form-group">
                                <label> Status </label>

                                <select v-model="form.status">
                                    <option value="aktif">Aktif</option>

                                    <option value="nonaktif">Nonaktif</option>
                                </select>

                                <span v-if="form.errors.status" class="error">
                                    {{ form.errors.status }}
                                </span>
                            </div>
                        </div>

                        <!-- PASSWORD -->

                        <div class="form-group">
                            <label>
                                Password
                                <span v-if="editingUser">
                                    (kosongkan jika tidak diubah)
                                </span>
                            </label>

                            <input
                                v-model="form.password"
                                type="password"
                                :placeholder="
                                    editingUser
                                        ? 'Password baru (opsional)'
                                        : 'Masukkan password'
                                "
                            />

                            <span v-if="form.errors.password" class="error">
                                {{ form.errors.password }}
                            </span>
                        </div>
                    </div>

                    <!-- FOOTER -->

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn-secondary"
                            @click="closeModal"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="btn-primary modal-submit"
                            :disabled="form.processing"
                        >
                            {{
                                form.processing
                                    ? "Menyimpan..."
                                    : editingUser
                                      ? "Simpan Perubahan"
                                      : "Tambah User"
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

/* =========================================
   PAGE HEADER
========================================= */

.page-header {
    display: flex;

    align-items: flex-end;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 25px;
}

.page-label {
    color: #7b2738;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 1.6px;

    margin: 0 0 6px;
}

.page-header h1 {
    color: #3b0a16;

    font-size: 25px;

    font-weight: 750;

    letter-spacing: -0.6px;

    margin: 0;
}

.page-description {
    color: #8c777e;

    font-size: 12px;

    margin: 7px 0 0;
}

/* =========================================
   BUTTON
========================================= */

.btn-primary {
    border: none;

    background: linear-gradient(135deg, #4a0b19, #71182b);

    color: #fff;

    height: 42px;

    padding: 0 17px;

    border-radius: 9px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    font-size: 11px;

    font-weight: 700;

    cursor: pointer;

    box-shadow: 0 5px 14px rgba(74, 11, 25, 0.16);

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.btn-primary:hover {
    transform: translateY(-1px);

    box-shadow: 0 8px 18px rgba(74, 11, 25, 0.22);
}

.btn-primary svg {
    width: 16px;
    height: 16px;
}

/* =========================================
   CONTENT CARD
========================================= */

.content-card {
    background: #fff;

    border: 1px solid #eee4e6;

    border-radius: 15px;

    overflow: hidden;

    box-shadow: 0 5px 18px rgba(59, 10, 22, 0.035);
}

/* =========================================
   TOOLBAR
========================================= */

.toolbar {
    min-height: 78px;

    padding: 15px 21px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    border-bottom: 1px solid #eee7e8;
}

.toolbar-title {
    display: flex;

    align-items: center;

    gap: 10px;
}

.toolbar-title h2 {
    color: #4a121e;

    font-size: 14px;

    font-weight: 750;

    margin: 0;
}

.total-badge {
    padding: 4px 8px;

    background: #f5e8eb;

    color: #70182b;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;
}

/* SEARCH */

.search-box {
    width: 230px;

    height: 36px;

    border: 1px solid #e7dcdf;

    border-radius: 8px;

    display: flex;

    align-items: center;

    gap: 8px;

    padding: 0 11px;

    background: #fff;

    transition: border-color 0.2s ease;
}

.search-box:focus-within {
    border-color: #8a3144;
}

.search-box svg {
    width: 16px;
    height: 16px;

    color: #9b858c;

    flex-shrink: 0;
}

.search-box input {
    width: 100%;

    border: none;

    outline: none;

    color: #4a121e;

    font-size: 11px;

    background: transparent;
}

.search-box input::placeholder {
    color: #ad9ca1;
}

/* =========================================
   TABLE
========================================= */

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;

    border-collapse: collapse;
}

thead {
    background: #fbf8f8;
}

th {
    color: #806b72;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 0.5px;

    text-transform: uppercase;

    text-align: left;

    padding: 14px 17px;

    border-bottom: 1px solid #eee7e8;
}

td {
    color: #5d464d;

    font-size: 11px;

    padding: 14px 17px;

    border-bottom: 1px solid #f2eced;

    vertical-align: middle;
}

tbody tr:hover {
    background: #fdfafb;
}

tbody tr:last-child td {
    border-bottom: none;
}

.number {
    color: #a08d93;

    text-align: center;
}

/* USER CELL */

.user-cell {
    display: flex;

    align-items: center;

    gap: 10px;
}

.avatar {
    width: 34px;
    height: 34px;

    border-radius: 9px;

    background: linear-gradient(135deg, #f2dfe4, #e9cdd4);

    color: #68172a;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 11px;

    font-weight: 800;

    flex-shrink: 0;
}

.user-cell strong {
    display: block;

    color: #4a121e;

    font-size: 11px;

    font-weight: 700;
}

.user-cell span {
    display: block;

    color: #a18f95;

    font-size: 9px;

    margin-top: 3px;
}

.username {
    color: #705860;

    font-family: Consolas, monospace;

    font-size: 10px;
}

/* =========================================
   ROLE
========================================= */

.role-badge {
    display: inline-flex;

    align-items: center;

    padding: 5px 9px;

    border-radius: 6px;

    font-size: 9px;

    font-weight: 700;
}

.role-badge.admin {
    background: #f3e1e5;

    color: #681426;
}

.role-badge.petugas {
    background: #f3e9df;

    color: #75452b;
}

.role-badge.peminjam {
    background: #eee9f0;

    color: #60486a;
}

/* =========================================
   STATUS
========================================= */

.status-badge {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 5px 9px;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;
}

.status-badge.aktif {
    background: #e9f4ed;

    color: #2f6842;
}

.status-badge.nonaktif {
    background: #f5e8e9;

    color: #8a3d47;
}

.status-dot {
    width: 5px;
    height: 5px;

    border-radius: 50%;

    background: currentColor;
}

/* =========================================
   ACTION
========================================= */

.action-buttons {
    display: flex;

    align-items: center;

    gap: 6px;
}

.action {
    width: 31px;
    height: 31px;

    border: none;

    border-radius: 7px;

    display: flex;

    align-items: center;
    justify-content: center;

    cursor: pointer;

    transition: 0.2s;
}

.action svg {
    width: 15px;
    height: 15px;
}

.action.edit {
    background: #f3e7ea;

    color: #72192c;
}

.action.edit:hover {
    background: #e9d6db;
}

.action.delete {
    background: #f7eeee;

    color: #9a3847;
}

.action.delete:hover {
    background: #f0dfe1;
}

/* =========================================
   EMPTY
========================================= */

.empty-state {
    text-align: center;

    padding: 55px 20px !important;
}

.empty-icon {
    width: 45px;
    height: 45px;

    margin: 0 auto 11px;

    border-radius: 50%;

    background: #f5e9eb;

    color: #7b2738;

    display: flex;

    align-items: center;
    justify-content: center;
}

.empty-icon svg {
    width: 21px;
    height: 21px;
}

.empty-state strong {
    display: block;

    color: #5d4249;

    font-size: 12px;
}

.empty-state span {
    display: block;

    color: #a18f95;

    font-size: 10px;

    margin-top: 5px;
}

/* =========================================
   MODAL
========================================= */

.modal-overlay {
    position: fixed;

    inset: 0;

    z-index: 100;

    background: rgba(38, 10, 17, 0.55);

    backdrop-filter: blur(3px);

    display: flex;

    align-items: center;
    justify-content: center;

    padding: 20px;
}

.modal {
    width: 100%;

    max-width: 510px;

    background: #fff;

    border-radius: 16px;

    overflow: hidden;

    box-shadow: 0 25px 60px rgba(40, 8, 16, 0.25);

    animation: modalIn 0.2s ease;
}

@keyframes modalIn {
    from {
        opacity: 0;
        transform: translateY(10px) scale(0.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* MODAL HEADER */

.modal-header {
    padding: 22px 24px;

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    border-bottom: 1px solid #eee7e8;
}

.modal-label {
    color: #7b2738;

    font-size: 8px;

    font-weight: 800;

    letter-spacing: 1.5px;

    margin: 0 0 5px;
}

.modal-header h2 {
    color: #3b0a16;

    font-size: 18px;

    font-weight: 750;

    margin: 0;
}

.close-button {
    width: 32px;
    height: 32px;

    border: none;

    background: #f7f1f2;

    color: #765861;

    border-radius: 8px;

    cursor: pointer;

    display: flex;

    align-items: center;
    justify-content: center;
}

.close-button:hover {
    background: #eee2e5;

    color: #4a121e;
}

.close-button svg {
    width: 16px;
    height: 16px;
}

/* MODAL BODY */

.modal-body {
    padding: 23px 24px;
}

.form-group {
    margin-bottom: 17px;
}

.form-row {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 14px;
}

.form-group label {
    display: block;

    color: #5e444c;

    font-size: 10px;

    font-weight: 700;

    margin-bottom: 7px;
}

.form-group label span {
    color: #9c8b90;

    font-weight: 500;
}

.form-group input,
.form-group select {
    width: 100%;

    height: 40px;

    padding: 0 11px;

    border: 1px solid #e4dadd;

    border-radius: 8px;

    outline: none;

    background: #fff;

    color: #4a121e;

    font-family: inherit;

    font-size: 11px;

    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #7b2738;

    box-shadow: 0 0 0 3px rgba(123, 39, 56, 0.08);
}

.form-group input::placeholder {
    color: #ad9ca1;
}

.error {
    display: block;

    color: #b13a4a;

    font-size: 9px;

    margin-top: 5px;
}

/* MODAL FOOTER */

.modal-footer {
    padding: 15px 24px;

    background: #fcfafa;

    border-top: 1px solid #eee7e8;

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 9px;
}

.btn-secondary {
    height: 40px;

    padding: 0 16px;

    border: 1px solid #e2d7da;

    border-radius: 8px;

    background: #fff;

    color: #6c555c;

    font-size: 10px;

    font-weight: 700;

    cursor: pointer;
}

.btn-secondary:hover {
    background: #f9f5f6;
}

.modal-submit {
    height: 40px;

    font-size: 10px;
}

.modal-submit:disabled {
    opacity: 0.6;

    cursor: not-allowed;

    transform: none;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 800px) {
    .page-header {
        align-items: flex-start;

        flex-direction: column;
    }

    .toolbar {
        align-items: flex-start;

        flex-direction: column;
    }

    .search-box {
        width: 100%;
    }
}

@media (max-width: 600px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .modal {
        max-height: 90vh;

        overflow-y: auto;
    }
}
</style>
