gsap.registerPlugin(ScrollTrigger);

// Navbar scroll behavior
window.addEventListener('scroll', () => {
  document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
});

const tl = gsap.timeline({
  scrollTrigger: {
    trigger: ".master",
    start: "top top",
    end: "bottom bottom",
    scrub: 1.5,
  }
});

// PHASE 1 ? PHASE 2 SEQUENCE

// Step 0: Very subtle zoom on initial image
tl.to("#mainImg", {
  scale: 1.08,
  duration: 0.3,
  ease: "none"
})

// Step 1: Fade in overlay, fade out hero text  
.to("#imgOverlay", { opacity: 1, duration: 0.4 }, 0.1)
.to("#phase1", { opacity: 0, y: -40, duration: 0.5, ease: "power2.in" }, 0.2)

// Step 2: Image collapses from full-screen to card (the MAGIC)
.to("#imgWrap", {
  borderRadius: "28px",
  width: "340px",
  height: "480px",
  top: "50%",
  left: "50%",
  xPercent: -50,
  yPercent: -50,
  duration: 1.8,
  ease: "expo.inOut",
  boxShadow: "0 60px 120px rgba(0,0,0,0.9), 0 0 0 1px rgba(139,92,246,0.3)"
}, 0.5)

// Step 3: Background word swells
.to("#bgWord", { scale: 1.15, opacity: 0.1, duration: 1 }, 0.8)

// Step 4: Move card-image to left side
.to("#imgWrap", {
  left: "15%",
  xPercent: 0,
  duration: 1.2,
  ease: "expo.inOut"
}, 1.5)

// Step 5: Reveal the whole card phase container
.to("#phase2", {
  opacity: 1,
  y: 0,
  duration: 0.8,
  ease: "power3.out"
}, 2.0)

// Step 6: Slide in the text content
.to("#cardText", {
  opacity: 1,
  x: 0,
  duration: 0.9,
  ease: "power3.out"
}, 2.3);

// Feature cards stagger
gsap.to(".gc", {
  scrollTrigger: {
    trigger: "#featureCards",
    start: "top 75%"
  },
  opacity: 1,
  y: 0,
  duration: 0.8,
  stagger: 0.12,
  ease: "back.out(1.4)"
});

// Role cards
gsap.to(".role-card", {
  scrollTrigger: {
    trigger: ".role-compare",
    start: "top 80%"
  },
  opacity: 1,
  y: 0,
  duration: 0.7,
  stagger: 0.15,
  ease: "power3.out"
});

// CTA band
gsap.to("#ctaBand", {
  scrollTrigger: {
    trigger: "#ctaBand",
    start: "top 85%"
  },
  opacity: 1,
  y: 0,
  duration: 0.8,
  ease: "power3.out"
});
