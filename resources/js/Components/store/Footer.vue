<script setup>
const infoLinks = ['About Us', 'Contact Us', 'Vendor Program', 'FAQs']
const departmentLinks = ['Computers', 'Smart Devices', 'TV & Audio', 'Cameras']
const socialLinks = [
    { icon: 'lni-facebook-filled', label: 'Facebook' },
    { icon: 'lni-twitter-original', label: 'Twitter' },
    { icon: 'lni-instagram', label: 'Instagram' },
    { icon: 'lni-linkedin-original', label: 'LinkedIn' },
]
</script>

<template>
    <footer class="footer">
        <div class="footer-top">
            <div class="container">
                <div class="inner-content">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-12 col-12">
                            <div class="footer-logo">
                                <a href="/">
                                    <img src="/assets/images/logo/white-logo.svg" alt="Store logo">
                                </a>
                                <p class="mt-3 text-white-50">
                                    A cleaner Vue storefront foundation for your Laravel multi-vendor project.
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-8 col-md-12 col-12">
                            <div class="footer-newsletter">
                                <h4 class="title">
                                    Subscribe to our Newsletter
                                    <span>Get the latest product drops, promos, and marketplace updates.</span>
                                </h4>

                                <div class="newsletter-form-head">
                                    <form class="newsletter-form">
                                        <input name="EMAIL" placeholder="Email address here..." type="email">
                                        <div class="button">
                                            <button type="submit" class="btn">
                                                Subscribe
                                                <span class="dir-part"></span>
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

        <div class="footer-middle">
            <div class="container">
                <div class="bottom-inner">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="single-footer f-contact">
                                <h3>Get In Touch With Us</h3>
                                <p class="phone">Phone: +20 100 123 4567</p>
                                <ul>
                                    <li><span>Monday-Friday:</span> 9.00 am - 8.00 pm</li>
                                    <li><span>Saturday:</span> 10.00 am - 6.00 pm</li>
                                </ul>
                                <p class="mail">
                                    <a href="mailto:support@multivendor.test">support@multivendor.test</a>
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-6 col-12">
                            <div class="single-footer f-link">
                                <h3>Information</h3>
                                <ul>
                                    <li v-for="link in infoLinks" :key="link">
                                        <a href="javascript:void(0)">{{ link }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="single-footer f-link">
                                <h3>Departments</h3>
                                <ul>
                                    <li v-for="link in departmentLinks" :key="link">
                                        <a href="javascript:void(0)">{{ link }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="single-footer our-app">
                                <h3>Why Shop Here</h3>
                                <ul>
                                    <li>Verified vendors and organized product categories.</li>
                                    <li>Reusable Vue sections that are easier to maintain.</li>
                                    <li>Responsive storefront structure with shared layout components.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="inner-content">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-12">
                            <div class="payment-gateway">
                                <span>We Accept:</span>
                                <img src="/assets/images/footer/credit-cards-footer.png" alt="Payment methods">
                            </div>
                        </div>

                        <div class="col-lg-4 col-12">
                            <div class="copyright">
                                <p>Built for the Laravel multi-vendor storefront.</p>
                            </div>
                        </div>

                        <div class="col-lg-4 col-12">
                            <ul class="socila">
                                <li><span>Follow Us On:</span></li>
                                <li v-for="social in socialLinks" :key="social.label">
                                    <a href="javascript:void(0)" :aria-label="social.label">
                                        <i class="lni" :class="social.icon"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>
