<script setup>
import AdminSidebar from "@/Components/AdminSidebar.vue";
import { usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const page = usePage();

const user = computed(() => page.props.auth?.user);
</script>

<template>
    <div class="admin-layout">
        <!-- SIDEBAR -->
        <AdminSidebar />

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <!-- TOPBAR -->
            <header class="topbar">
                <div class="topbar-left">
                    <p class="topbar-label">ADMINISTRATOR</p>

                    <h2>Dashboard</h2>
                </div>

                <div class="topbar-right">
                    <div class="date-info">
                        <div class="date-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="16"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />

                                <path
                                    d="M16 3V7"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />

                                <path
                                    d="M8 3V7"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />

                                <path
                                    d="M3 10H21"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />
                            </svg>
                        </div>

                        <span>
                            {{
                                new Date().toLocaleDateString("id-ID", {
                                    day: "numeric",
                                    month: "long",
                                    year: "numeric",
                                })
                            }}
                        </span>
                    </div>
                </div>
            </header>

            <!-- HALAMAN -->
            <section class="page-content">
                <slot />
            </section>
        </main>
    </div>
</template>

<style scoped>
.admin-layout {
    min-height: 100vh;

    background: #f7f5f5;

    color: #2d1b1f;

    font-family:
        Inter,
        ui-sans-serif,
        system-ui,
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        sans-serif;
}

.main-content {
    margin-left: 270px;

    width: calc(100% - 270px);

    min-height: 100vh;
}

/* TOPBAR */

.topbar {
    height: 88px;

    background: #fff;

    border-bottom: 1px solid #eee6e7;

    padding: 0 36px;

    display: flex;

    align-items: center;

    justify-content: space-between;
}

.topbar-label {
    margin: 0 0 4px;

    color: #8a626b;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: 1.5px;
}

.topbar h2 {
    margin: 0;

    color: #3b0a16;

    font-size: 21px;

    font-weight: 750;

    letter-spacing: -0.5px;
}

.date-info {
    display: flex;

    align-items: center;

    gap: 9px;

    color: #765961;

    font-size: 12px;

    font-weight: 500;
}

.date-icon {
    width: 32px;
    height: 32px;

    border-radius: 9px;

    background: #f7eeee;

    color: #6f1728;

    display: flex;

    align-items: center;
    justify-content: center;
}

.date-icon svg {
    width: 17px;
    height: 17px;
}

/* CONTENT */

.page-content {
    padding: 30px 36px 40px;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .main-content {
        margin-left: 230px;

        width: calc(100% - 230px);
    }

    .topbar,
    .page-content {
        padding-left: 25px;
        padding-right: 25px;
    }
}

@media (max-width: 700px) {
    .main-content {
        margin-left: 70px;

        width: calc(100% - 70px);
    }

    .topbar {
        padding: 0 18px;
    }

    .page-content {
        padding: 20px 18px;
    }
}
</style>
