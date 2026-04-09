gsap.registerPlugin(ScrollTrigger);

select = (e) => document.querySelector(e);
selectAll = (e) => document.querySelectorAll(e);

// Marketing page - Card scroll animation (PC only)
(function () {
    const benefitSection = document.querySelector("#benefit");
    if (!benefitSection) return;

    // Only enable on PC (> 1024px)
    const isMobile = window.innerWidth <= 1024;
    if (isMobile) return;

    const slides = [".item-slide-1", ".item-slide-2", ".item-slide-3", ".item-slide-4"];
    const slideCount = slides.length;

    const config = {
        scrollDistance: 1800,
        startOffset: "top-=155",
        fadeDuration: 0.45,
        solutionDuration: 0.65,
        slideY: 30,
        solutionY: 40,
        snapDuration: { min: 0.4, max: 0.9 },
    };

    // --- Initial state ---
    gsap.set(".wrap-item-slide", { position: "relative" });
    gsap.set(".item-slide", { position: "absolute", top: 0, left: 0, width: "100%" });
    gsap.set(".item-slide-1", { opacity: 1, y: 0 });
    gsap.set(".item-slide-2, .item-slide-3, .item-slide-4", { opacity: 0, y: config.slideY });
    gsap.set(".item-slide-1 .solution", { y: 0, opacity: 1 });
    gsap.set(".item-slide-2 .solution, .item-slide-3 .solution, .item-slide-4 .solution", {
        y: config.solutionY,
        opacity: 0,
    });
    gsap.set(".bx-marketing", { opacity: 0, y: 40 });

    // Set container height
    const firstSlideEl = document.querySelector(".item-slide-1");
    if (firstSlideEl) {
        gsap.set(".wrap-item-slide", { height: firstSlideEl.offsetHeight });
    }

    let currentSlide = 0;
    let currentTimeline = null;

    // Snap points: evenly distributed (4 slides -> 0, 1/3, 2/3, 1)
    const snapPoints = [];
    for (let i = 0; i < slideCount; i++) {
        snapPoints.push(i / (slideCount - 1));
    }

    function progressToSlide(progress) {
        const raw = progress * (slideCount - 1);
        return Math.min(Math.round(raw), slideCount - 1);
    }

    function animateProgressBar(slideIndex) {
        slides.forEach((_, i) => {
            const progressEl = document.querySelector(`${slides[i]} .progress`);
            if (!progressEl) return;
            const targetHeight = ((slideIndex + 1) / slideCount) * 100;
            gsap.to(progressEl, {
                height: targetHeight + "%",
                duration: config.fadeDuration,
                ease: "power2.out",
            });
        });
    }

    function transitionToSlide(from, to) {
        if (from === to) return;

        // Kill in-progress animation and jump to end state
        if (currentTimeline) {
            currentTimeline.progress(1);
            currentTimeline.kill();
            currentTimeline = null;
        }

        const direction = to > from ? 1 : -1;

        // Hide all slides except the target
        slides.forEach((sel, i) => {
            if (i !== to) {
                gsap.set(sel, { opacity: 0 });
                gsap.set(`${sel} .solution`, { opacity: 0, y: config.solutionY });
            }
        });

        const tl = gsap.timeline({
            onComplete: () => {
                currentTimeline = null;
            },
        });
        currentTimeline = tl;

        const nextSlideEl = document.querySelector(slides[to]);
        if (nextSlideEl) {
            tl.to(
                ".wrap-item-slide",
                {
                    height: nextSlideEl.offsetHeight,
                    duration: config.fadeDuration,
                    ease: "power2.out",
                },
                0
            );
        }

        tl.set(slides[to], { y: config.slideY * direction * 0.5, opacity: 0 }, 0);
        tl.to(
            slides[to],
            {
                opacity: 1,
                y: 0,
                duration: config.fadeDuration,
                ease: "power2.out",
            },
            0
        );

        tl.to(
            `${slides[to]} .solution`,
            {
                y: 0,
                opacity: 1,
                duration: config.solutionDuration,
                ease: "power2.out",
            },
            config.fadeDuration * 0.5
        );

        animateProgressBar(to);
        currentSlide = to;
    }

    // --- Main ScrollTrigger ---
    ScrollTrigger.create({
        trigger: "#benefit",
        start: config.startOffset,
        end: "+=" + config.scrollDistance,
        pin: true,
        markers: false,
        snap: {
            snapTo: snapPoints,
            duration: config.snapDuration,
            delay: 0,
            ease: "power1.inOut",
        },
        onUpdate: (self) => {
            const nextSlide = progressToSlide(self.progress);
            if (nextSlide !== currentSlide) {
                transitionToSlide(currentSlide, nextSlide);
            }
        },
        onEnter: () => {
            gsap.to(".item-slide-1 .solution", {
                y: 0,
                opacity: 1,
                duration: config.solutionDuration,
                ease: "power2.out",
            });
            animateProgressBar(0);
        },
    });

    // --- BX Marketing reveal after last slide ---
    ScrollTrigger.create({
        trigger: ".bx-marketing",
        start: "top 85%",
        once: true,
        onEnter: () => {
            gsap.to(".bx-marketing", {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: "power2.out",
            });
        },
    });
})();
