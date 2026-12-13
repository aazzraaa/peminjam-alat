<script setup>
import Checkbox from "@/Components/Checkbox.vue";
import GuestLayout from "@/Layouts/GuestLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, useForm } from "@inertiajs/vue3";

defineProps({
    status: {
        type: String,
    },
    canResetPassword: {
        type: Boolean,
    },
});

const form = useForm({
    username: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Login" />

        <div class="login-page">
            <!-- =========================================
                 LEFT SIDE - LOGIN FORM
            ========================================== -->
            <div class="login-left">
                <!-- Decorative background -->
                <div class="circle-decoration circle-top"></div>
                <div class="circle-decoration circle-bottom"></div>

                <div class="dot-pattern dots-top"></div>
                <div class="dot-pattern dots-bottom"></div>

                <div class="login-content">
                    <!-- BRAND -->
                    <div class="brand">
                        <div class="brand-icon">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M12 3L19 6V11.5C19 16.2 16.1 19.9 12 21C7.9 19.9 5 16.2 5 11.5V6L12 3Z"
                                    fill="currentColor"
                                />
                                <path
                                    d="M12 7V16"
                                    stroke="white"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                                <path
                                    d="M8.5 10.5H15.5"
                                    stroke="white"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <span>Peminjaman Alat</span>
                    </div>

                    <!-- HEADING -->
                    <div class="login-heading">
                        <h1>Selamat datang kembali</h1>

                        <p>Silakan masuk ke akun Anda</p>
                    </div>

                    <!-- STATUS -->
                    <div v-if="status" class="status-message">
                        {{ status }}
                    </div>

                    <!-- FORM -->
                    <form @submit.prevent="submit" class="login-form">
                        <!-- USERNAME -->
                        <div class="form-group">
                            <InputLabel
                                for="username"
                                value="Username"
                                class="custom-label"
                            />

                            <div class="input-wrapper">
                                <div class="input-icon">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <circle cx="12" cy="8" r="3.5" />
                                        <path
                                            d="M5.5 20C6.2 16.7 8.4 15 12 15C15.6 15 17.8 16.7 18.5 20"
                                        />
                                    </svg>
                                </div>

                                <TextInput
                                    id="username"
                                    type="text"
                                    class="custom-input"
                                    v-model="form.username"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Masukkan username"
                                />
                            </div>

                            <InputError
                                class="input-error"
                                :message="form.errors.username"
                            />
                        </div>

                        <!-- PASSWORD -->
                        <div class="form-group password-group">
                            <InputLabel
                                for="password"
                                value="Password"
                                class="custom-label"
                            />

                            <div class="input-wrapper">
                                <div class="input-icon">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <rect
                                            x="5"
                                            y="10"
                                            width="14"
                                            height="10"
                                            rx="2"
                                        />

                                        <path
                                            d="M8 10V7.5C8 5.3 9.8 3.5 12 3.5C14.2 3.5 16 5.3 16 7.5V10"
                                        />
                                    </svg>
                                </div>

                                <TextInput
                                    id="password"
                                    type="password"
                                    class="custom-input"
                                    v-model="form.password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password"
                                />
                            </div>

                            <InputError
                                class="input-error"
                                :message="form.errors.password"
                            />
                        </div>

                        <!-- REMEMBER -->
                        <div class="login-options">
                            <label class="remember-option">
                                <Checkbox
                                    name="remember"
                                    v-model:checked="form.remember"
                                />

                                <span> Ingat saya </span>
                            </label>

                            <a :href="route('register')" class="forgot-link">
                                Daftar sekarang
                            </a>
                        </div>

                        <!-- LOGIN BUTTON -->
                        <button
                            type="submit"
                            class="login-button"
                            :disabled="form.processing"
                        >
                            <span>
                                {{ form.processing ? "Memproses..." : "Masuk" }}
                            </span>

                            <svg
                                v-if="!form.processing"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="M5 12H19" />
                                <path d="M13 6L19 12L13 18" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- =========================================
                 RIGHT SIDE - ILLUSTRATION
            ========================================== -->
            <div class="login-right">
                <!-- Background decorations -->
                <div class="right-circle right-circle-1"></div>
                <div class="right-circle right-circle-2"></div>
                <div class="right-circle right-circle-3"></div>

                <div class="right-dots dots-right-top"></div>
                <div class="right-dots dots-right-bottom"></div>

                <!-- Decorative lines -->
                <div class="decorative-line line-1"></div>
                <div class="decorative-line line-2"></div>

                <div class="illustration">
                    <!-- USER CIRCLE -->
                    <div class="user-badge">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <circle cx="12" cy="8" r="3" />

                            <path
                                d="M5.5 20C6.2 16.5 8.3 14.5 12 14.5C15.7 14.5 17.8 16.5 18.5 20"
                            />
                        </svg>
                    </div>

                    <!-- CHECKLIST -->
                    <div class="checklist-card">
                        <div class="check-row">
                            <span class="check"> ✓ </span>

                            <span class="check-line long"></span>
                        </div>

                        <div class="check-row">
                            <span class="check"> ✓ </span>

                            <span class="check-line"></span>
                        </div>

                        <div class="check-row">
                            <span class="check"> ✓ </span>

                            <span class="check-line short"></span>
                        </div>

                        <div class="check-row">
                            <span class="check"> ✓ </span>

                            <span class="check-line"></span>
                        </div>
                    </div>

                    <!-- SHIELD -->
                    <div class="shield">
                        <svg viewBox="0 0 200 230" fill="none">
                            <path
                                d="M100 10L175 40V105C175 160 143 200 100 218C57 200 25 160 25 105V40L100 10Z"
                                fill="url(#shieldGradient)"
                                stroke="#f7b6c8"
                                stroke-width="4"
                            />

                            <path
                                d="M65 112L88 135L140 78"
                                stroke="white"
                                stroke-width="13"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            <defs>
                                <linearGradient
                                    id="shieldGradient"
                                    x1="40"
                                    y1="30"
                                    x2="160"
                                    y2="210"
                                    gradientUnits="userSpaceOnUse"
                                >
                                    <stop stop-color="#a52b4b" />

                                    <stop offset="1" stop-color="#64152c" />
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>

                    <!-- LOCK -->
                    <div class="lock-card">
                        <div class="lock-body">
                            <div class="lock-hole"></div>
                        </div>

                        <div class="lock-hook"></div>
                    </div>

                    <!-- LAPTOP -->
                    <div class="laptop">
                        <div class="laptop-screen">
                            <div class="screen-header"></div>

                            <div class="screen-avatar">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >
                                    <circle cx="12" cy="8" r="3" />

                                    <path
                                        d="M5.5 20C6.2 16.5 8.3 14.5 12 14.5C15.7 14.5 17.8 16.5 18.5 20"
                                    />
                                </svg>
                            </div>

                            <div class="screen-lines">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>

                        <div class="laptop-base"></div>
                    </div>

                    <!-- PLANT -->
                    <div class="plant">
                        <div class="plant-pot"></div>

                        <div class="plant-stem"></div>

                        <div class="leaf leaf-1"></div>
                        <div class="leaf leaf-2"></div>
                        <div class="leaf leaf-3"></div>
                        <div class="leaf leaf-4"></div>
                    </div>

                    <!-- FLOATING LOCK ICON -->
                    <div class="floating-lock">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <rect x="5" y="10" width="14" height="10" rx="2" />

                            <path
                                d="M8 10V7.5C8 5.3 9.8 3.5 12 3.5C14.2 3.5 16 5.3 16 7.5V10"
                            />
                        </svg>
                    </div>
                </div>

                <!-- RIGHT TEXT -->
                <div class="right-text">
                    <h2>
                        Kelola Peminjaman
                        <br />
                        dengan Mudah
                    </h2>

                    <p>
                        Satu platform untuk mengelola alat, peminjaman,
                        pengembalian, dan aktivitas laboratorium.
                    </p>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>

<style scoped>
/* =========================================
   RESET / MAIN
========================================= */

.login-page {
    position: fixed;
    inset: 0;
    z-index: 9999;

    display: grid;
    grid-template-columns: 1.08fr 0.92fr;

    width: 100vw;
    min-height: 100vh;

    overflow: hidden;

    background: #ffffff;
}

/* =========================================
   LEFT SIDE
========================================= */

.login-left {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    min-width: 0;
    overflow: hidden;

    background: #ffffff;
}

.login-content {
    position: relative;
    z-index: 5;

    width: min(100%, 560px);

    padding: 45px 55px;
}

/* =========================================
   BRAND
========================================= */

.brand {
    display: flex;
    align-items: center;
    gap: 11px;

    margin-bottom: 58px;

    color: #67152d;

    font-size: 22px;
    font-weight: 800;
    letter-spacing: -0.5px;
}

.brand-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 38px;
    height: 38px;

    border-radius: 11px;

    background: #861f3d;

    color: white;

    box-shadow: 0 8px 20px rgba(111, 21, 48, 0.18);
}

.brand-icon svg {
    width: 25px;
    height: 25px;
}

/* =========================================
   HEADING
========================================= */

.login-heading {
    margin-bottom: 32px;
}

.login-heading h1 {
    margin: 0;

    color: #511225;

    font-size: clamp(32px, 3vw, 42px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -1.3px;
}

.login-heading p {
    margin: 10px 0 0;

    color: #8b7a80;

    font-size: 15px;
}

/* =========================================
   FORM
========================================= */

.login-form {
    width: 100%;
}

.form-group {
    margin-bottom: 21px;
}

.password-group {
    margin-bottom: 13px;
}

.custom-label {
    display: block;

    margin-bottom: 8px;

    color: #55172a !important;

    font-size: 13px !important;
    font-weight: 700 !important;
}

/* =========================================
   INPUT
========================================= */

.input-wrapper {
    position: relative;

    display: flex;
    align-items: center;

    width: 100%;
    height: 54px;

    border: 1px solid #dfd5d9;
    border-radius: 10px;

    background: #ffffff;

    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease;
}

.input-wrapper:focus-within {
    border-color: #8b1e3f;

    box-shadow: 0 0 0 4px rgba(139, 30, 63, 0.08);
}

.input-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 48px;

    color: #9c8b91;
}

.input-icon svg {
    width: 20px;
    height: 20px;
}

.custom-input {
    width: 100% !important;
    height: 100% !important;

    padding: 0 15px 0 0 !important;

    border: none !important;
    outline: none !important;

    background: transparent !important;

    color: #35101c !important;

    font-size: 14px !important;

    box-shadow: none !important;
}

.custom-input::placeholder {
    color: #b2a6aa;
}

.input-error {
    margin-top: 7px !important;

    font-size: 12px !important;
}

/* =========================================
   REMEMBER + FORGOT
========================================= */

.login-options {
    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-bottom: 22px;
}

.remember-option {
    display: flex;
    align-items: center;
    gap: 8px;

    color: #6f6267;

    font-size: 13px;

    cursor: pointer;
}

.remember-option :deep(input) {
    width: 17px;
    height: 17px;

    border-color: #b98c99;

    accent-color: #861f3d;
}

.forgot-link {
    color: #8b1e3f;

    font-size: 13px;
    font-weight: 700;

    text-decoration: underline;

    transition: color 0.2s ease;
}

.forgot-link:hover {
    color: #5f132b;
}

/* =========================================
   LOGIN BUTTON
========================================= */

.login-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    width: 100%;
    height: 52px;

    border: none;
    border-radius: 9px;

    background: linear-gradient(135deg, #8d2141, #70172f);

    color: #ffffff;

    font-size: 14px;
    font-weight: 700;

    cursor: pointer;

    box-shadow: 0 9px 20px rgba(112, 23, 47, 0.2);

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease,
        background 0.2s ease;
}

.login-button svg {
    width: 18px;
    height: 18px;

    transition: transform 0.2s ease;
}

.login-button:hover {
    background: linear-gradient(135deg, #9d294c, #7b1935);

    box-shadow: 0 12px 25px rgba(112, 23, 47, 0.28);

    transform: translateY(-1px);
}

.login-button:hover svg {
    transform: translateX(3px);
}

.login-button:active {
    transform: translateY(0);
}

.login-button:disabled {
    opacity: 0.65;

    cursor: not-allowed;

    transform: none;
}

/* =========================================
   STATUS
========================================= */

.status-message {
    margin-bottom: 18px;

    padding: 12px 14px;

    border: 1px solid #cce7d5;
    border-radius: 9px;

    background: #f0faf3;

    color: #27633a;

    font-size: 13px;
}

/* =========================================
   LEFT DECORATION
========================================= */

.circle-decoration {
    position: absolute;

    width: 260px;
    height: 260px;

    border: 1px solid rgba(134, 31, 61, 0.08);

    border-radius: 50%;

    pointer-events: none;
}

.circle-top {
    top: -150px;
    right: -110px;

    box-shadow:
        0 0 0 35px rgba(134, 31, 61, 0.025),
        0 0 0 70px rgba(134, 31, 61, 0.018);
}

.circle-bottom {
    bottom: -170px;
    right: -80px;

    box-shadow:
        0 0 0 35px rgba(134, 31, 61, 0.025),
        0 0 0 70px rgba(134, 31, 61, 0.018);
}

.dot-pattern,
.right-dots {
    position: absolute;

    width: 55px;
    height: 55px;

    background-image: radial-gradient(#9a2849 1.6px, transparent 1.6px);

    background-size: 14px 14px;

    opacity: 0.55;
}

.dots-top {
    top: 45px;
    left: 50px;
}

.dots-bottom {
    bottom: 40px;
    left: 50px;
}

/* =========================================
   RIGHT SIDE
========================================= */

.login-right {
    position: relative;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    overflow: hidden;

    min-width: 0;

    background:
        radial-gradient(
            circle at 50% 40%,
            rgba(179, 59, 91, 0.5),
            transparent 35%
        ),
        linear-gradient(145deg, #6b1731 0%, #841e3d 45%, #5c1229 100%);
}

/* =========================================
   RIGHT DECORATIONS
========================================= */

.right-circle {
    position: absolute;

    border-radius: 50%;

    border: 1px solid rgba(255, 196, 211, 0.18);
}

.right-circle-1 {
    width: 480px;
    height: 480px;

    top: -240px;
    right: -220px;
}

.right-circle-2 {
    width: 340px;
    height: 340px;

    bottom: -180px;
    left: -180px;
}

.right-circle-3 {
    width: 180px;
    height: 180px;

    bottom: 50px;
    right: 45px;

    background: rgba(255, 255, 255, 0.025);
    border: none;
}

.dots-right-top {
    top: 50px;
    right: 55px;

    background-image: radial-gradient(#f3a1b5 1.6px, transparent 1.6px);

    opacity: 0.55;
}

.dots-right-bottom {
    bottom: 50px;
    left: 55px;

    background-image: radial-gradient(#f3a1b5 1.6px, transparent 1.6px);

    opacity: 0.45;
}

.decorative-line {
    position: absolute;

    border: 1px dashed rgba(255, 218, 226, 0.35);

    border-radius: 50%;
}

.line-1 {
    width: 420px;
    height: 170px;

    top: 150px;
    left: 50%;

    transform: translateX(-50%);
}

.line-2 {
    width: 470px;
    height: 200px;

    top: 125px;
    left: 50%;

    transform: translateX(-50%);
}

/* =========================================
   ILLUSTRATION
========================================= */

.illustration {
    position: relative;

    width: 530px;
    height: 470px;

    max-width: 90%;
}

/* =========================================
   USER BADGE
========================================= */

.user-badge {
    position: absolute;

    top: 18px;
    left: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 76px;
    height: 76px;

    transform: translateX(-50%);

    border: 5px solid rgba(255, 192, 207, 0.55);
    border-radius: 50%;

    background: linear-gradient(145deg, #d85a7c, #9c2849);

    color: #fff;

    box-shadow: 0 15px 35px rgba(35, 5, 15, 0.25);
}

.user-badge svg {
    width: 36px;
    height: 36px;
}

/* =========================================
   SHIELD
========================================= */

.shield {
    position: absolute;

    top: 105px;
    left: 50%;

    width: 230px;

    transform: translateX(-50%);

    filter: drop-shadow(0 22px 25px rgba(37, 5, 16, 0.3));
}

.shield svg {
    display: block;

    width: 100%;
    height: auto;
}

/* =========================================
   CHECKLIST
========================================= */

.checklist-card {
    position: absolute;

    left: 28px;
    top: 190px;

    width: 135px;
    padding: 20px 14px;

    border-radius: 12px;

    background: linear-gradient(145deg, #f7cbd5, #dfa0b2);

    box-shadow: 0 20px 30px rgba(35, 5, 15, 0.25);

    transform: rotate(-2deg);
}

.check-row {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-bottom: 13px;
}

.check-row:last-child {
    margin-bottom: 0;
}

.check {
    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    width: 19px;
    height: 19px;

    border-radius: 5px;

    background: #9d294c;

    color: white;

    font-size: 12px;
    font-weight: 900;
}

.check-line {
    display: block;

    width: 65px;
    height: 5px;

    border-radius: 10px;

    background: #b75b76;
}

.check-line.long {
    width: 78px;
}

.check-line.short {
    width: 48px;
}

/* =========================================
   LOCK
========================================= */

.lock-card {
    position: absolute;

    left: 112px;
    bottom: 50px;

    width: 70px;
    height: 76px;

    z-index: 5;
}

.lock-body {
    position: absolute;

    left: 7px;
    bottom: 0;

    width: 56px;
    height: 48px;

    border-radius: 9px;

    background: linear-gradient(145deg, #a52d4d, #64152c);

    box-shadow: 0 15px 25px rgba(34, 3, 14, 0.3);
}

.lock-hole {
    position: absolute;

    top: 17px;
    left: 23px;

    width: 10px;
    height: 14px;

    border-radius: 6px;

    background: #3e0a1b;
}

.lock-hook {
    position: absolute;

    top: 7px;
    left: 20px;

    width: 30px;
    height: 30px;

    border: 6px solid #9c2849;
    border-bottom: none;

    border-radius: 16px 16px 0 0;
}

/* =========================================
   LAPTOP
========================================= */

.laptop {
    position: absolute;

    right: 28px;
    bottom: 32px;

    width: 190px;

    transform: rotate(-2deg);

    filter: drop-shadow(0 18px 20px rgba(35, 5, 15, 0.3));
}

.laptop-screen {
    position: relative;

    height: 122px;

    padding: 10px;

    border: 5px solid #e9b1bf;
    border-bottom: 8px solid #d38ca1;

    border-radius: 10px 10px 4px 4px;

    background: #f8dce3;
}

.screen-header {
    width: 55px;
    height: 6px;

    margin-bottom: 14px;

    border-radius: 10px;

    background: #bc5674;
}

.screen-avatar {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 48px;
    height: 48px;

    margin: 0 auto 7px;

    border-radius: 50%;

    background: #d7889e;

    color: white;
}

.screen-avatar svg {
    width: 28px;
    height: 28px;
}

.screen-lines {
    display: flex;
    flex-direction: column;
    gap: 4px;

    align-items: center;
}

.screen-lines span {
    display: block;

    width: 65px;
    height: 4px;

    border-radius: 10px;

    background: #bd6a82;
}

.screen-lines span:last-child {
    width: 42px;
}

.laptop-base {
    width: 220px;
    height: 12px;

    margin-left: -15px;

    border-radius: 0 0 18px 18px;

    background: #dca2b1;
}

/* =========================================
   PLANT
========================================= */

.plant {
    position: absolute;

    right: -2px;
    bottom: 25px;

    width: 100px;
    height: 150px;
}

.plant-pot {
    position: absolute;

    bottom: 0;
    left: 20px;

    width: 65px;
    height: 48px;

    border-radius: 5px 5px 16px 16px;

    background: linear-gradient(145deg, #c05b78, #84203e);
}

.plant-stem {
    position: absolute;

    bottom: 38px;
    left: 50px;

    width: 5px;
    height: 90px;

    border-radius: 10px;

    background: #d77b96;

    transform: rotate(-5deg);
}

.leaf {
    position: absolute;

    width: 34px;
    height: 20px;

    border-radius: 100% 0 100% 0;

    background: #d66e89;
}

.leaf-1 {
    top: 38px;
    left: 45px;

    transform: rotate(-35deg);
}

.leaf-2 {
    top: 60px;
    left: 15px;

    transform: rotate(25deg);
}

.leaf-3 {
    top: 76px;
    left: 50px;

    transform: rotate(-25deg);
}

.leaf-4 {
    top: 96px;
    left: 20px;

    transform: rotate(35deg);
}

/* =========================================
   FLOATING LOCK
========================================= */

.floating-lock {
    position: absolute;

    right: 32px;
    top: 115px;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 68px;
    height: 68px;

    border: 1px solid rgba(255, 213, 224, 0.35);
    border-radius: 50%;

    background: rgba(255, 181, 201, 0.12);

    color: #f6c1cf;

    box-shadow: 0 12px 30px rgba(37, 5, 16, 0.18);
}

.floating-lock svg {
    width: 30px;
    height: 30px;
}

/* =========================================
   RIGHT TEXT
========================================= */

.right-text {
    position: relative;
    z-index: 10;

    width: 480px;
    max-width: 82%;

    margin-top: -8px;

    text-align: center;

    color: white;
}

.right-text h2 {
    margin: 0;

    font-size: 25px;
    font-weight: 800;
    line-height: 1.25;

    letter-spacing: -0.5px;
}

.right-text p {
    max-width: 440px;

    margin: 12px auto 0;

    color: rgba(255, 235, 241, 0.75);

    font-size: 13px;
    line-height: 1.7;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 1000px) {
    .login-page {
        grid-template-columns: 1fr;
    }

    .login-left {
        min-height: 100vh;
    }

    .login-right {
        display: none;
    }

    .login-content {
        width: min(100%, 560px);
        padding: 40px;
    }
}

@media (max-width: 600px) {
    .login-content {
        padding: 30px 24px;
    }

    .brand {
        margin-bottom: 42px;
    }

    .login-heading h1 {
        font-size: 30px;
    }

    .login-options {
        gap: 10px;
    }

    .login-page {
        overflow-y: auto;
    }
}
</style>
