<script setup>
import PetugasLayout from "@/Layouts/PetugasLayout.vue";
import { Head, router, usePage } from "@inertiajs/vue3";
import { computed, ref } from "vue";

const props = defineProps({
    peminjaman: {
        type: Array,
        default: () => [],
    },

    riwayat: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();

const selected = ref(null);
const showModal = ref(false);

const form = ref({
    tanggal_kembali: new Date().toISOString().split("T")[0],
    kondisi_kembali: "baik",
    keterangan: "",
});

const flash = computed(() => page.props.flash || {});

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

const openModal = (item) => {
    selected.value = item;

    form.value = {
        tanggal_kembali: new Date().toISOString().split("T")[0],
        kondisi_kembali: "baik",
        keterangan: "",
    };

    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selected.value = null;
};

const submit = () => {
    if (!selected.value) return;

    router.post(
        route("petugas.pengembalian.store", selected.value.id_peminjaman),
        form.value,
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
    <Head title="Pengembalian" />

    <PetugasLayout>
        <div class="page">
            <div class="page-header">
                <div>
                    <p class="eyebrow">PETUGAS</p>

                    <h1>Pengembalian Alat</h1>

                    <p class="subtitle">
                        Kelola proses pengembalian alat yang sedang dipinjam.
                    </p>
                </div>
            </div>

            <!-- FLASH SUCCESS -->
            <div v-if="flash.success" class="alert success">
                {{ flash.success }}
            </div>

            <!-- FLASH ERROR -->
            <div v-if="flash.error" class="alert error">
                {{ flash.error }}
            </div>

            <!-- PEMINJAMAN AKTIF -->
            <section class="card">
                <div class="card-header">
                    <div>
                        <h2>Alat Sedang Dipinjam</h2>

                        <p>Daftar peminjaman yang belum dikembalikan.</p>
                    </div>

                    <span class="count">
                        {{ props.peminjaman.length }} Data
                    </span>
                </div>

                <div v-if="props.peminjaman.length === 0" class="empty">
                    <div class="empty-icon">✓</div>

                    <h3>Tidak ada alat yang sedang dipinjam</h3>

                    <p>Semua peminjaman saat ini sudah selesai.</p>
                </div>

                <div v-else class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Jumlah</th>
                                <th>Tanggal Pinjam</th>
                                <th>Rencana Kembali</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="item in props.peminjaman"
                                :key="item.id_peminjaman"
                            >
                                <td>
                                    <div class="user-name">
                                        {{ item.user?.nama || "-" }}
                                    </div>

                                    <div class="username">
                                        @{{ item.user?.username || "-" }}
                                    </div>
                                </td>

                                <td>
                                    <div class="tool-name">
                                        {{ item.alat?.nama_alat || "-" }}
                                    </div>

                                    <div class="tool-code">
                                        {{ item.alat?.kode_alat || "-" }}
                                    </div>
                                </td>

                                <td>
                                    <span class="quantity">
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
                                    <button
                                        type="button"
                                        class="btn-return"
                                        @click="openModal(item)"
                                    >
                                        Proses Pengembalian
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- RIWAYAT -->
            <section class="card history-card">
                <div class="card-header">
                    <div>
                        <h2>Riwayat Pengembalian</h2>

                        <p>Pengembalian alat yang telah diproses.</p>
                    </div>
                </div>

                <div v-if="props.riwayat.length === 0" class="empty small">
                    <p>Belum ada riwayat pengembalian.</p>
                </div>

                <div v-else class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Tanggal Kembali</th>
                                <th>Kondisi</th>
                                <th>Denda</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="item in props.riwayat"
                                :key="item.id_pengembalian"
                            >
                                <td>
                                    {{ item.peminjaman?.user?.nama || "-" }}
                                </td>

                                <td>
                                    {{
                                        item.peminjaman?.alat?.nama_alat || "-"
                                    }}
                                </td>

                                <td>
                                    {{ formatTanggal(item.tanggal_kembali) }}
                                </td>

                                <td>
                                    <span
                                        class="condition"
                                        :class="item.kondisi_kembali"
                                    >
                                        {{ item.kondisi_kembali }}
                                    </span>
                                </td>

                                <td>
                                    <strong>
                                        {{ formatRupiah(item.denda) }}
                                    </strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- MODAL -->
            <div
                v-if="showModal"
                class="modal-overlay"
                @click.self="closeModal"
            >
                <div class="modal">
                    <div class="modal-header">
                        <div>
                            <p class="eyebrow">PENGEMBALIAN</p>

                            <h2>Proses Pengembalian</h2>
                        </div>

                        <button type="button" class="close" @click="closeModal">
                            ×
                        </button>
                    </div>

                    <div v-if="selected" class="loan-info">
                        <div>
                            <span>Peminjam</span>
                            <strong>
                                {{ selected.user?.nama || "-" }}
                            </strong>
                        </div>

                        <div>
                            <span>Alat</span>
                            <strong>
                                {{ selected.alat?.nama_alat || "-" }}
                            </strong>
                        </div>

                        <div>
                            <span>Jumlah</span>
                            <strong>
                                {{ selected.jumlah }}
                            </strong>
                        </div>

                        <div>
                            <span>Rencana Kembali</span>
                            <strong>
                                {{
                                    formatTanggal(
                                        selected.tanggal_rencana_kembali,
                                    )
                                }}
                            </strong>
                        </div>
                    </div>

                    <form @submit.prevent="submit">
                        <div class="form-group">
                            <label>Tanggal Kembali</label>

                            <input
                                v-model="form.tanggal_kembali"
                                type="date"
                                required
                            />
                        </div>

                        <div class="form-group">
                            <label>Kondisi Saat Dikembalikan</label>

                            <select v-model="form.kondisi_kembali" required>
                                <option value="baik">Baik</option>

                                <option value="rusak_ringan">
                                    Rusak Ringan
                                </option>

                                <option value="rusak_berat">Rusak Berat</option>

                                <option value="hilang">Hilang</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>

                            <textarea
                                v-model="form.keterangan"
                                rows="3"
                                placeholder="Tambahkan keterangan jika diperlukan..."
                            ></textarea>
                        </div>

                        <div class="denda-info">
                            <strong>Denda ditentukan oleh Admin</strong>
                            <p>
                                Petugas hanya mencatat tanggal dan kondisi
                                pengembalian. Nominal denda akan ditentukan oleh
                                Admin.
                            </p>
                        </div>

                        <div class="modal-actions">
                            <button
                                type="button"
                                class="btn-cancel"
                                @click="closeModal"
                            >
                                Batal
                            </button>

                            <button type="submit" class="btn-submit">
                                Simpan Pengembalian
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </PetugasLayout>
</template>

<style scoped>
.page {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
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

.alert {
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 600;
}

.alert.success {
    background: #fce7f3;
    color: #9d174d;
    border: 1px solid #f9a8d4;
}

.alert.error {
    background: #fff1f2;
    color: #be123c;
    border: 1px solid #fecdd3;
}

.card {
    background: white;
    border: 1px solid #fbcfe8;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(190, 24, 93, 0.07);
    margin-bottom: 25px;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 22px 25px;
    border-bottom: 1px solid #fce7f3;
}

.card-header h2 {
    margin: 0;
    color: #831843;
    font-size: 19px;
}

.card-header p {
    margin: 5px 0 0;
    color: #9d174d;
    font-size: 13px;
}

.count {
    background: #fce7f3;
    color: #be185d;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    padding: 14px 18px;
    text-align: left;
    background: #fff7fb;
    color: #9d174d;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

td {
    padding: 16px 18px;
    border-top: 1px solid #fce7f3;
    color: #4a044e;
    font-size: 14px;
}

.user-name,
.tool-name {
    font-weight: 700;
    color: #831843;
}

.username,
.tool-code {
    margin-top: 3px;
    color: #be185d;
    font-size: 12px;
}

.quantity {
    display: inline-flex;
    min-width: 30px;
    justify-content: center;
    padding: 5px 9px;
    border-radius: 8px;
    background: #fce7f3;
    color: #be185d;
    font-weight: 700;
}

.btn-return {
    border: none;
    border-radius: 9px;
    background: #db2777;
    color: white;
    padding: 9px 13px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
}

.btn-return:hover {
    background: #be185d;
}

.empty {
    padding: 55px 20px;
    text-align: center;
}

.empty.small {
    padding: 35px;
}

.empty-icon {
    width: 50px;
    height: 50px;
    margin: 0 auto 12px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #fce7f3;
    color: #db2777;
    font-size: 22px;
    font-weight: 800;
}

.empty h3 {
    margin: 0;
    color: #831843;
}

.empty p {
    color: #9d174d;
    font-size: 13px;
}

.condition {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 8px;
    background: #fce7f3;
    color: #9d174d;
    font-size: 12px;
    font-weight: 700;
    text-transform: capitalize;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(76, 5, 25, 0.35);
}

.modal {
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 25px 70px rgba(131, 24, 67, 0.25);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 23px 25px;
    border-bottom: 1px solid #fce7f3;
}

.modal-header h2 {
    margin: 0;
    color: #831843;
}

.close {
    border: none;
    background: #fce7f3;
    color: #be185d;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    cursor: pointer;
    font-size: 22px;
}

.loan-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    padding: 20px 25px;
    background: #fff7fb;
}

.loan-info div {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.loan-info span {
    color: #9d174d;
    font-size: 11px;
}

.loan-info strong {
    color: #831843;
    font-size: 13px;
}

form {
    padding: 25px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #831843;
    font-size: 13px;
    font-weight: 700;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #f9a8d4;
    border-radius: 10px;
    padding: 11px 13px;
    outline: none;
    background: white;
    color: #4a044e;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #db2777;
    box-shadow: 0 0 0 3px #fce7f3;
}

.denda-info {
    padding: 14px;
    border-radius: 10px;
    background: #fce7f3;
    color: #831843;
    margin-bottom: 20px;
}

.denda-info strong {
    font-size: 13px;
}

.denda-info p {
    margin: 4px 0 0;
    font-size: 12px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.btn-cancel,
.btn-submit {
    border: none;
    border-radius: 10px;
    padding: 11px 17px;
    cursor: pointer;
    font-weight: 700;
}

.btn-cancel {
    background: #fce7f3;
    color: #9d174d;
}

.btn-submit {
    background: #db2777;
    color: white;
}

.btn-submit:hover {
    background: #be185d;
}

@media (max-width: 800px) {
    .card-header {
        align-items: flex-start;
        gap: 15px;
        flex-direction: column;
    }

    th,
    td {
        white-space: nowrap;
    }

    .loan-info {
        grid-template-columns: 1fr;
    }
}
</style>
