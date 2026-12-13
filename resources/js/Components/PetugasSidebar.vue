<script setup>
import { Link, router, usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const page = usePage();

const user = computed(() => page.props.auth?.user);

const logout = () => {
    router.post(
        route("logout"),
        {},
        {
            onSuccess: () => {
                window.location.href = "/login";
            },
        },
    );
};

const isActive = (path) => {
    return window.location.pathname === path;
};
</script>

<template>
    <aside class="sidebar">
        <!-- BRAND -->
        <div class="sidebar-brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path
                        d="M12 3L20 7.5V16.5L12 21L4 16.5V7.5L12 3Z"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linejoin="round"
                    />
                    <path
                        d="M4.5 7.5L12 12L19.5 7.5"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />
                    <path
                        d="M12 12V21"
                        stroke="currentColor"
                        stroke-width="1.8"
                    />
                </svg>
            </div>

            <div class="brand-text">
                <h1>Peminjaman Alat</h1>
                <span>PETUGAS PANEL</span>
            </div>
        </div>

        <!-- MENU -->
        <div class="sidebar-content">
            <div class="menu-section">
                <p class="menu-title">MENU PETUGAS</p>

                <!-- DASHBOARD -->
                <Link
                    href="/petugas/dashboard"
                    class="menu-item"
                    :class="{
                        active: isActive('/petugas/dashboard'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect
                                x="3"
                                y="3"
                                width="7"
                                height="7"
                                rx="1.5"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />
                            <rect
                                x="14"
                                y="3"
                                width="7"
                                height="7"
                                rx="1.5"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />
                            <rect
                                x="3"
                                y="14"
                                width="7"
                                height="7"
                                rx="1.5"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />
                            <rect
                                x="14"
                                y="14"
                                width="7"
                                height="7"
                                rx="1.5"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />
                        </svg>
                    </span>

                    <span>Dashboard</span>
                </Link>

                <!-- PERSETUJUAN PEMINJAMAN -->
                <Link
                    href="/petugas/peminjaman"
                    class="menu-item"
                    :class="{
                        active: isActive('/petugas/peminjaman'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect
                                x="4"
                                y="3"
                                width="16"
                                height="18"
                                rx="2"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <path
                                d="M8 8H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M8 12H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M8 16H12"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M15 16L16.5 17.5L19 14.5"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>

                    <span>Persetujuan Peminjaman</span>
                </Link>

                <!-- PENGEMBALIAN -->
                <Link
                    href="/petugas/pengembalian"
                    class="menu-item"
                    :class="{
                        active: isActive('/petugas/pengembalian'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M9 7L5 11L9 15"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M5 11H15C17.76 11 20 13.24 20 16V17"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M15 17H20"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>

                    <span>Pengembalian</span>
                </Link>

                <!-- LAPORAN -->
                <Link
                    href="/petugas/laporan"
                    class="menu-item"
                    :class="{
                        active: isActive('/petugas/laporan'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M6 3H15L19 7V21H6V3Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M14 3V8H19"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M9 12H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M9 16H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>

                    <span>Laporan</span>
                </Link>
            </div>
        </div>

        <!-- USER -->
        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">
                    {{ user?.nama?.charAt(0)?.toUpperCase() || "P" }}
                </div>

                <div class="user-info">
                    <strong>
                        {{ user?.nama || "Petugas Laboratorium" }}
                    </strong>

                    <span>
                        {{ user?.role || "Petugas" }}
                    </span>
                </div>

                <button
                    type="button"
                    class="logout-button"
                    title="Logout"
                    @click="logout"
                >
                    <svg viewBox="0 0 24 24" fill="none">
                        <path
                            d="M10 17L15 12L10 7"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M15 12H3"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <path
                            d="M20 4V20"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </aside>
</template>

<style scoped>
.sidebar {
    width: 270px;
    min-height: 100vh;

    background: linear-gradient(180deg, #3b0a16 0%, #4d0d1b 45%, #5c101f 100%);

    color: #fff;

    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;

    display: flex;
    flex-direction: column;

    box-shadow: 8px 0 30px rgba(60, 10, 22, 0.12);

    z-index: 50;
}

.sidebar-brand {
    height: 88px;

    display: flex;
    align-items: center;

    gap: 13px;

    padding: 0 24px;

    border-bottom: 1px solid rgba(255, 255, 255, 0.09);
}

.brand-icon {
    width: 43px;
    height: 43px;

    border-radius: 12px;

    background: rgba(255, 255, 255, 0.12);

    border: 1px solid rgba(255, 255, 255, 0.13);

    display: flex;
    align-items: center;
    justify-content: center;
}

.brand-icon svg {
    width: 25px;
    height: 25px;
}

.brand-text h1 {
    margin: 0;

    font-size: 15px;
    font-weight: 700;
}

.brand-text span {
    display: block;

    margin-top: 4px;

    color: #dcb8c0;

    font-size: 9px;
    font-weight: 700;

    letter-spacing: 1.5px;
}

.sidebar-content {
    flex: 1;

    padding: 25px 15px;

    overflow-y: auto;
}

.menu-section {
    margin-bottom: 27px;
}

.menu-title {
    color: #bfa0a7;

    font-size: 9px;
    font-weight: 700;

    letter-spacing: 1.5px;

    margin: 0 10px 10px;
}

.menu-item {
    height: 47px;

    display: flex;
    align-items: center;

    gap: 12px;

    padding: 0 13px;

    margin-bottom: 4px;

    border-radius: 10px;

    color: #e8d7db;

    text-decoration: none;

    font-size: 13px;
    font-weight: 500;

    transition: all 0.2s ease;
}

.menu-item:hover {
    background: rgba(255, 255, 255, 0.08);

    color: #fff;
}

.menu-item.active {
    background: #fff;

    color: #4d0d1b;

    font-weight: 700;

    box-shadow: 0 7px 18px rgba(0, 0, 0, 0.12);
}

.menu-icon {
    width: 21px;
    height: 21px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;
}

.menu-icon svg {
    width: 20px;
    height: 20px;
}

.sidebar-footer {
    padding: 15px;

    border-top: 1px solid rgba(255, 255, 255, 0.09);
}

.user-card {
    display: flex;
    align-items: center;

    gap: 10px;

    padding: 11px;

    border-radius: 12px;

    background: rgba(255, 255, 255, 0.07);
}

.user-avatar {
    width: 37px;
    height: 37px;

    border-radius: 10px;

    background: #fff;

    color: #4d0d1b;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 14px;
    font-weight: 800;

    flex-shrink: 0;
}

.user-info {
    flex: 1;
    min-width: 0;
}

.user-info strong {
    display: block;

    color: #fff;

    font-size: 12px;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-info span {
    display: block;

    margin-top: 3px;

    color: #c9abb2;

    font-size: 10px;

    text-transform: capitalize;
}

.logout-button {
    width: 32px;
    height: 32px;

    border: 0;

    background: transparent;

    color: #dcb8c0;

    border-radius: 8px;

    cursor: pointer;

    display: flex;
    align-items: center;
    justify-content: center;

    transition: 0.2s;
}

.logout-button:hover {
    background: rgba(255, 255, 255, 0.1);

    color: #fff;
}

.logout-button svg {
    width: 18px;
    height: 18px;
}
</style>
