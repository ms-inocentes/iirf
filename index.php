<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IIR-101 | Getting Started</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .form-spine {
            border-left: 4px solid #af101a;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
        }
        .transition-interaction {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "surface-container": "#dbf1fe",
                      "on-tertiary-fixed-variant": "#004d65",
                      "tertiary-fixed": "#bee9ff",
                      "secondary-container": "#fec330",
                      "surface-tint": "#ba1a20",
                      "surface": "#f3faff",
                      "on-background": "#071e27",
                      "on-tertiary-fixed": "#001f2a",
                      "surface-variant": "#cfe6f2",
                      "on-tertiary-container": "#e9f7ff",
                      "on-primary-fixed-variant": "#930010",
                      "primary-fixed": "#ffdad6",
                      "tertiary": "#005f7b",
                      "outline": "#8f6f6c",
                      "on-tertiary": "#ffffff",
                      "on-secondary-fixed-variant": "#5c4300",
                      "secondary": "#795900",
                      "error-container": "#ffdad6",
                      "on-error-container": "#93000a",
                      "on-surface": "#071e27",
                      "surface-container-lowest": "#ffffff",
                      "surface-container-high": "#d5ecf8",
                      "on-secondary-container": "#6f5100",
                      "background": "#f3faff",
                      "inverse-surface": "#1e333c",
                      "surface-container-highest": "#cfe6f2",
                      "secondary-fixed-dim": "#f8bd2a",
                      "surface-container-low": "#e6f6ff",
                      "outline-variant": "#e4beba",
                      "error": "#ba1a1a",
                      "inverse-on-surface": "#dff4ff",
                      "on-primary-container": "#fff2f0",
                      "surface-dim": "#c7dde9",
                      "on-secondary-fixed": "#261a00",
                      "primary-fixed-dim": "#ffb3ac",
                      "on-surface-variant": "#5b403d",
                      "inverse-primary": "#ffb3ac",
                      "primary": "#af101a",
                      "tertiary-fixed-dim": "#7bd1f8",
                      "surface-bright": "#f3faff",
                      "on-primary": "#ffffff",
                      "on-primary-fixed": "#410003",
                      "on-secondary": "#ffffff",
                      "secondary-fixed": "#ffdfa0",
                      "on-error": "#ffffff",
                      "tertiary-container": "#00799c",
                      "primary-container": "#d32f2f"
              },
              "borderRadius": {
                      "DEFAULT": "0.125rem",
                      "lg": "0.25rem",
                      "xl": "0.5rem",
                      "full": "0.75rem"
              },
              "spacing": {
                      "container-max": "800px",
                      "margin-desktop": "32px",
                      "input-gap": "16px",
                      "gutter": "24px",
                      "margin-mobile": "16px",
                      "section-gap": "48px",
                      "unit": "4px"
              },
              "fontFamily": {
                      "headline-lg-mobile": ["Public Sans"],
                      "body-lg": ["Public Sans"],
                      "headline-lg": ["Public Sans"],
                      "label-bold": ["Public Sans"],
                      "label-md": ["Public Sans"],
                      "headline-md": ["Public Sans"],
                      "headline-xl": ["Public Sans"],
                      "body-md": ["Public Sans"]
              },
              "fontSize": {
                      "headline-lg-mobile": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                      "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                      "headline-lg": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                      "label-bold": ["12px", {"lineHeight": "16px", "fontWeight": "700"}],
                      "label-md": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                      "headline-md": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                      "headline-xl": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}]
              }
            },
          },
        }
    </script>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-secondary-container selection:text-on-secondary-container min-h-screen flex flex-col">
<!-- TopNavBar -->
<header class="bg-surface border-b border-outline-variant fixed top-0 w-full z-50">
<div class="flex justify-between items-center w-full px-8 max-w-7xl mx-auto h-16">
<div class="flex items-center">
<div class="text-headline-lg font-headline-lg font-bold text-primary border-l-4 border-primary pl-4">IIRF</div>
</div>
<nav class="hidden md:flex gap-8 items-center h-full flex-1 justify-center">
<a class="text-primary border-b-2 border-secondary-container font-bold pb-1 font-label-md text-label-md transition-all active:scale-95" href="index.php">Home</a>
<a class="text-on-surface-variant font-medium font-label-md text-label-md hover:text-primary hover:bg-surface-container-low transition-all active:scale-95" href="form.php">IIR-101 Form</a>
</nav>
</div>
</header>
<main class="pt-24 pb-section-gap flex-grow">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop space-y-12">
<!-- Hero Section -->
<section class="flex flex-col md:flex-row items-center gap-8 bg-surface-container-lowest rounded-xl border border-outline-variant p-8 md:p-12">
<div class="w-full md:w-3/5 space-y-6">
<h1 class="font-headline-xl text-headline-xl text-primary uppercase tracking-tight">Individual Inventory Record FORM</h1>
<div class="w-16 h-1 bg-secondary-container"></div>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
                        Form IIR-101 is a critical instrument designed to capture a comprehensive profile of your academic, personal, and medical history. This record enables our institution to tailor guidance, academic support, and specialized services to your unique developmental needs.
                    </p>
</div>
<div class="w-full md:w-2/5">
<div class="relative overflow-hidden rounded-xl h-[240px] bg-surface-container-high border border-outline-variant shadow-sm">
<img alt="Institutional Record Keeping" class="object-cover w-full h-full opacity-90 grayscale hover:grayscale-0 transition-all duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBf6M6CQ8fOBLbWVWmnsJ5XAME6wGpLdQ95qTD8PyVmHDTmOf5hLO-NCbpKTHaeEZRJiEGX8NDJM85yP5TnQ3KjWiIGn-CKyvoAkA1d1opP_OyspOV7Itk70yhVMPV7wmjLwt_FPm2zBQmc6cT4kwP2MDOuRaLhbV67ykMv3bU_hlMAfq2Bk3EpW-BPEYFkqsZ6OcHJUGLoN-4t1fi51oNpFwCKHUh0RQxMYPPmi2DdXc7Lvqm8_owuzhzgM12HAGG5c8AjcBtFXKBv"/>
</div>
</div>
</section>
<!-- Collection Framework Section (Horizontal Progression) -->
<section class="space-y-8">
<div class="flex flex-col items-center gap-3 text-center">
<h2 class="font-headline-md text-headline-md border-b-4 border-primary pb-2 px-4">Collection Framework</h2>
</div>
<div class="relative">
<!-- Progress Line (Hidden on mobile) -->
<div class="hidden lg:block absolute top-1/2 left-0 w-full h-0.5 bg-outline-variant -translate-y-1/2 z-0"></div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
<!-- Step 1: Personal Profile -->
<div class="bg-surface p-6 border border-outline-variant hover:border-primary transition-interaction group flex flex-col items-center text-center relative">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold mb-4 ring-8 ring-background">1</div>
<span class="material-symbols-outlined text-primary mb-2 text-3xl">badge</span>
<h3 class="font-label-bold text-label-bold text-primary mb-1 uppercase tracking-wide">Personal Profile</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Identity details, citizenship status, and current living arrangements.</p>
</div>
<!-- Step 2: Educational History -->
<div class="bg-surface p-6 border border-outline-variant hover:border-primary transition-interaction group flex flex-col items-center text-center relative">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold mb-4 ring-8 ring-background">2</div>
<span class="material-symbols-outlined text-primary mb-2 text-3xl">history_edu</span>
<h3 class="font-label-bold text-label-bold text-primary mb-1 uppercase tracking-wide">Educational History</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Chronological list of prior institutions and honors received.</p>
</div>
<!-- Step 3: Family Background -->
<div class="bg-surface p-6 border border-outline-variant hover:border-primary transition-interaction group flex flex-col items-center text-center relative">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold mb-4 ring-8 ring-background">3</div>
<span class="material-symbols-outlined text-primary mb-2 text-3xl">family_history</span>
<h3 class="font-label-bold text-label-bold text-primary mb-1 uppercase tracking-wide">Family Background</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Guardian information, sibling details, and socio-economic data.</p>
</div>
<!-- Step 4: Medical & Tests -->
<div class="bg-surface p-6 border border-outline-variant hover:border-primary transition-interaction group flex flex-col items-center text-center relative">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold mb-4 ring-8 ring-background">4</div>
<span class="material-symbols-outlined text-primary mb-2 text-3xl">clinical_notes</span>
<h3 class="font-label-bold text-label-bold text-primary mb-1 uppercase tracking-wide">Medical &amp; Test Data</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Physical health history and recent standardized test results.</p>
</div>
</div>
</div>
</section>
<!-- Bottom Layout: Checklist and Action -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
<!-- Preparation Checklist -->
<section class="lg:col-span-2">
<div class="bg-surface-container-low border border-outline-variant p-8 rounded-xl h-full">
<h2 class="font-headline-md text-headline-md mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-body-lg" style='font-variation-settings: "FILL" 1;'>assignment_turned_in</span>
                            Ready to Start?
                        </h2>
<p class="font-label-md text-label-md text-on-surface-variant mb-8">Ensure you have the following documentation accessible before initiating the IIR-101 process.</p>
<ul class="grid grid-cols-1 md:grid-cols-2 gap-x-gutter gap-y-6">
<li class="flex items-start gap-4 group cursor-pointer">
<div class="mt-1 w-5 h-5 flex-shrink-0 rounded-full border-2 border-primary flex items-center justify-center transition-colors bg-primary">
<span class="material-symbols-outlined text-[12px] text-on-primary">check</span>
</div>
<div>
<span class="font-label-bold text-label-bold block">Student Profile Data</span>
<span class="text-label-md text-on-surface-variant">Prepare your Student ID, enrollment dates, and personal contact details.</span>
</div>
</li>
<li class="flex items-start gap-4 group cursor-pointer">
<div class="mt-1 w-5 h-5 flex-shrink-0 rounded-full border-2 border-primary flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[12px] text-primary group-hover:text-on-primary">check</span>
</div>
<div>
<span class="font-label-bold text-label-bold block">Academic History</span>
<span class="text-label-md text-on-surface-variant">Have your previous school names, years graduated, and GPA/honors ready.</span>
</div>
</li>
<li class="flex items-start gap-4 group cursor-pointer">
<div class="mt-1 w-5 h-5 flex-shrink-0 rounded-full border-2 border-primary flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[12px] text-primary group-hover:text-on-primary">check</span>
</div>
<div>
<span class="font-label-bold text-label-bold block">Family &amp; Financial Info</span>
<span class="text-label-md text-on-surface-variant">You'll need parent/guardian details, sibling information, and household income estimates.</span>
</div>
</li>
<li class="flex items-start gap-4 group cursor-pointer">
<div class="mt-1 w-5 h-5 flex-shrink-0 rounded-full border-2 border-primary flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[12px] text-primary group-hover:text-on-primary">check</span>
</div>
<div>
<span class="font-label-bold text-label-bold block">Health &amp; Medical Records</span>
<span class="text-label-md text-on-surface-variant">Note down any vision, hearing, or speech concerns and recent medical consultations.</span>
</div>
</li>
<li class="flex items-start gap-4 group cursor-pointer md:col-span-2">
<div class="mt-1 w-5 h-5 flex-shrink-0 rounded-full border-2 border-primary flex items-center justify-center transition-colors">
<span class="material-symbols-outlined text-[12px] text-primary group-hover:text-on-primary">check</span>
</div>
<div>
<span class="font-label-bold text-label-bold block">Test Results</span>
<span class="text-label-md text-on-surface-variant">Gather raw scores and percentiles from recent standardized entrance exams.</span>
</div>
</li>
</ul>
</div>
</section>
<!-- Action Area -->
<section class="flex flex-col items-center justify-center bg-surface-container border-2 border-dashed border-outline-variant rounded-xl text-center py-12 px-8 h-full">
<div class="space-y-8">
<div class="space-y-2">
<h2 class="font-headline-md text-headline-md">Begin Documentation</h2>
<p class="font-body-md text-body-md text-on-surface-variant">The process takes approximately 15-20 minutes.</p>
</div>
<div class="flex flex-col gap-4 justify-center">
<a href="form.php" class="bg-primary text-on-primary font-headline-md text-headline-md px-10 py-4 rounded-lg shadow-lg hover:bg-primary-container hover:-translate-y-1 transition-all active:scale-95 flex items-center gap-3 justify-center">
                                Start Form
                                <span class="material-symbols-outlined">arrow_forward</span>
</a>
</div>
<p class="font-label-md text-label-md text-on-surface-variant italic">
                            By starting this form, you agree to our <a class="underline hover:text-primary" href="#">Data Privacy Policy</a>.
                        </p>
</div>
</section>
</div>
</div>
</main>
<!-- Footer -->
<footer class="bg-surface-container border-t border-outline-variant w-full py-12 px-8 mt-auto">
<div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
<div class="flex flex-col items-center md:items-start gap-2">
<div class="font-label-bold text-label-bold uppercase tracking-wider text-on-surface-variant">
                    Academic Institutional Department
                </div>
<p class="font-body-md text-body-md text-on-surface-variant text-center md:text-left">
                    © 2024 Academic Institutional Department. Form IIR-101 (v2.4). All rights reserved.
                </p>
</div>
<div class="flex gap-8 items-center mt-4 md:mt-0">
<a class="text-on-surface-variant font-label-md text-label-md hover:text-primary transition-colors" href="#">Privacy Policy</a>
<a class="text-on-surface-variant font-label-md text-label-md hover:text-primary transition-colors" href="#">Terms of Service</a>
<a class="text-on-surface-variant font-label-md text-label-md hover:text-primary transition-colors" href="#">Accessibility Support</a>
</div>
</div>
</footer>
<script>
        // Micro-interaction for checklist items
        document.querySelectorAll('li.group').forEach(item => {
            item.addEventListener('click', () => {
                const icon = item.querySelector('.material-symbols-outlined');
                const circle = item.querySelector('.rounded-full');
                if (circle.classList.contains('bg-primary')) {
                    circle.classList.remove('bg-primary');
                    icon.classList.remove('text-on-primary');
                    icon.classList.add('text-primary');
                } else {
                    circle.classList.add('bg-primary');
                    icon.classList.add('text-on-primary');
                    icon.classList.remove('text-primary');
                }
            });
        });

        // Sticky Nav shadow logic
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 20) {
                header.classList.add('shadow-md');
            } else {
                header.classList.remove('shadow-md');
            }
        });
    </script>
</body></html>
