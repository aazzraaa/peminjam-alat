<script setup>
import { Head, Link, router } from "@inertiajs/vue3";
import { ref, watch } from "vue";
import PeminjamLayout from "@/Layouts/PeminjamLayout.vue";

const props = defineProps({
    alat: {
        type: Object,
        default: () => ({ data: [], links: [] }),
    },
    filters: {
        type: Object,
        default: () => ({ search: "" }),
    },
});

const search = ref(props.filters.search || "");

let searchTimer;

watch(search, (value) => {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        router.get(
            "/peminjam/alat",
            {
                search: value || undefined,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }, 400);
});

const gambarAlat = (gambar) => {
    if (!gambar) return null;

    if (gambar.startsWith("http") || gambar.startsWith("/")) {
        return gambar;
    }

    return `/storage/${gambar}`;
};

const kondisiClass = (kondisi) => {
    const value = String(kondisi || "").toLowerCase();

    if (value.includes("baik")) return "condition-good";
    if (value.includes("rusak")) return "condition-bad";

    return "condition-neutral";
};
</script>

<template>
    <Head title="Katalog Alat" />

    <PeminjamLayout>
        <div class="catalog-page">
            <div class="page-heading">
                <div>
                    <span class="eyebrow">
                        <span class="eyebrow-dot"></span>
                        INVENTARIS LABORATORIUM
                    </span>

                    <h1>Katalog Alat</h1>

                    <p>
                        Temukan dan lihat ketersediaan peralatan laboratorium
                        yang dapat kamu pinjam.
                    </p>
                </div>

                <div class="total-card">
                    <div class="total-icon">▦</div>
                    <div>
                        <strong>{{ alat.total || 0 }}</strong>
                        <span>Total Jenis Alat</span>
                    </div>
                </div>
            </div>

            <div class="search-panel">
                <div class="search-box">
                    <span class="search-icon">⌕</span>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Cari nama alat, kode alat, atau deskripsi..."
                    />

                    <button
                        v-if="search"
                        type="button"
                        class="clear-search"
                        @click="search = ''"
                    >
                        ×
                    </button>
                </div>

                <div class="result-info">
                    <span
                        >Menampilkan {{ alat.data?.length || 0 }} dari
                        {{ alat.total || 0 }} alat</span
                    >
                    <span>Data inventaris laboratorium</span>
                </div>
            </div>

            <div v-if="alat.data?.length" class="equipment-grid">
                <article
                    v-for="item in alat.data"
                    :key="item.id_alat"
                    class="equipment-card"
                >
                    <div class="equipment-image">
                        <img
                            v-if="item.gambar"
                            :src="gambarAlat(item.gambar)"
                            :alt="item.nama_alat"
                            @error="$event.target.style.display = 'none'"
                        />

                        <div v-else class="image-placeholder">
                            <span>▦</span>
                            <small>Foto belum tersedia</small>
                        </div>

                        <span
                            class="stock-badge"
                            :class="
                                item.tersedia > 0
                                    ? 'stock-available'
                                    : 'stock-empty'
                            "
                        >
                            {{ item.tersedia > 0 ? "Tersedia" : "Stok Habis" }}
                        </span>
                    </div>

                    <div class="equipment-body">
                        <div class="equipment-category">
                            {{
                                item.kategori?.nama_kategori ||
                                item.kategori?.nama ||
                                "Peralatan Laboratorium"
                            }}
                        </div>

                        <h3>{{ item.nama_alat }}</h3>

                        <div class="equipment-code">
                            Kode: {{ item.kode_alat }}
                        </div>

                        <p class="equipment-description">
                            {{ item.deskripsi || "Tidak ada deskripsi alat." }}
                        </p>

                        <div class="equipment-divider"></div>

                        <div class="equipment-footer">
                            <div>
                                <span class="detail-label">STOK TERSEDIA</span>
                                <strong class="stock-number">
                                    {{ item.tersedia }}
                                    <small>unit</small>
                                </strong>
                            </div>

                            <div class="condition">
                                <span class="detail-label">KONDISI</span>
                                <span
                                    class="condition-badge"
                                    :class="kondisiClass(item.kondisi)"
                                >
                                    {{ item.kondisi || "-" }}
                                </span>
                            </div>
                        </div>

                        <div v-if="item.tersedia <= 0" class="unavailable-note">
                            Alat sedang tidak tersedia untuk dipinjam.
                        </div>
                    </div>
                </article>
            </div>

            <div v-else class="empty-catalog">
                <div class="empty-icon">⌕</div>
                <h3>Alat tidak ditemukan</h3>
                <p>
                    {{
                        search
                            ? "Coba gunakan kata kunci pencarian yang berbeda."
                            : "Belum ada data alat yang tersedia di katalog."
                    }}
                </p>

                <button v-if="search" @click="search = ''" class="reset-button">
                    Reset Pencarian
                </button>
            </div>

            <div v-if="alat.links?.length > 3" class="pagination">
                <Link
                    v-for="(link, index) in alat.links"
                    :key="index"
                    :href="link.url || '#'"
                    class="page-link"
                    :class="{
                        active: link.active,
                        disabled: !link.url,
                    }"
                    preserve-scroll
                    preserve-state
                    v-html="link.label"
                />
            </div>

            <footer class="catalog-footer">
                © {{ new Date().getFullYear() }} LABTOOLS · Katalog Inventaris
                Laboratorium
            </footer>
        </div>
    </PeminjamLayout>
</template>

<style scoped>
.catalog-page {
    max-width: 1500px;
    margin: auto;
    color: #172b4d;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 26px;
}

.eyebrow {
    color: #3974c8;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.3px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #3974c8;
}

.page-heading h1 {
    font:
        800 27px "Plus Jakarta Sans",
        sans-serif;
    margin: 10px 0 7px;
}

.page-heading p {
    color: #8996a9;
    font-size: 12px;
    line-height: 1.7;
    margin: 0;
}

.total-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background: white;
    border: 1px solid #edf0f5;
    padding: 14px 19px;
    border-radius: 12px;
}

.total-icon {
    width: 39px;
    height: 39px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    color: #3974c8;
    background: #edf4ff;
    font-size: 21px;
}

.total-card strong,
.total-card span {
    display: block;
}

.total-card strong {
    font:
        800 20px "Plus Jakarta Sans",
        sans-serif;
}

.total-card span {
    font-size: 10px;
    color: #929eb0;
    margin-top: 3px;
}

.search-panel {
    background: white;
    border: 1px solid #edf0f5;
    padding: 17px;
    border-radius: 13px;
    margin-bottom: 22px;
}

.search-box {
    height: 47px;
    border: 1px solid #e7ebf2;
    background: #fbfcfe;
    border-radius: 9px;
    display: flex;
    align-items: center;
    padding: 0 14px;
    gap: 10px;
    transition: 0.2s;
}

.search-box:focus-within {
    border-color: #3974c8;
    box-shadow: 0 0 0 3px #3974c817;
}

.search-icon {
    font-size: 23px;
    color: #8998ac;
}

.search-box input {
    flex: 1;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    font:
        12px "DM Sans",
        sans-serif;
    color: #172b4d;
}

.clear-search {
    border: 0;
    background: transparent;
    font-size: 21px;
    color: #8996a9;
    cursor: pointer;
}

.result-info {
    display: flex;
    justify-content: space-between;
    margin-top: 12px;
    color: #9aa6b7;
    font-size: 10px;
}

.equipment-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 19px;
}

.equipment-card {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    overflow: hidden;
    transition: 0.25s;
}

.equipment-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px #183b6810;
    border-color: #d8e5f8;
}

.equipment-image {
    height: 190px;
    position: relative;
    background: #f1f5fa;
    display: grid;
    place-items: center;
    overflow: hidden;
}

.equipment-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: #a2afc1;
}

.image-placeholder span {
    font-size: 43px;
}

.image-placeholder small {
    font-size: 10px;
}

.stock-badge {
    position: absolute;
    top: 13px;
    right: 13px;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 800;
}

.stock-available {
    color: #19865a;
    background: #e6f8ee;
}

.stock-empty {
    color: #cb5353;
    background: #fff0f0;
}

.equipment-body {
    padding: 18px;
}

.equipment-category {
    color: #3974c8;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 0.6px;
    text-transform: uppercase;
}

.equipment-body h3 {
    font:
        800 15px "Plus Jakarta Sans",
        sans-serif;
    margin: 8px 0 5px;
}

.equipment-code {
    color: #a0aabd;
    font-size: 10px;
}

.equipment-description {
    color: #8794a7;
    font-size: 11px;
    line-height: 1.7;
    min-height: 38px;
    margin: 12px 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.equipment-divider {
    height: 1px;
    background: #eff1f5;
    margin: 15px 0;
}

.equipment-footer {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 10px;
}

.detail-label {
    display: block;
    color: #a0aabd;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 0.7px;
    margin-bottom: 7px;
}

.stock-number {
    font:
        800 21px "Plus Jakarta Sans",
        sans-serif;
}

.stock-number small {
    font:
        500 10px "DM Sans",
        sans-serif;
    color: #9aa6b7;
}

.condition {
    text-align: right;
}

.condition-badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 700;
}

.condition-good {
    color: #19865a;
    background: #e6f8ee;
}

.condition-bad {
    color: #cb5353;
    background: #fff0f0;
}

.condition-neutral {
    color: #64748b;
    background: #f0f3f7;
}

.unavailable-note {
    margin-top: 13px;
    padding: 9px;
    border-radius: 7px;
    color: #c45454;
    background: #fff3f3;
    font-size: 10px;
}

.empty-catalog {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    min-height: 300px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 25px;
}

.empty-icon {
    width: 55px;
    height: 55px;
    background: #edf4ff;
    color: #3974c8;
    border-radius: 15px;
    display: grid;
    place-items: center;
    font-size: 28px;
}

.empty-catalog h3 {
    font:
        800 15px "Plus Jakarta Sans",
        sans-serif;
    margin: 15px 0 5px;
}

.empty-catalog p {
    color: #96a2b3;
    font-size: 11px;
}

.reset-button {
    border: 0;
    background: #2457a7;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 11px;
    cursor: pointer;
}

.pagination {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 25px;
}

.page-link {
    min-width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    padding: 0 10px;
    border: 1px solid #e8edf4;
    background: white;
    color: #64748b;
    text-decoration: none;
    border-radius: 7px;
    font-size: 11px;
}

.page-link.active {
    background: #2457a7;
    color: white;
    border-color: #2457a7;
}

.page-link.disabled {
    opacity: 0.4;
    pointer-events: none;
}

.catalog-footer {
    color: #a2adbd;
    font-size: 9px;
    text-align: center;
    margin-top: 30px;
}

@media (max-width: 1050px) {
    .equipment-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .equipment-grid {
        grid-template-columns: 1fr;
    }

    .result-info span:last-child {
        display: none;
    }
}
</style>
