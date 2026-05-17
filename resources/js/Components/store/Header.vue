<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'

const currencies = ['$ USD', 'EUR', '$ CAD']
const languages = ['English', 'Arabic', 'French']

const cartItems = ref([
    {
        id: 1,
        title: 'Apple Watch Series 6',
        quantity: 1,
        amount: '$99.00',
        image: '/assets/images/header/cart-items/item1.jpg',
    },
    {
        id: 2,
        title: 'Wi-Fi Smart Camera',
        quantity: 1,
        amount: '$35.00',
        image: '/assets/images/header/cart-items/item2.jpg',
    },
])
</script>

<template>
    <header class="header navbar-area">
        <div class="topbar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-4 col-12">
                        <ul class="menu-top-link d-flex gap-2 list-unstyled mb-0">
                            <li>
                                <select class="form-select">
                                    <option v-for="currency in currencies" :key="currency">
                                        {{ currency }}
                                    </option>
                                </select>
                            </li>

                            <li>
                                <select class="form-select">
                                    <option v-for="language in languages" :key="language">
                                        {{ language }}
                                    </option>
                                </select>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-4 col-12 text-center">
                        <Link href="/">Home</Link>
                        <a href="#featured-products" class="ms-3">Products</a>
                        <a href="#newsletter" class="ms-3">Newsletter</a>
                    </div>

                    <div class="col-lg-4 col-md-4 col-12 text-end">
                        <Link href="/login">Sign In</Link>
                        <Link href="/register" class="ms-3">Register</Link>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-middle">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-3 col-7">
                        <Link href="/" class="navbar-brand">
                            <img src="/assets/images/logo/logo.svg" alt="Logo">
                        </Link>
                    </div>

                    <div class="col-lg-5 col-md-7 d-xs-none">
                        <div class="navbar-search search-style-5">
                            <div class="search-input">
                                <input type="text" placeholder="Search">
                            </div>

                            <div class="search-btn">
                                <button type="button">
                                    <i class="lni lni-search-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-2 col-5">
                        <div class="navbar-cart">
                            <div class="cart-items">
                                <button type="button" class="main-btn border-0 bg-transparent">
                                    <i class="lni lni-cart"></i>
                                    <span class="total-items">{{ cartItems.length }}</span>
                                </button>

                                <div class="shopping-item">
                                    <ul class="shopping-list">
                                        <li v-for="item in cartItems" :key="item.id">
                                            <div class="cart-img-head">
                                                <img :src="item.image" :alt="item.title">
                                            </div>

                                            <div class="content">
                                                <h4>{{ item.title }}</h4>
                                                <p class="quantity">{{ item.quantity }}x - {{ item.amount }}</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
