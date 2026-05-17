<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    sliders: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Array,
        default: () => [],
    },
})

const activeIndex = ref(0)
let intervalId = null

const activeSlide = computed(() => props.sliders[activeIndex.value] ?? null)

const showSlide = (index) => {
    if (!props.sliders.length) {
        activeIndex.value = 0
        return
    }

    activeIndex.value = (index + props.sliders.length) % props.sliders.length
}

const nextSlide = () => showSlide(activeIndex.value + 1)
const previousSlide = () => showSlide(activeIndex.value - 1)

const restartAutoplay = () => {
    if (intervalId) {
        window.clearInterval(intervalId)
    }

    if (props.sliders.length > 1) {
        intervalId = window.setInterval(nextSlide, 5000)
    }
}

onMounted(() => {
    restartAutoplay()
})

onBeforeUnmount(() => {
    if (intervalId) {
        window.clearInterval(intervalId)
    }
})
</script>

<template>
    <section class="hero-area" v-if="activeSlide">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 custom-padding-right">
                    <div class="hero-slider">
                        <div
                            class="single-slider"
                            :style="{ backgroundImage: `url(${activeSlide.image})` }"
                        >
                            <div class="content">
                                <span class="badge bg-light text-dark mb-3 px-3 py-2">
                                    {{ activeSlide.subtitle }}
                                </span>

                                <h2>{{ activeSlide.title }}</h2>

                                <p>{{ activeSlide.description }}</p>

                                <h3>
                                    <span>Now Only</span>
                                    {{ activeSlide.price }}
                                </h3>

                                <div class="button d-flex flex-wrap gap-2">
                                    <a href="#featured-products" class="btn">Shop Now</a>
                                    <Link href="/login" class="btn btn-alt">Open Account</Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
                        <div v-if="sliders.length > 1" class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-light" @click="previousSlide(); restartAutoplay()">
                                Prev
                            </button>

                            <button type="button" class="btn btn-sm btn-light" @click="nextSlide(); restartAutoplay()">
                                Next
                            </button>

                            <div class="d-flex align-items-center gap-2 ms-2">
                                <button
                                    v-for="(_, index) in sliders"
                                    :key="index"
                                    type="button"
                                    class="border-0 rounded-circle p-0"
                                    :style="{
                                        width: '10px',
                                        height: '10px',
                                        backgroundColor: index === activeIndex ? '#0167f3' : '#d7d7d7',
                                    }"
                                    :aria-label="`Go to slide ${index + 1}`"
                                    @click="showSlide(index); restartAutoplay()"
                                />
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <div
                                v-for="stat in stats"
                                :key="stat.label"
                                class="rounded bg-white px-3 py-2 shadow-sm"
                            >
                                <strong class="d-block">{{ stat.value }}</strong>
                                <span class="text-muted small">{{ stat.label }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="row">
                        <div class="col-lg-12 col-md-6 col-12 md-custom-padding">
                            <div
                                class="hero-small-banner"
                                :style="{ backgroundImage: 'url(/assets/images/hero/slider-bnr.jpg)' }"
                            >
                                <div class="content">
                                    <h2>Multi-vendor ready</h2>
                                    <p>Structure the store around reusable Vue sections instead of static HTML pages.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="hero-small-banner style2">
                                <div class="content">
                                    <h2>Fast admin handoff</h2>
                                    <p>Clear sections for promos, categories, products, and trust signals.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
