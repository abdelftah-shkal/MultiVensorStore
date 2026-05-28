<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    href: {
        type: String,
        default: null,
    },
    variant: {
        type: String,
        default: 'primary',
    },
    type: {
        type: String,
        default: 'button',
    },
    block: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
})

const component = computed(() => (props.href ? Link : 'button'))

const classes = computed(() => {
    const variantMap = {
        primary: 'store-btn-primary',
        secondary: 'store-btn-secondary',
        ghost: 'store-btn-ghost',
    }

    return [
        'store-btn',
        variantMap[props.variant] ?? variantMap.primary,
        props.block ? 'w-full' : '',
        props.disabled ? 'cursor-not-allowed opacity-60' : '',
    ]
})
</script>

<template>
    <component
        :is="component"
        :href="href || undefined"
        :type="href ? undefined : type"
        :disabled="href ? undefined : disabled"
        :class="classes"
    >
        <slot />
    </component>
</template>
