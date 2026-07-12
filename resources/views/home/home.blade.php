<!DOCTYPE html>
<html class="scroll-smooth" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>RecruitAI | AI-Powered Hiring for the Modern Workforce</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#d0e1fb",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#b7c8e1",
                        "tertiary-fixed": "#dbe4ea",
                        "primary": "#006193",
                        "inverse-surface": "#283044",
                        "on-tertiary-fixed": "#141d21",
                        "on-primary-fixed-variant": "#004b73",
                        "on-secondary-container": "#54647a",
                        "inverse-on-surface": "#eef0ff",
                        "on-error-container": "#93000a",
                        "primary-fixed": "#cce5ff",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#6f7881",
                        "on-primary-container": "#fdfcff",
                        "on-secondary-fixed": "#0b1c30",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "surface-container-low": "#f2f3ff",
                        "on-tertiary-fixed-variant": "#3f484d",
                        "primary-container": "#007bb9",
                        "secondary-fixed": "#d3e4fe",
                        "surface-dim": "#d2d9f4",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#dae2fd",
                        "on-tertiary": "#ffffff",
                        "secondary": "#505f76",
                        "surface-container": "#eaedff",
                        "on-secondary-fixed-variant": "#38485d",
                        "tertiary": "#545d62",
                        "on-background": "#131b2e",
                        "on-surface": "#131b2e",
                        "on-primary-fixed": "#001d31",
                        "background": "#faf8ff",
                        "on-surface-variant": "#3f4850",
                        "surface": "#faf8ff",
                        "on-tertiary-container": "#fbfdff",
                        "tertiary-fixed-dim": "#bfc8ce",
                        "outline-variant": "#bfc7d2",
                        "surface-container-high": "#e2e7ff",
                        "surface-tint": "#006497",
                        "tertiary-container": "#6d767b",
                        "error-container": "#ffdad6",
                        "primary-fixed-dim": "#92ccff",
                        "inverse-primary": "#92ccff",
                        "surface-bright": "#faf8ff",
                        "surface-variant": "#dae2fd"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-page": "32px",
                        "stack-md": "16px",
                        "container-max": "1440px",
                        "gutter": "24px",
                        "stack-sm": "8px",
                        "sidebar-width": "260px",
                        "stack-lg": "24px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-xl": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "headline-xl": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        @media (min-width: 768px) {
            .bento-grid {
                grid-template-columns: repeat(12, 1fr);
            }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md antialiased">
    <!-- TopNavBar -->
    <header class="fixed w-full top-0 z-50 bg-background/80 backdrop-blur-md border-b border-outline-variant">
        <nav class="flex justify-between items-center h-16 px-margin-page max-w-container-max mx-auto">
            <div class="font-headline-md text-headline-md font-bold text-primary">RecruitAI</div>
            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-stack-lg">
                <a class="font-body-md text-body-md text-primary font-bold border-b-2 border-primary pb-1"
                    href="#">Features</a>
                <a class="font-body-md text-body-md text-secondary hover:text-primary transition-colors"
                    href="#">Pricing</a>
                <a class="font-body-md text-body-md text-secondary hover:text-primary transition-colors"
                    href="#">About</a>
            </div>
            <div class="flex items-center gap-stack-md">
                @guest
                    <a href="{{ route('login') }}"
                        class="hidden sm:block text-primary font-bold px-4 py-2 transition-transform scale-95 active:scale-90">Log
                        In</a>
                    <a href="{{ route('login') }}"
                        class="hidden sm:block bg-primary text-on-primary px-6 py-2 rounded-lg font-bold transition-transform scale-95 active:scale-90 shadow-sm text-center">Get
                        Started</a>
                @else
                    <div class="hidden sm:flex items-center gap-2 px-4">
                        <img src="{{ auth()->user()->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=006193&color=fff' }}" alt="Profile" class="w-8 h-8 rounded-full object-cover border border-outline-variant">
                        <span class="text-secondary font-medium">Hello, {{ auth()->user()->name }}</span>
                    </div>
                    <a href="{{ route('dashboard') }}"
                        class="hidden sm:block bg-primary text-on-primary px-6 py-2 rounded-lg font-bold transition-transform scale-95 active:scale-90 shadow-sm text-center">Dashboard</a>
                @endguest
                <button id="mobile-menu-btn" class="md:hidden text-primary p-2">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </nav>
        <!-- Mobile Nav Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-background border-b border-outline-variant px-margin-page py-4 absolute w-full left-0 top-16 shadow-lg">
            <div class="flex flex-col gap-4">
                <a class="font-body-md text-body-md text-primary font-bold" href="#">Features</a>
                <a class="font-body-md text-body-md text-secondary" href="#">Pricing</a>
                <a class="font-body-md text-body-md text-secondary" href="#">About</a>
                @guest
                    <a href="{{ route('login') }}" class="text-primary font-bold py-2 border-t border-outline-variant mt-2 block w-full">Log In</a>
                    <a href="{{ route('login') }}" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-bold w-full text-center block">Get Started</a>
                @else
                    <div class="flex items-center gap-3 py-3 border-t border-outline-variant mt-2 w-full">
                        <img src="{{ auth()->user()->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=006193&color=fff' }}" alt="Profile" class="w-10 h-10 rounded-full object-cover border border-outline-variant">
                        <div class="text-secondary font-medium block">Hello, {{ auth()->user()->name }}</div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-bold w-full text-center block">Dashboard</a>
                @endguest
            </div>
        </div>
    </header>
    <main class="pt-16">
        <!-- Hero Section -->
        <section class="relative overflow-hidden py-24 md:py-32 bg-surface">
            <div class="max-w-container-max mx-auto px-margin-page flex flex-col md:flex-row items-center gap-12">
                <div class="w-full md:w-1/2 space-y-stack-lg z-10 animate-on-scroll stagger">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-container/10 text-primary font-label-md text-label-md uppercase tracking-wider">
                        <span class="material-symbols-outlined text-[16px]">bolt</span>
                        Next-Gen Recruitment
                    </div>
                    <h1 class="font-headline-xl text-headline-xl text-on-surface leading-tight">
                        AI-Powered Hiring for the <span class="text-primary">Modern Workforce</span>
                    </h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-lg">
                        Automate the noise, focus on the talent. Our neural screening engine ranks candidates in
                        seconds, not weeks.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="../auth/index.html"
                            class="bg-primary text-on-primary px-8 py-4 rounded-xl font-headline-md text-headline-md shadow-lg hover:shadow-xl transition-all flex items-center justify-center gap-2">
                            Start Free Trial
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                        <button
                            class="bg-white border border-outline-variant px-8 py-4 rounded-xl font-headline-md text-headline-md text-on-surface hover:bg-surface-container transition-all">
                            Watch Demo
                        </button>
                    </div>
                    <div class="flex items-center gap-4 pt-6 text-on-surface-variant">
                        <div class="flex -space-x-3">
                            <img class="w-10 h-10 rounded-full border-2 border-white object-cover"
                                data-alt="Close-up portrait of a diverse female HR professional in a brightly lit, modern office environment, wearing a professional blazer, with a soft blue aesthetic consistent with corporate SaaS design."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2m6vXJD1bXcZLCt1iwPI_3gwoscx2z0H2Jfsyaix9qe86Gpcd5mXRdz008y7r6-0GXGW37mnaAIwBocDUIS_RZTmsh3GJNctRZWUHIzPC4dV5K0FjdbMWqrFeHEPyks2kP664c44LCYMRMlyDTvEW0n9E8W6WOTvgqUDkNbsejtAjXU7kV31pMP8p9Av1adDplP3VtUZgofHqQcj2OYegFL0cqIuUPriYf8hTvBY5Pagc-Umt2Bsrea8afFrCT7HPL6h4OBW7Cic8">
                            <img class="w-10 h-10 rounded-full border-2 border-white object-cover"
                                data-alt="Portrait of a smiling male tech recruiter with glasses, sitting in a minimalist workspace with greenery in the background, styled with soft lighting and a clean, professional finish."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCf8ju-sujsUVTwlN9xIUS9msQ6LCmDpblB5n3FjiMvoxUY0Q9Jt-ZvZ25cxMKSXqPVrn9aNf8QsePgKSGwFyqJGbok1nnqRlA8Ag_nuH2IFztujbQwLXDCKKCKWljYm-duHuwYYMBZ2c4EcUvLFQuA78Sq6IJg434Xn-N5nFyxkyVXiLT-j32Ok-z18_A9I44O38FoH6R6HJBIbqrH-ixMIDemnD0sSztPE6bZlQaHkRIyVoZThPc933MSk17BeTwLb5niffyf-6ht">
                            <img class="w-10 h-10 rounded-full border-2 border-white object-cover"
                                data-alt="Close-up of a young professional woman looking thoughtfully at a screen, high-quality corporate photography with a focus on intelligence and clarity, matching a slate and primary blue color palette."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBsvK7zb7YtK-a4EqtYrrxg2SnI87Brbex8i2rX61Yn1Uta1NMGEteO-k5l8d4bDJLZ4ABd8uydsUsJ5rRwTOrc7x4-cYDnriBBm7qBiSnBPb69hhzvCQh2SgoxheBymnwR7XvKWbomsGKp6tAXityqUGAi_uky9GDzTfmQzQ0wAst1RKXqVmtMBtdej7rcwRGfZVAgbgGR0wu-QQJNNgOh9pKBY9G6an_gq7utx6WZ0G0_NggI2zE_exRQikdWvCTu68HXVacxYDtV">
                        </div>
                        <p class="text-label-md font-label-md">Trusted by 500+ talent teams</p>
                    </div>
                </div>
                <div class="w-full md:w-1/2 relative animate-on-scroll stagger">
                    <div
                        class="relative glass-card rounded-3xl p-6 shadow-2xl overflow-hidden border border-primary/10">
                        <div
                            class="absolute top-0 right-0 p-4 bg-primary text-on-primary rounded-bl-2xl font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined">psychology</span>
                            AI Analysis Active
                        </div>
                        <img class="w-full rounded-xl shadow-inner border border-outline-variant object-cover aspect-video"
                            data-alt="A sophisticated data visualization dashboard showing a candidate's resume being scanned by a glowing blue light beam. Digital particles represent extracted skills and experience, rendered in a clean, modern SaaS UI style with a white and slate-blue palette."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDXWTI_XmhiqC_Mf40G4yNVQS2Tz3G70Kplpmrb8e4rh_ZPsEs1V09CHncUmq62X3S1ALUitnyLQmH4j6rLfAgdyM11HrZMk_n-J_bJ7kQ9UZPB6kjlPZkITQtKyt1CPcVw41GqQrqG9Dvz1GThzkFJw0UMR1lmrJ647pQKAANuNnVF-lq5203ufquOOIYhS0NLjVDgVP6fkzufQbBsvNfWppp9yspX8-NEiNqUDyi3e1mj6WIlIOEJ8lPByLGkXrFeX4gq5bfMOEdV">
                        <div class="mt-6 space-y-4">
                            <div
                                class="flex items-center justify-between p-3 bg-secondary-container/20 rounded-lg border border-secondary-container/40">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined">person</span>
                                    </div>
                                    <div>
                                        <div class="font-bold">Alex Rivera</div>
                                        <div class="text-label-sm text-on-surface-variant">Senior Product Designer</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-primary font-black text-headline-md">98%</div>
                                    <div class="text-label-sm text-on-surface-variant">Match Score</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Decorative Element -->
                    <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-primary/10 rounded-full blur-3xl"></div>
                </div>
            </div>
        </section>
        <!-- Trust Signals -->
        <section class="py-12 border-y border-outline-variant bg-white">
            <div class="max-w-container-max mx-auto px-margin-page">
                <p
                    class="text-center text-label-md font-label-md uppercase tracking-widest text-on-surface-variant mb-8">
                    Empowering recruitment at industry leaders</p>
                <div
                    class="flex flex-wrap justify-center items-center gap-12 opacity-60 grayscale hover:grayscale-0 transition-all">
                    <div class="font-headline-md font-black text-secondary">TECHFLOW</div>
                    <div class="font-headline-md font-black text-secondary">NEXUS</div>
                    <div class="font-headline-md font-black text-secondary">QUANTUM</div>
                    <div class="font-headline-md font-black text-secondary">GLOBAL-CO</div>
                    <div class="font-headline-md font-black text-secondary">CLOUDLY</div>
                </div>
            </div>
        </section>
        <!-- Features Bento Grid -->
        <section class="py-24 bg-background">
            <div class="max-w-container-max mx-auto px-margin-page">
                <div class="text-center mb-stack-lg animate-on-scroll">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Precision Hiring, Automated.</h2>
                    <p class="font-body-lg text-body-lg text-on-surface-variant">Our suite of tools is designed to
                        handle the heavy lifting of candidate screening, so you can focus on building relationships.</p>
                </div>
                <div class="bento-grid">
                    <!-- Feature 1: Resume Screening -->
                    <div
                        class="col-span-12 md:col-span-8 glass-card rounded-3xl p-stack-lg flex flex-col md:flex-row gap-8 items-center border-l-4 border-l-primary">
                        <div class="md:w-1/2 space-y-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-primary-container/20 flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[32px]">description</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md">Automated Resume Screening</h3>
                            <p class="text-on-surface-variant">Our proprietary LLM understands context beyond keywords.
                                It identifies transferable skills, career trajectory, and culture fit in milliseconds.
                            </p>
                            <ul class="space-y-2">
                                <li class="flex items-center gap-2 text-body-md"><span
                                        class="material-symbols-outlined text-primary text-sm">check_circle</span>
                                    Multi-format parsing (PDF, Docx)</li>
                                <li class="flex items-center gap-2 text-body-md"><span
                                        class="material-symbols-outlined text-primary text-sm">check_circle</span>
                                    Bias-reduction filtering</li>
                            </ul>
                        </div>
                        <div class="md:w-1/2 w-full">
                            <div class="bg-surface-container rounded-xl p-4 border border-outline-variant">
                                <div class="h-4 w-3/4 bg-primary/20 rounded mb-2"></div>
                                <div class="h-4 w-full bg-primary/10 rounded mb-2"></div>
                                <div class="h-4 w-1/2 bg-primary/5 rounded mb-4"></div>
                                <div class="flex items-center gap-2 p-2 bg-white rounded border border-primary/20">
                                    <span class="material-symbols-outlined text-primary">auto_awesome</span>
                                    <span class="text-label-md">Extracted: Python, AWS, Team Leadership</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Feature 2: Ranking -->
                    <div
                        class="col-span-12 md:col-span-4 bg-primary text-on-primary rounded-3xl p-stack-lg flex flex-col justify-between shadow-xl">
                        <div class="space-y-4">
                            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-[32px]">analytics</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md">Smart Candidate Ranking</h3>
                            <p class="text-on-primary/80">Instantly surface the top 5% of your pipeline based on
                                custom-weighted criteria and job requirements.</p>
                        </div>
                        <div class="mt-8 pt-8 border-t border-white/20">
                            <div class="text-4xl font-black">#1</div>
                            <div class="text-label-sm uppercase opacity-70">Best AI Recruitment Tool 2024</div>
                        </div>
                    </div>
                    <!-- Feature 3: Telegram Integration -->
                    <div
                        class="col-span-12 md:col-span-4 glass-card rounded-3xl p-stack-lg border-l-4 border-l-secondary-container">
                        <div class="space-y-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-secondary-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[32px]">send</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md">Telegram Integration</h3>
                            <p class="text-on-surface-variant">Get instant alerts and approve candidates directly from
                                your mobile device via our secure bot.</p>
                            <button class="flex items-center gap-2 text-primary font-bold hover:underline">
                                Connect Bot <span class="material-symbols-outlined">open_in_new</span>
                            </button>
                        </div>
                    </div>
                    <!-- Feature 4: AI Insights -->
                    <div
                        class="col-span-12 md:col-span-8 bg-surface-container-low rounded-3xl p-stack-lg flex items-center gap-8 overflow-hidden">
                        <div class="w-full">
                            <h3 class="font-headline-md text-headline-md mb-4">Interview Insight Engine</h3>
                            <p class="text-on-surface-variant mb-6">Analyze sentiment and technical accuracy from
                                interview transcripts automatically.</p>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white p-4 rounded-xl border border-outline-variant shadow-sm">
                                    <div class="text-label-md font-bold text-primary mb-1">Sentiment</div>
                                    <div class="h-2 w-full bg-surface-container rounded-full overflow-hidden">
                                        <div class="h-full bg-primary w-[85%]"></div>
                                    </div>
                                    <div class="mt-2 text-headline-md font-bold">Positive</div>
                                </div>
                                <div class="bg-white p-4 rounded-xl border border-outline-variant shadow-sm">
                                    <div class="text-label-md font-bold text-primary mb-1">Technical Fit</div>
                                    <div class="text-headline-md font-bold">Advanced</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- CTA Section -->
        <section class="py-24 relative overflow-hidden">
            <div class="absolute inset-0 bg-primary-container/5 -z-10"></div>
            <div class="max-w-container-max mx-auto px-margin-page text-center">
                <div class="bg-primary text-on-primary rounded-[3rem] py-16 px-8 shadow-2xl relative">
                    <div class="max-w-2xl mx-auto space-y-6">
                        <h2 class="font-headline-xl text-headline-xl">Ready to transform your hiring workflow?</h2>
                        <p class="font-body-lg text-body-lg opacity-90">Join the elite recruitment teams using AI to
                            secure top talent before the competition.</p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                            <button
                                class="bg-white text-primary px-10 py-4 rounded-xl font-bold text-headline-md hover:bg-surface-container-low transition-all">Get
                                Started Now</button>
                            <button
                                class="bg-primary-container border border-white/20 text-on-primary px-10 py-4 rounded-xl font-bold text-headline-md hover:bg-white/10 transition-all">Schedule
                                Demo</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <footer class="bg-surface-container-lowest border-t border-outline-variant py-stack-lg">
        <div
            class="max-w-container-max mx-auto px-margin-page flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex flex-col items-center md:items-start gap-2">
                <div class="font-headline-md text-headline-md font-bold text-primary">RecruitAI</div>
                <p class="text-on-surface-variant text-body-md">© 2024 RecruitAI Platform. All rights reserved.</p>
            </div>
            <div class="flex gap-stack-lg items-center">
                <a class="text-on-surface-variant text-body-md hover:underline hover:text-primary transition-all opacity-80 hover:opacity-100"
                    href="#">Privacy Policy</a>
                <a class="text-on-surface-variant text-body-md hover:underline hover:text-primary transition-all opacity-80 hover:opacity-100"
                    href="#">Terms of Service</a>
                <a class="text-on-surface-variant text-body-md hover:underline hover:text-primary transition-all opacity-80 hover:opacity-100"
                    href="#">Contact</a>
            </div>
            <div class="flex gap-4">
                <div
                    class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary cursor-pointer hover:bg-primary hover:text-on-primary transition-all">
                    <span class="material-symbols-outlined text-[20px]">public</span>
                </div>
                <div
                    class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary cursor-pointer hover:bg-primary hover:text-on-primary transition-all">
                    <span class="material-symbols-outlined text-[20px]">terminal</span>
                </div>
            </div>
        </div>
    </footer>
    <script>
        // Micro-interactions and parallax-like effects
        document.addEventListener('mousemove', (e) => {
            const blobs = document.querySelectorAll('.blur-3xl');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            blobs.forEach(blob => {
                blob.style.transform = `translate(${x * 20}px, ${y * 20}px)`;
            });
        });

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
    <script src="../assets/js/interactions.js"></script>
</body>

</html>