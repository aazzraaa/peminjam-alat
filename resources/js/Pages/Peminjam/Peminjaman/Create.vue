<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { computed } from "vue";
import PeminjamLayout from "@/Layouts/PeminjamLayout.vue";

const props = defineProps({
    daftarAlat: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    id_alat: "",
    jumlah: 1,
    tanggal_pinjam: new Date().toISOString().slice(0, 10),
    tanggal_rencana_kembali: "",
});

const alatTerpilih = computed(() => {
    return props.daftarAlat.find(
        (alat) => String(alat.id_alat) === String(form.id_alat),
    );
});

const maksimalJumlah = computed(() => {
    return alatTerpilih.value?.tersedia ?? 1;
});

function submit() {
    form.post("/peminjam/peminjaman", {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Ajukan Peminjaman" />

    <PeminjamLayout>
        <div class="page-container">
            <div class="page-heading">
                <div>
                    <span class="eyebrow">LAYANAN PEMINJAMAN</span>
                    <h1>Ajukan Peminjaman</h1>
                    <p>Lengkapi formulir untuk mengajukan peminjaman alat.</p>
                </div>

                <Link href="/peminjam/alat" class="back-button">
                    ← Kembali ke Katalog
                </Link>
            </div>

            <div class="form-layout">
                <form class="form-card" @submit.prevent="submit">
                    <div class="card-heading">
                        <div class="heading-icon">▤</div>
                        <div>
                            <h2>Formulir Pengajuan</h2>
                            <p>Isi informasi peminjaman dengan benar.</p>
                        </div>
                    </div>

                    <div class="field">
                        <label for="alat">Pilih Alat</label>
                        <select id="alat" v-model="form.id_alat">
                            <option value="" disabled>-- Pilih alat --</option>
                            <option
                                v-for="alat in daftarAlat"
                                :key="alat.id_alat"
                                :value="String(alat.id_alat)"
                            >
                                {{ alat.nama_alat }} — Tersedia:
                                {{ alat.tersedia }}
                            </option>
                        </select>
                        <small v-if="form.errors.id_alat" class="error">
                            {{ form.errors.id_alat }}
                        </small>
                        <small v-if="!daftarAlat.length" class="error">
                            Belum ada alat yang tersedia untuk dipinjam.
                        </small>
                    </div>

                    <div v-if="alatTerpilih" class="selected-item">
                        <div>
                            <span>Alat dipilih</span>
                            <strong>{{ alatTerpilih.nama_alat }}</strong>
                            <small>Kode: {{ alatTerpilih.kode_alat }}</small>
                        </div>
                        <div class="stock">
                            {{ alatTerpilih.tersedia }} unit
                        </div>
                    </div>

                    <div class="field">
                        <label for="jumlah">Jumlah Peminjaman</label>
                        <input
                            id="jumlah"
                            v-model.number="form.jumlah"
                            type="number"
                            min="1"
                            :max="maksimalJumlah"
                            placeholder="Masukkan jumlah alat"
                        />
                        <small v-if="form.errors.jumlah" class="error">
                            {{ form.errors.jumlah }}
                        </small>
                    </div>

                    <div class="date-grid">
                        <div class="field">
                            <label for="tanggal_pinjam">Tanggal Pinjam</label>
                            <input
                                id="tanggal_pinjam"
                                v-model="form.tanggal_pinjam"
                                type="date"
                                :min="new Date().toISOString().slice(0, 10)"
                            />
                            <small
                                v-if="form.errors.tanggal_pinjam"
                                class="error"
                            >
                                {{ form.errors.tanggal_pinjam }}
                            </small>
                        </div>

                        <div class="field">
                            <label for="tanggal_kembali">Rencana Kembali</label>
                            <input
                                id="tanggal_kembali"
                                v-model="form.tanggal_rencana_kembali"
                                type="date"
                                :min="form.tanggal_pinjam"
                            />
                            <small
                                v-if="form.errors.tanggal_rencana_kembali"
                                class="error"
                            >
                                {{ form.errors.tanggal_rencana_kembali }}
                            </small>
                        </div>
                    </div>

                    <div class="notice">
                        <span>ⓘ</span>
                        <p>
                            Pengajuan akan berstatus <strong>Menunggu</strong>
                            sampai diperiksa dan disetujui oleh petugas.
                        </p>
                    </div>

                    <div class="form-actions">
                        <Link href="/peminjam/alat" class="cancel-button">
                            Batal
                        </Link>

                        <button
                            type="submit"
                            class="submit-button"
                            :disabled="form.processing || !daftarAlat.length"
                        >
                            {{
                                form.processing
                                    ? "Mengirim..."
                                    : "Kirim Pengajuan →"
                            }}
                        </button>
                    </div>
                </form>

                <aside class="info-card">
                    <div class="info-icon">✓</div>
                    <h3>Informasi Pengajuan</h3>
                    <p>Perhatikan beberapa hal sebelum mengirim pengajuan.</p>

                    <div class="info-item">
                        <span>01</span>
                        <div>
                            <strong>Pilih alat</strong>
                            <small>Pastikan alat memiliki stok tersedia.</small>
                        </div>
                    </div>

                    <div class="info-item">
                        <span>02</span>
                        <div>
                            <strong>Isi tanggal</strong>
                            <small
                                >Tentukan tanggal pinjam dan
                                pengembalian.</small
                            >
                        </div>
                    </div>

                    <div class="info-item">
                        <span>03</span>
                        <div>
                            <strong>Tunggu persetujuan</strong>
                            <small>Petugas akan memeriksa pengajuanmu.</small>
                        </div>
                    </div>
                </aside>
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
    gap: 20px;
    margin-bottom: 28px;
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

.page-heading p,
.card-heading p {
    margin-top: 5px;
    color: #8491a5;
    font-size: 13px;
}

.back-button,
.cancel-button {
    padding: 11px 15px;
    border-radius: 9px;
    color: #315b91;
    background: #edf3fc;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
}

.form-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.7fr) minmax(240px, 0.8fr);
    gap: 22px;
    align-items: start;
}

.form-card,
.info-card {
    background: white;
    border: 1px solid #e9eef5;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(30, 55, 90, 0.035);
}

.card-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 28px;
}

.heading-icon,
.info-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    color: #315b91;
    background: #edf3fc;
    font-size: 21px;
    font-weight: 800;
}

.card-heading h2 {
    font-size: 17px;
    font-weight: 800;
}

.field {
    margin-bottom: 21px;
}

.field label {
    display: block;
    margin-bottom: 9px;
    color: #35445c;
    font-size: 13px;
    font-weight: 700;
}

.field input,
.field select {
    width: 100%;
    min-height: 45px;
    padding: 11px 13px;
    border: 1px solid #dfe6ef;
    border-radius: 9px;
    background: #fff;
    color: #263750;
    outline: none;
    font: inherit;
    font-size: 13px;
}

.field input:focus,
.field select:focus {
    border-color: #4776b8;
    box-shadow: 0 0 0 3px rgba(71, 118, 184, 0.1);
}

.selected-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px;
    margin: -5px 0 21px;
    border: 1px solid #dce8f8;
    border-radius: 10px;
    background: #f6f9fe;
}

.selected-item span,
.selected-item small {
    display: block;
    color: #8592a6;
    font-size: 11px;
}

.selected-item strong {
    display: block;
    margin: 4px 0;
    font-size: 13px;
}

.stock {
    color: #247a57;
    font-size: 12px;
    font-weight: 800;
}

.date-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.notice {
    display: flex;
    gap: 11px;
    padding: 14px;
    border-radius: 10px;
    background: #f1f6fd;
    color: #526b8c;
    font-size: 12px;
    line-height: 1.7;
}

.notice > span {
    font-size: 18px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 25px;
}

.submit-button {
    border: 0;
    border-radius: 9px;
    padding: 12px 19px;
    background: #315b91;
    color: white;
    font: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.submit-button:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.error {
    display: block;
    margin-top: 7px;
    color: #d04444;
    font-size: 11px;
}

.info-card {
    padding: 23px;
}

.info-icon {
    color: #27815c;
    background: #e9f7ef;
}

.info-card h3 {
    margin-top: 17px;
    font-size: 16px;
    font-weight: 800;
}

.info-card > p {
    margin-top: 7px;
    color: #8793a5;
    font-size: 12px;
    line-height: 1.7;
}

.info-item {
    display: flex;
    gap: 12px;
    margin-top: 23px;
}

.info-item > span {
    flex-shrink: 0;
    width: 29px;
    height: 29px;
    display: grid;
    place-items: center;
    border-radius: 8px;
    background: #edf3fc;
    color: #315b91;
    font-size: 11px;
    font-weight: 800;
}

.info-item strong,
.info-item small {
    display: block;
}

.info-item strong {
    font-size: 12px;
}

.info-item small {
    margin-top: 5px;
    color: #8793a5;
    font-size: 11px;
    line-height: 1.6;
}

@media (max-width: 850px) {
    .form-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .page-container {
        padding: 18px;
    }

    .page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .date-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .form-card {
        padding: 18px;
    }
}
</style>
