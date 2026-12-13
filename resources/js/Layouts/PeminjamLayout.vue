<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";

const page = usePage();
const user = computed(() => page.props.auth?.user);

const menus = [
    { label: "Dashboard", href: "/peminjam/dashboard", icon: "⌂" },
    { label: "Katalog Alat", href: "/peminjam/alat", icon: "▦" },
    {
        label: "Ajukan Peminjaman",
        href: "/peminjam/peminjaman/create",
        icon: "+",
    },
    { label: "Riwayat Peminjaman", href: "/peminjam/peminjaman", icon: "◷" },
];

const isActive = (href) => {
    if (href === "/peminjam/dashboard") {
        return page.url === href;
    }

    return page.url.startsWith(href);
};
</script>

<template>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">P</div>
                <div>
                    <h2>LAB<span>TOOLS</span></h2>
                    <small>Student Borrowing</small>
                </div>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <nav class="navigation">
                <Link
                    v-for="menu in menus"
                    :key="menu.href"
                    :href="menu.href"
                    class="nav-link"
                    :class="{ active: isActive(menu.href) }"
                >
                    <span class="nav-icon">{{ menu.icon }}</span>
                    <span>{{ menu.label }}</span>
                    <span v-if="isActive(menu.href)" class="active-dot"></span>
                </Link>
            </nav>

            <div class="sidebar-bottom">
                <div class="help-card">
                    <div class="help-icon">i</div>
                    <strong>Butuh bantuan?</strong>
                    <p>Hubungi petugas laboratorium jika mengalami kendala.</p>
                </div>

                <Link href="/logout" method="post" as="button" class="logout">
                    <span>↪</span> Keluar dari akun
                </Link>
            </div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <div>
                    <span class="topbar-caption">STUDENT PORTAL</span>
                    <p>Portal Peminjaman Alat Laboratorium</p>
                </div>

                <div class="profile">
                    <div class="avatar">
                        {{ user?.nama?.charAt(0)?.toUpperCase() || "P" }}
                    </div>
                    <div class="profile-info">
                        <strong>{{ user?.nama || "Peminjam" }}</strong>
                        <small>Peminjam</small>
                    </div>
                </div>
            </header>

            <section class="page-content">
                <slot />
            </section>
        </main>
    </div>
</template>

<style>
@import url("https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "DM Sans", sans-serif;
    background: #f5f7fb;
    color: #172b4d;
}

.app-shell {
    min-height: 100vh;
}

.sidebar {
    width: 265px;
    position: fixed;
    inset: 0 auto 0 0;
    background: #fff;
    border-right: 1px solid #e9edf4;
    padding: 28px 19px;
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 2px 7px 35px;
}

.brand-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    background: #2457a7;
    color: white;
    border-radius: 13px;
    font-size: 22px;
    font-weight: 800;
}

.brand h2 {
    margin: 0;
    font:
        800 17px "Plus Jakarta Sans",
        sans-serif;
    letter-spacing: 0.5px;
}

.brand h2 span {
    color: #3974c8;
}

.brand small {
    color: #91a0b5;
    font-size: 10px;
}

.menu-label {
    color: #a0aabd;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.2px;
    padding: 0 12px 13px;
}

.navigation {
    display: grid;
    gap: 7px;
}

.nav-link {
    min-height: 47px;
    padding: 0 12px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: #74839a;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s;
}

.nav-link:hover {
    background: #f3f6fc;
    color: #2457a7;
}

.nav-link.active {
    background: #edf4ff;
    color: #2457a7;
    font-weight: 800;
}

.nav-icon {
    width: 23px;
    text-align: center;
    font-size: 19px;
}

.active-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #3974c8;
    margin-left: auto;
}

.sidebar-bottom {
    margin-top: auto;
}

.help-card {
    padding: 15px;
    border-radius: 13px;
    background: #f2f6fd;
    margin-bottom: 15px;
}

.help-icon {
    width: 23px;
    height: 23px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #dceaff;
    color: #2457a7;
    font-weight: 800;
    margin-bottom: 9px;
}

.help-card strong {
    font-size: 12px;
}

.help-card p {
    color: #8391a6;
    font-size: 11px;
    line-height: 1.6;
    margin: 5px 0 0;
}

.logout {
    width: 100%;
    padding: 12px;
    border: 0;
    background: transparent;
    color: #d04b58;
    font:
        600 13px "DM Sans",
        sans-serif;
    text-align: left;
    cursor: pointer;
}

.logout span {
    margin-right: 10px;
}

.main-area {
    margin-left: 265px;
    min-height: 100vh;
}

.topbar {
    height: 76px;
    padding: 0 38px;
    background: #fff;
    border-bottom: 1px solid #e9edf4;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.topbar-caption {
    font-size: 9px;
    color: #3974c8;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.topbar p {
    font-size: 12px;
    color: #8592a7;
    margin: 3px 0 0;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 39px;
    height: 39px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: #2457a7;
    background: #e9f1ff;
    font-weight: 800;
}

.profile-info strong,
.profile-info small {
    display: block;
}

.profile-info strong {
    font-size: 12px;
}

.profile-info small {
    color: #9aa6b8;
    font-size: 10px;
    margin-top: 3px;
}

.page-content {
    padding: 34px 38px;
}

@media (max-width: 850px) {
    .sidebar {
        width: 75px;
        padding: 22px 10px;
    }

    .brand {
        justify-content: center;
        padding: 0 0 35px;
    }

    .brand > div:last-child,
    .menu-label,
    .nav-link > span:not(.nav-icon),
    .help-card,
    .logout {
        display: none;
    }

    .nav-link {
        justify-content: center;
        padding: 0;
    }

    .main-area {
        margin-left: 75px;
    }

    .topbar {
        padding: 0 18px;
    }

    .page-content {
        padding: 25px 18px;
    }
}
</style>
