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
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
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
                        stroke-linejoin="round"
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
                <span>ADMIN PANEL</span>
            </div>
        </div>

        <!-- MENU -->
        <div class="sidebar-content">
            <!-- MENU UTAMA -->
            <div class="menu-section">
                <p class="menu-title">MENU UTAMA</p>

                <!-- DASHBOARD -->
                <Link
                    href="/admin/dashboard"
                    class="menu-item"
                    :class="{
                        active: isActive('/admin/dashboard'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />

                            <rect x="14" y="3" width="7" height="7" rx="1.5" />

                            <rect x="3" y="14" width="7" height="7" rx="1.5" />

                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                    </span>

                    <span>Dashboard</span>
                </Link>

                <!-- USER -->
                <Link
                    href="/admin/users"
                    class="menu-item"
                    :class="{
                        active: isActive('/admin/users'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M16 21V19C16 16.79 14.21 15 12 15H6C3.79 15 2 16.79 2 19V21"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <circle
                                cx="9"
                                cy="7"
                                r="4"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <path
                                d="M22 21V19C22 17.18 20.78 15.65 19.1 15.18"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>

                    <span>Data User</span>
                </Link>

                <!-- KATEGORI -->
                <Link
                    href="/admin/kategori"
                    class="menu-item"
                    :class="{
                        active: isActive('/admin/kategori'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M4 6.5C4 5.67 4.67 5 5.5 5H10L12 7H18.5C19.33 7 20 7.67 20 8.5V17.5C20 18.33 19.33 19 18.5 19H5.5C4.67 19 4 18.33 4 17.5V6.5Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>

                    <span>Kategori Alat</span>
                </Link>

                <!-- ALAT -->
                <Link
                    href="/admin/alat"
                    class="menu-item"
                    :class="{
                        active: isActive('/admin/alat'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M13.5 3.5C14.33 2.67 15.67 2.67 16.5 3.5L20.5 7.5C21.33 8.33 21.33 9.67 20.5 10.5L17.5 13.5L10.5 6.5L13.5 3.5Z"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M3 21L9.5 14.5"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>

                    <span>Data Alat</span>
                </Link>

                <!-- PEMINJAMAN -->
                <Link
                    href="/admin/peminjaman"
                    class="menu-item"
                    :class="{
                        active: isActive('/admin/peminjaman'),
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
                                d="M8 7H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M8 11H16"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M8 15H13"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>

                    <span>Peminjaman</span>
                </Link>

                <!-- PENGEMBALIAN -->
                <Link
                    href="/admin/pengembalian"
                    class="menu-item"
                    :class="{
                        active: isActive('/admin/pengembalian'),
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
                        </svg>
                    </span>

                    <span>Pengembalian</span>
                </Link>

                <!-- LOG AKTIVITAS -->
                <Link
                    href="/admin/log-aktivitas"
                    class="menu-item"
                    :class="{
                        active: isActive('/admin/log-aktivitas'),
                    }"
                >
                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <path
                                d="M12 7V12L15 14"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>

                    <span>Log Aktivitas</span>
                </Link>
            </div>
        </div>

        <!-- USER -->
        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">
                    {{ user?.nama?.charAt(0)?.toUpperCase() || "A" }}
                </div>

                <div class="user-info">
                    <strong>
                        {{ user?.nama || "Administrator" }}
                    </strong>

                    <span>
                        {{ user?.role || "Administrator" }}
                    </span>
                </div>

                <!-- LOGOUT -->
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

/* BRAND */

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

    color: #fff;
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

/* MENU */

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

    stroke: currentColor;
}

/* USER */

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
