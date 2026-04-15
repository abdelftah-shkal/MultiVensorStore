<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="h-16 flex items-center px-6 border-b border-gray-200">
                    <h1 class="text-lg font-semibold text-gray-900">Admin Panel</h1>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-900 bg-gray-100 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Vendors
                    </a>
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Products
                    </a>
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Orders
                    </a>
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        Transactions
                    </a>
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        Reviews
                    </a>
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Analytics
                    </a>
                </nav>

                <!-- Settings -->
                <div class="px-4 py-4 border-t border-gray-200 space-y-1">
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.375-1.358 2.426-1.358 2.801 0a1.785 1.785 0 003.042 1.258c1.204.667 1.204 2.485 0 3.152a1.785 1.785 0 00-.768 3.042c-1.358.375-1.358 2.426 0 2.801a1.785 1.785 0 001.258 3.042c.667 1.204.667 1.204 0 2.485a1.785 1.785 0 00-3.042 1.258c-.375 1.358-2.426 1.358-2.801 0a1.785 1.785 0 00-3.042-1.258c-1.204-.667-1.204-2.485 0-3.152a1.785 1.785 0 00.768-3.042c1.358-.375 1.358-2.426 0-2.801a1.785 1.785 0 00-1.258-3.042c-.667-1.204-.667-1.204 0-2.485a1.785 1.785 0 003.042-1.258z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8" />
                        </svg>
                        Settings
                    </a>
                    <a href="#" class="flex items-center px-4 py-2.5 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="pl-64">
            <!-- Top Header -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 sticky top-0 z-10">
                <div class="flex items-center flex-1">
                    <div class="w-96">
                        <div class="relative">
                            <input type="text" placeholder="Search..." class="w-full pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400" />
                            <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-md">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1.5 right-1.5 h-2 w-2 bg-gray-900 rounded-full"></span>
                    </button>
                    <div class="flex items-center space-x-3">
                        <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                            <span class="text-sm font-medium text-gray-700">A</span>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Admin</span>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <main class="p-8">
                <!-- Page Title -->
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold text-gray-900">Dashboard</h2>
                    <p class="mt-1 text-sm text-gray-500">Welcome back! Here's what's happening with your store.</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Revenue -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                                <p class="text-2xl font-semibold text-gray-900 mt-1">$45,231</p>
                                <p class="text-xs text-gray-500 mt-1">+12% from last month</p>
                            </div>
                            <div class="h-12 w-12 rounded-md bg-gray-100 flex items-center justify-center">
                                <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Orders -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Orders</p>
                                <p class="text-2xl font-semibold text-gray-900 mt-1">1,234</p>
                                <p class="text-xs text-gray-500 mt-1">+8% from last month</p>
                            </div>
                            <div class="h-12 w-12 rounded-md bg-gray-100 flex items-center justify-center">
                                <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Vendors -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Vendors</p>
                                <p class="text-2xl font-semibold text-gray-900 mt-1">56</p>
                                <p class="text-xs text-gray-500 mt-1">+4 new this week</p>
                            </div>
                            <div class="h-12 w-12 rounded-md bg-gray-100 flex items-center justify-center">
                                <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c6-.002.668-3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.356.37-.402.648-1.857m0 0a3 3 0 015.356 0M7 20v-2c1.11 0 2.08.402 2.599 1M5.356 18.143A3.997 3.997 0 017 20" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Products -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Products</p>
                                <p class="text-2xl font-semibold text-gray-900 mt-1">3,456</p>
                                <p class="text-xs text-gray-500 mt-1">+120 this week</p>
                            </div>
                            <div class="h-12 w-12 rounded-md bg-gray-100 flex items-center justify-center">
                                <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Two Column Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Recent Orders -->
                    <div class="bg-white rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div v-for="order in recentOrders" :key="order.id" class="flex items-center justify-between py-2">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-10 w-10 rounded-md bg-gray-100 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-700">{{ order.initials }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ order.customer }}</p>
                                            <p class="text-xs text-gray-500">{{ order.date }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">{{ order.amount }}</p>
                                        <p class="text-xs" :class="statusColor(order.status)">{{ order.status }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Vendors -->
                    <div class="bg-white rounded-lg border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Top Vendors</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div v-for="vendor in topVendors" :key="vendor.id" class="flex items-center justify-between py-2">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-700">{{ vendor.initials }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ vendor.name }}</p>
                                            <p class="text-xs text-gray-500">{{ vendor.products }} products</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">{{ vendor.sales }} sales</p>
                                        <p class="text-xs text-gray-500">{{ vendor.revenue }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Vendor Approvals -->
                <div class="bg-white rounded-lg border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Pending Vendor Approvals</h3>
                        <button class="text-sm font-medium text-gray-600 hover:text-gray-900">View All</button>
                    </div>
                    <div class="p-6">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <th class="pb-3">Vendor</th>
                                    <th class="pb-3">Email</th>
                                    <th class="pb-3">Applied Date</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-for="pending in pendingVendors" :key="pending.id">
                                    <td class="py-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                                <span class="text-xs font-medium text-gray-700">{{ pending.initials }}</span>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">{{ pending.name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 text-sm text-gray-500">{{ pending.email }}</td>
                                    <td class="py-4 text-sm text-gray-500">{{ pending.date }}</td>
                                    <td class="py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ pending.status }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <button class="px-3 py-1 text-xs font-medium text-white bg-gray-900 rounded-md hover:bg-gray-800">Approve</button>
                                            <button class="px-3 py-1 text-xs font-medium text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Reject</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'

const recentOrders = ref([
    { id: 1, customer: 'John Doe', initials: 'JD', date: 'Apr 14, 2026', amount: '$120.00', status: 'Completed' },
    { id: 2, customer: 'Jane Smith', initials: 'JS', date: 'Apr 13, 2026', amount: '$85.50', status: 'Processing' },
    { id: 3, customer: 'Bob Johnson', initials: 'BJ', date: 'Apr 13, 2026', amount: '$250.00', status: 'Completed' },
    { id: 4, customer: 'Alice Brown', initials: 'AB', date: 'Apr 12, 2026', amount: '$45.00', status: 'Pending' },
    { id: 5, customer: 'Charlie Wilson', initials: 'CW', date: 'Apr 11, 2026', amount: '$175.25', status: 'Completed' },
])

const topVendors = ref([
    { id: 1, name: 'Tech Store', initials: 'TS', products: 245, sales: 1234, revenue: '$45,231' },
    { id: 2, name: 'Fashion Hub', initials: 'FH', products: 189, sales: 987, revenue: '$32,450' },
    { id: 3, name: 'Home Essentials', initials: 'HE', products: 156, sales: 756, revenue: '$28,900' },
    { id: 4, name: 'Sports Gear', initials: 'SG', products: 134, sales: 654, revenue: '$24,500' },
    { id: 5, name: 'Book Corner', initials: 'BC', products: 298, sales: 543, revenue: '$18,750' },
])

const pendingVendors = ref([
    { id: 1, name: 'Mike Davis', initials: 'MD', email: 'mike@example.com', date: 'Apr 12, 2026', status: 'Pending' },
    { id: 2, name: 'Sarah Lee', initials: 'SL', email: 'sarah@example.com', date: 'Apr 11, 2026', status: 'Pending' },
    { id: 3, name: 'David Clark', initials: 'DC', email: 'david@example.com', date: 'Apr 10, 2026', status: 'Pending' },
])

const statusColor = (status) => {
    switch (status) {
        case 'Completed':
            return 'text-gray-600'
        case 'Processing':
            return 'text-gray-500'
        case 'Pending':
            return 'text-gray-400'
        default:
            return 'text-gray-500'
    }
}
</script>
