/**
 * Template Name: NiceSchool
 * Template URL: https://bootstrapmade.com/nice-school-bootstrap-education-template/
 * Updated: May 10 2025 with Bootstrap v5.3.6
 * Author: BootstrapMade.com
 * License: https://bootstrapmade.com/license/
 */

(function () {
    "use strict";

    let glightboxInstance = null;
    let isotopeInstances = [];

    function toggleScrolled() {
        const selectBody = document.querySelector("body");
        const selectHeader = document.querySelector("#header");
        if (!selectHeader || !selectBody) return;
        if (
            !selectHeader.classList.contains("scroll-up-sticky") &&
            !selectHeader.classList.contains("sticky-top") &&
            !selectHeader.classList.contains("fixed-top")
        ) {
            return;
        }
        window.scrollY > 100
            ? selectBody.classList.add("scrolled")
            : selectBody.classList.remove("scrolled");
    }

    function toggleScrollTop() {
        const scrollTop = document.querySelector(".scroll-top");
        if (!scrollTop) return;
        window.scrollY > 100
            ? scrollTop.classList.add("active")
            : scrollTop.classList.remove("active");
    }

    function closeMobileNav() {
        const body = document.querySelector("body");
        const mobileNavToggleBtn = document.querySelector(".mobile-nav-toggle");
        if (body) {
            body.classList.remove("mobile-nav-active");
        }
        if (mobileNavToggleBtn) {
            mobileNavToggleBtn.classList.add("bi-list");
            mobileNavToggleBtn.classList.remove("bi-x");
        }
    }

    function bindNavigationEvents() {
        const mobileNavToggleBtn = document.querySelector(".mobile-nav-toggle");

        function toggleMobileNav() {
            document
                .querySelector("body")
                ?.classList.toggle("mobile-nav-active");
            mobileNavToggleBtn?.classList.toggle("bi-list");
            mobileNavToggleBtn?.classList.toggle("bi-x");
        }

        if (mobileNavToggleBtn && !mobileNavToggleBtn.dataset.bound) {
            mobileNavToggleBtn.dataset.bound = "true";
            mobileNavToggleBtn.addEventListener("click", toggleMobileNav);
        }

        document.querySelectorAll("#navmenu a").forEach((navmenu) => {
            if (navmenu.dataset.bound) return;
            navmenu.dataset.bound = "true";
            navmenu.addEventListener("click", () => {
                if (document.querySelector(".mobile-nav-active")) {
                    closeMobileNav();
                }
            });
        });

        document
            .querySelectorAll(".navmenu .toggle-dropdown")
            .forEach((toggle) => {
                if (toggle.dataset.bound) return;
                toggle.dataset.bound = "true";
                toggle.addEventListener("click", function (e) {
                    e.preventDefault();
                    this.parentNode.classList.toggle("active");
                    this.parentNode.nextElementSibling?.classList.toggle(
                        "dropdown-active",
                    );
                    e.stopImmediatePropagation();
                });
            });

        const scrollTop = document.querySelector(".scroll-top");
        if (scrollTop && !scrollTop.dataset.bound) {
            scrollTop.dataset.bound = "true";
            scrollTop.addEventListener("click", (e) => {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: "smooth",
                });
            });
        }
    }

    function initAOS() {
        if (typeof AOS === "undefined") return;
        AOS.init({
            duration: 600,
            easing: "ease-in-out",
            once: true,
            mirror: false,
        });
        if (typeof AOS.refreshHard === "function") {
            AOS.refreshHard();
        }
    }

    function initIsotope() {
        isotopeInstances.forEach((instance) => {
            try {
                instance.destroy();
            } catch (_) {}
        });
        isotopeInstances = [];

        if (
            typeof Isotope === "undefined" ||
            typeof imagesLoaded === "undefined"
        )
            return;

        document
            .querySelectorAll(".isotope-layout")
            .forEach(function (isotopeItem) {
                const container =
                    isotopeItem.querySelector(".isotope-container");
                if (!container) return;

                const layout =
                    isotopeItem.getAttribute("data-layout") ?? "masonry";
                const filter =
                    isotopeItem.getAttribute("data-default-filter") ?? "*";
                const sort =
                    isotopeItem.getAttribute("data-sort") ?? "original-order";

                let initIsotope = null;
                imagesLoaded(container, function () {
                    initIsotope = new Isotope(container, {
                        itemSelector: ".isotope-item",
                        layoutMode: layout,
                        filter: filter,
                        sortBy: sort,
                    });
                    isotopeInstances.push(initIsotope);
                });

                isotopeItem
                    .querySelectorAll(".isotope-filters li")
                    .forEach(function (filterBtn) {
                        if (filterBtn.dataset.bound) return;
                        filterBtn.dataset.bound = "true";
                        filterBtn.addEventListener("click", function () {
                            isotopeItem
                                .querySelector(
                                    ".isotope-filters .filter-active",
                                )
                                ?.classList.remove("filter-active");
                            this.classList.add("filter-active");
                            if (initIsotope) {
                                initIsotope.arrange({
                                    filter: this.getAttribute("data-filter"),
                                });
                            }
                            initAOS();
                        });
                    });
            });
    }

    function initSwiper() {
        if (typeof Swiper === "undefined") return;
        document
            .querySelectorAll(".init-swiper")
            .forEach(function (swiperElement) {
                if (swiperElement.swiper) return;
                const configEl = swiperElement.querySelector(".swiper-config");
                if (!configEl) return;

                const config = JSON.parse(configEl.innerHTML.trim());
                if (
                    swiperElement.classList.contains("swiper-tab") &&
                    typeof initSwiperWithCustomPagination === "function"
                ) {
                    initSwiperWithCustomPagination(swiperElement, config);
                } else {
                    new Swiper(swiperElement, config);
                }
            });
    }

    function initGLightbox() {
        if (
            glightboxInstance &&
            typeof glightboxInstance.destroy === "function"
        ) {
            try {
                glightboxInstance.destroy();
            } catch (_) {}
            glightboxInstance = null;
        }

        if (typeof GLightbox === "undefined") return;
        if (!document.querySelector(".glightbox")) return;

        glightboxInstance = GLightbox({
            selector: ".glightbox",
        });
    }

    function initPageFeatures() {
        const preloader = document.querySelector("#preloader");
        if (preloader) {
            preloader.remove();
        }

        toggleScrolled();
        toggleScrollTop();
        bindNavigationEvents();
        initAOS();

        if (
            typeof PureCounter !== "undefined" &&
            document.querySelector(".purecounter")
        ) {
            new PureCounter();
        }

        initIsotope();
        initSwiper();
        initGLightbox();
    }

    if (!window.__man2ScrollBound) {
        window.__man2ScrollBound = true;
        document.addEventListener("scroll", toggleScrolled, { passive: true });
        document.addEventListener("scroll", toggleScrollTop, { passive: true });
    }

    document.addEventListener("DOMContentLoaded", initPageFeatures);
    document.addEventListener("livewire:navigating", closeMobileNav);
    document.addEventListener("livewire:navigated", initPageFeatures);

    document.addEventListener("livewire:init", function () {
        if (window.Livewire && typeof window.Livewire.hook === "function") {
            window.Livewire.hook("morph.updating", ({ el, toEl }) => {
                if (!el || !toEl || el.nodeType !== 1 || toEl.nodeType !== 1) {
                    return;
                }
                if (
                    el.hasAttribute("data-aos") &&
                    toEl.hasAttribute("data-aos")
                ) {
                    if (el.classList.contains("aos-init")) {
                        toEl.classList.add("aos-init");
                    }
                    if (el.classList.contains("aos-animate")) {
                        toEl.classList.add("aos-animate");
                    }
                }
            });

            window.Livewire.hook("commit", ({ succeed }) => {
                succeed(() => {
                    queueMicrotask(() => {
                        initGLightbox();
                        if (typeof AOS !== "undefined") {
                            if (typeof AOS.refreshHard === "function") {
                                AOS.refreshHard();
                            } else if (typeof AOS.refresh === "function") {
                                AOS.refresh();
                            }
                        }
                    });
                });
            });
        }
    });
})();
