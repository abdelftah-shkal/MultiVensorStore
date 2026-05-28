<template>
    <main class="p-8">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Profile Settings</h2>
                <p class="mt-2 text-sm text-gray-500">
                    Manage your account details and personalization preferences.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Left Side: Avatar / Summary -->
            <div class="col-span-1 space-y-6">
                <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm transition-shadow hover:shadow-md">
                    <div class="relative h-32 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                    <div class="px-6 pb-6 pt-0 text-center">
                        <div class="-mt-12 mb-4 flex justify-center">
                            <div class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-white bg-indigo-100 text-3xl font-bold text-indigo-700 shadow-sm">
                                {{ profileInitials }}
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">{{ form.first_name }} {{ form.last_name }}</h3>
                        <p class="text-sm text-gray-500">{{ props.user?.email }}</p>
                        <div class="mt-6 flex justify-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                Active Member
                            </span>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-gray-100 bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
                    <h4 class="font-semibold text-gray-900">Quick Actions</h4>
                    <div class="mt-4 space-y-3">
                        <a href="#personal-info" class="flex items-center text-sm font-medium text-gray-600 transition-colors hover:text-indigo-600">
                            <svg class="mr-3 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Personal Information
                        </a>
                        <a href="#delete-account" class="flex items-center text-sm font-medium text-red-600 transition-colors hover:text-red-700">
                            <svg class="mr-3 h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            Delete Account
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="col-span-1 lg:col-span-2 space-y-8">
                <div id="personal-info" class="rounded-3xl border border-gray-100 bg-white shadow-sm transition-shadow hover:shadow-md">
                    <div class="border-b border-gray-100 px-8 py-6">
                        <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
                        <p class="mt-1 text-sm text-gray-500">Update your personal details and how we can reach you.</p>
                    </div>
                    
                    <form @submit.prevent="submit" class="p-8">
                        <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-8">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                                <div class="mt-1">
                                    <input type="text" id="first_name" v-model="form.first_name" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">{{ form.errors.first_name }}</div>
                            </div>
                            
                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                                <div class="mt-1">
                                    <input type="text" id="last_name" v-model="form.last_name" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">{{ form.errors.last_name }}</div>
                            </div>

                            <!-- Email -->
                            <div class="sm:col-span-2">
                                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                <div class="mt-1">
                                    <input type="email" id="email" v-model="form.email" class="block w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-gray-500 shadow-sm sm:text-sm" disabled />
                                </div>
                                <p class="mt-2 text-xs text-gray-500">Your email address is managed through account settings.</p>
                            </div>

                            <!-- Birthday -->
                            <div>
                                <label for="birthday" class="block text-sm font-medium text-gray-700">Birthday</label>
                                <div class="mt-1">
                                    <input type="date" id="birthday" v-model="form.birthday" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.birthday" class="mt-1 text-sm text-red-600">{{ form.errors.birthday }}</div>
                            </div>

                            <!-- Gender -->
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                                <div class="mt-1">
                                    <select id="gender" v-model="form.gender" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div v-if="form.errors.gender" class="mt-1 text-sm text-red-600">{{ form.errors.gender }}</div>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <div class="mt-1">
                                    <input type="tel" id="phone" v-model="form.phone" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</div>
                            </div>

                            <!-- Street Address -->
                            <div class="sm:col-span-2">
                                <label for="street_address" class="block text-sm font-medium text-gray-700">Street Address</label>
                                <div class="mt-1">
                                    <input type="text" id="street_address" v-model="form.street_address" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.street_address" class="mt-1 text-sm text-red-600">{{ form.errors.street_address }}</div>
                            </div>

                            <!-- City -->
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                                <div class="mt-1">
                                    <input type="text" id="city" v-model="form.city" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.city" class="mt-1 text-sm text-red-600">{{ form.errors.city }}</div>
                            </div>

                            <!-- State -->
                            <div>
                                <label for="state" class="block text-sm font-medium text-gray-700">State / Province</label>
                                <div class="mt-1">
                                    <input type="text" id="state" v-model="form.state" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.state" class="mt-1 text-sm text-red-600">{{ form.errors.state }}</div>
                            </div>

                            <!-- Postal Code -->
                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700">Postal Code</label>
                                <div class="mt-1">
                                    <input type="text" id="postal_code" v-model="form.postal_code" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                </div>
                                <div v-if="form.errors.postal_code" class="mt-1 text-sm text-red-600">{{ form.errors.postal_code }}</div>
                            </div>

                            <!-- Country -->
                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-700">Country</label>
                                <div class="mt-1">
                                    <select id="country" v-model="form.country" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">Select Country</option>
                                        <option v-for="(name, code) in countries" :key="code" :value="code">{{ name }}</option>
                                    </select>
                                </div>
                                <div v-if="form.errors.country" class="mt-1 text-sm text-red-600">{{ form.errors.country }}</div>
                            </div>
                            
                            <!-- Locale / Local -->
                            <div>
                                <label for="local" class="block text-sm font-medium text-gray-700">Language (Locale)</label>
                                <div class="mt-1">
                                    <select id="local" v-model="form.local" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        <option value="">Select Language</option>
                                        <option v-for="(name, code) in locales" :key="code" :value="code">{{ name }}</option>
                                    </select>
                                </div>
                                <div v-if="form.errors.local" class="mt-1 text-sm text-red-600">{{ form.errors.local }}</div>
                            </div>
                        </div>

                        <div class="mt-10 flex items-center justify-end gap-4 border-t border-gray-100 pt-6">
                            <transition
                                enter-active-class="transition ease-out duration-300"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-200"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <p v-if="form.recentlySuccessful" class="text-sm font-medium text-green-600">Saved successfully.</p>
                            </transition>
                            
                            <button type="button" @click="form.reset()" class="rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Reset
                            </button>
                            <button type="submit" :disabled="form.processing" class="inline-flex items-center justify-center rounded-xl border border-transparent bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-[background-color,box-shadow] hover:from-indigo-700 hover:to-purple-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-75">
                                <svg v-if="form.processing" class="-ml-1 mr-2 h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Delete Account Section -->
                <div id="delete-account" class="rounded-3xl border border-red-100 bg-white shadow-sm transition-shadow hover:shadow-md">
                    <div class="border-b border-red-100 px-8 py-6">
                        <h3 class="text-lg font-semibold text-red-600">Delete Account</h3>
                        <p class="mt-1 text-sm text-gray-500">Permanently delete your account and all of its data.</p>
                    </div>
                    <div class="px-8 py-6">
                        <div class="max-w-xl text-sm text-gray-600">
                            <p>Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>
                        </div>
                        <div class="mt-6">
                            <button type="button" @click="confirmUserDeletion" class="inline-flex items-center justify-center rounded-xl border border-transparent bg-red-100 px-5 py-2.5 text-sm font-medium text-red-700 transition-colors hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                Delete Account
                            </button>
                        </div>
                    </div>
                    
                    <!-- Delete Account Modal -->
                    <div v-if="confirmingUserDeletion" class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                        <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"></div>
                        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                                <div class="relative transform overflow-hidden rounded-2xl border border-gray-100 bg-white text-left shadow-2xl transition-[opacity,transform] sm:my-8 sm:w-full sm:max-w-lg">
                                    <form @submit.prevent="deleteUser" class="p-8">
                                        <div class="flex items-start">
                                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                            </div>
                                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                                <h3 class="text-lg font-semibold leading-6 text-gray-900" id="modal-title">Delete Account</h3>
                                                <div class="mt-2">
                                                    <p class="text-sm text-gray-500">
                                                        Are you sure you want to delete your account? All of your data will be permanently removed. This action cannot be undone. Please enter your password to confirm.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-6">
                                            <label for="password" class="sr-only">Password</label>
                                            <input
                                                type="password"
                                                id="password"
                                                ref="passwordInput"
                                                v-model="deleteForm.password"
                                                placeholder="Password"
                                                class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-red-500 focus:ring-red-500 sm:text-sm"
                                                @keyup.enter="deleteUser"
                                            />
                                            <div v-if="deleteForm.errors.password" class="mt-2 text-sm text-red-600">{{ deleteForm.errors.password }}</div>
                                        </div>
                                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                                            <button type="button" @click="closeModal" class="inline-flex w-full justify-center rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
                                                Cancel
                                            </button>
                                            <button type="submit" :disabled="deleteForm.processing" class="inline-flex w-full items-center justify-center rounded-xl border border-transparent bg-red-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 sm:w-auto">
                                                <svg v-if="deleteForm.processing" class="-ml-1 mr-2 h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                Delete Account
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { ref, computed, h, nextTick } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Layout from '../../Layouts/dashborad.vue'

defineOptions({
    layout: (h, page) =>
        h(Layout, null, {
            breadcrumb: () =>
                h(
                    'nav',
                    {
                        class: 'flex items-center text-sm text-gray-500',
                        'aria-label': 'Breadcrumb',
                    },
                    [
                        h(
                            Link,
                            {
                                href: route('dashboard.admins.index'),
                                class: 'font-medium text-gray-500 transition hover:text-gray-900',
                            },
                            {
                                default: () => 'Admin',
                            }
                        ),
                        h(
                            'span',
                            {
                                class: 'mx-2 text-gray-300',
                                'aria-hidden': 'true',
                            },
                            '/'
                        ),
                        h(
                            'span',
                            {
                                class: 'font-semibold text-gray-900',
                                'aria-current': 'page',
                            },
                            'Profile Settings'
                        ),
                    ]
                ),
            default: () => page,
        }),
})

const props = defineProps({
    mustVerifyEmail: Boolean,
    status: String,
    user: Object,
    countries: Object,
    locales: Object,
})

// Accommodating whether profile is an object or an array of objects
const profile = Array.isArray(props.user?.profile) ? props.user.profile[0] : (props.user?.profile || {})

const form = useForm({
    first_name: profile.first_name || '',
    last_name: profile.last_name || '',
    birthday: profile.birthday ? new Date(profile.birthday).toISOString().split('T')[0] : '',
    gender: profile.gender || '',
    phone: profile.phone || '',
    street_address: profile.street_address || '',
    city: profile.city || '',
    state: profile.state || '',
    postal_code: profile.postal_code || '',
    country: profile.country || '',
    local: profile.local || '',
    email: props.user?.email || '',
})

const profileInitials = computed(() => {
    const first = form.first_name ? form.first_name.charAt(0).toUpperCase() : ''
    const last = form.last_name ? form.last_name.charAt(0).toUpperCase() : ''
    return first + last || 'PR'
})

const submit = () => {
    form.patch(route('profile.update'), {
        preserveScroll: true,
    })
}

const confirmingUserDeletion = ref(false)
const passwordInput = ref(null)

const deleteForm = useForm({
    password: '',
})

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true
    nextTick(() => passwordInput.value?.focus())
}

const deleteUser = () => {
    deleteForm.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => deleteForm.reset(),
    })
}

const closeModal = () => {
    confirmingUserDeletion.value = false
    deleteForm.reset()
}
</script>
