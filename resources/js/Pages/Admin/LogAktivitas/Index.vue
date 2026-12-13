<script setup>
import AdminLayout from "@/Layouts/AdminLayout.vue";

defineProps({
    logAktivitas: {
        type: Array,
        default: () => [],
    },
});

const formatTanggal = (tanggal) => {
    if (!tanggal) return "-";

    return new Date(tanggal).toLocaleString("id-ID", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
};
</script>

<template>
    <AdminLayout>
        <div class="page">
            <div class="page-header">
                <div>
                    <h1>Log Aktivitas</h1>

                    <p>Riwayat aktivitas pengguna dalam sistem.</p>
                </div>
            </div>

            <div class="card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pengguna</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Aktivitas</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr
                                v-for="(log, index) in logAktivitas"
                                :key="log.id_log"
                            >
                                <td>
                                    {{ index + 1 }}
                                </td>

                                <td>
                                    <strong>
                                        {{ log.user?.nama ?? "-" }}
                                    </strong>
                                </td>

                                <td>
                                    {{ log.user?.username ?? "-" }}
                                </td>

                                <td>
                                    <span class="role" :class="log.user?.role">
                                        {{ log.user?.role ?? "-" }}
                                    </span>
                                </td>

                                <td>
                                    {{ log.aktivitas }}
                                </td>

                                <td>
                                    {{ formatTanggal(log.waktu) }}
                                </td>
                            </tr>

                            <tr v-if="logAktivitas.length === 0">
                                <td colspan="6" class="empty">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.page {
    min-height: 100%;
    padding: 30px;
    background: #fff7f8;
}

.page-header {
    margin-bottom: 24px;
}

.page-header h1 {
    margin: 0;
    color: #5b0f1b;
    font-size: 28px;
    font-weight: 800;
}

.page-header p {
    margin: 6px 0 0;
    color: #8b5e65;
    font-size: 14px;
}

.card {
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #f3d7dc;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(91, 15, 27, 0.06);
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
    background: #5b0f1b;
    color: #ffffff;
}

th {
    padding: 15px 16px;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
}

td {
    padding: 15px 16px;
    color: #4b252c;
    font-size: 14px;
    border-bottom: 1px solid #f5e4e7;
    white-space: nowrap;
}

td strong {
    color: #5b0f1b;
}

.role {
    display: inline-flex;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    text-transform: capitalize;
}

.role.admin {
    background: #fce7f3;
    color: #9d174d;
}

.role.petugas {
    background: #fef3c7;
    color: #92400e;
}

.role.peminjam {
    background: #ede9fe;
    color: #6d28d9;
}

.empty {
    padding: 40px !important;
    text-align: center;
    color: #9a747b;
}
</style>
