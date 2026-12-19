<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inesis Portfolio</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/icon.png') }}?v=1.0">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

    <!-- Custom CSS (Loaded first so Tailwind utilities can override them) -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    <!-- External CSS and JS via Vite (Contains Tailwind) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- PDF.js library for high-quality responsive certificate previews on all devices -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
</head>
<body class="antialiased text-brand-espresso selection:bg-brand-terracotta selection:text-white min-h-screen relative overflow-x-hidden">

    <!-- Aesthetic Background Blobs -->
    <div class="fixed inset-0 z-[-1] pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-brand-latte/30 blur-[100px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-brand-terracotta/10 blur-[120px]"></div>
        <div class="absolute top-[40%] left-[60%] w-[30%] h-[30%] rounded-full bg-brand-mocha/5 blur-[100px]"></div>
    </div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-brand-tukucream/80 backdrop-blur-lg border-b border-brand-latte/50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-12 lg:px-20">
            <div class="flex justify-between h-16 sm:h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="flex items-center gap-2.5 sm:gap-3 group">
                        <div class="relative">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full overflow-hidden border-2 border-brand-terracotta/30 group-hover:border-brand-terracotta transition-all duration-500 shadow-md group-hover:shadow-brand-terracotta/20 relative z-10">
                                <img src="{{ asset('assets/img/1.jpeg') }}" alt="Yunita Inesis" class="w-full h-full object-cover scale-110 group-hover:scale-125 transition-transform duration-700">
                            </div>
                            <div class="absolute inset-0 bg-brand-terracotta/20 rounded-full blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        <div class="flex flex-col items-start leading-none">
                            <span class="text-lg sm:text-xl font-serif font-bold tracking-tight text-brand-espresso group-hover:text-brand-terracotta transition-colors">Inesis<span class="text-brand-terracotta">.</span></span>
                            <span class="text-[7px] sm:text-[8px] font-sans font-bold tracking-[0.3em] uppercase text-brand-mocha opacity-70">Profile</span>
                        </div>
                    </a>
                </div>
                <!-- Nav Links: Desktop -->
                <div class="hidden lg:flex space-x-6">
                    <a href="#home" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">About</a>
                    <a href="#academic" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">Academic Profile</a>
                    <a href="#education" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">Education</a>
                    <a href="#skills" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">Skills</a>
                    <a href="#projects" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">Projects</a>
                    <a href="#experience" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">Experience</a>
                    <a href="#certificates" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">Certificates</a>
                    <a href="#targets" class="nav-link text-sm font-medium hover:text-brand-terracotta transition-all relative after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:bg-brand-terracotta after:transition-all hover:after:w-full">Targets</a>
                </div>
                <div class="hidden lg:flex">
                    <a href="#contact" class="portfolio-btn px-6 py-2.5 rounded-full text-sm">Contact Me</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden flex items-center p-2 text-brand-espresso hover:text-brand-terracotta transition-colors z-[60]">
                    <!-- Hamburger Icon -->
                    <svg id="menu-icon" class="w-8 h-8 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <!-- Close Icon -->
                    <svg id="close-icon" class="w-8 h-8 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown Window -->
        <div id="mobile-menu" class="absolute top-16 sm:top-20 right-4 sm:right-6 w-60 sm:w-64 bg-white/95 backdrop-blur-md border border-brand-latte/30 rounded-2xl shadow-xl p-5 transition-all duration-300 transform scale-95 opacity-0 pointer-events-none z-50 lg:hidden">
            <div class="flex flex-col gap-3">
                <a href="#home" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">About</a>
                <a href="#academic" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">Academic Profile</a>
                <a href="#education" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">Education</a>
                <a href="#skills" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">Skills</a>
                <a href="#projects" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">Projects</a>
                <a href="#experience" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">Experience</a>
                <a href="#certificates" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">Certificates</a>
                <a href="#targets" class="mobile-nav-link text-sm font-semibold text-brand-espresso hover:text-brand-terracotta transition-colors py-1 w-full border-b border-brand-latte/10">Targets</a>
                <div class="pt-2">
                    <a href="#contact" class="portfolio-btn block w-full text-center px-4 py-2 rounded-full text-xs font-bold shadow-sm">Contact Me</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section id="home" class="relative pt-20 pb-8 sm:pt-24 sm:pb-12 lg:pt-28 lg:pb-16 flex items-center scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-12 lg:px-20 flex flex-col-reverse sm:flex-row items-center gap-6 sm:gap-12 lg:gap-16 relative z-10 w-full">
                <div class="w-full sm:w-[55%] lg:w-1/2 flex flex-col items-center sm:items-start text-center sm:text-left">
                    <div class="inline-flex items-center gap-1.5 mb-3 sm:mb-8 text-brand-terracotta">
                        <svg class="w-3.5 h-3.5 sm:w-6 sm:h-6 animate-[spin_6s_linear_infinite]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
                        </svg>
                        <span class="font-serif italic font-bold tracking-widest text-[11px] sm:text-sm text-brand-espresso uppercase">Software Engineering Student</span>
                        <svg class="w-3.5 h-3.5 sm:w-6 sm:h-6 animate-[spin_6s_linear_infinite]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
                        </svg>
                    </div>
                    <h1 class="text-3xl sm:text-5xl lg:text-7xl font-bold font-serif leading-tight mb-3 sm:mb-6 text-brand-espresso">
                        Hi, I'm <br>
                        <span class="italic text-brand-terracotta">Yunita Inesis Putri Cahyani</span>
                    </h1>
                    <p class="text-xs sm:text-base lg:text-lg text-brand-mocha mb-5 sm:mb-10 max-w-xl font-medium leading-relaxed">
                        A 5th-semester Software Engineering Technology student at Politeknik Indonusa Surakarta with a strong interest in web, desktop, and Internet of Things (IoT) development. Having completed an industrial internship at a software company, I possess foundational experience in PHP, JavaScript, and Python, along with technical documentation and financial administration—committed to continuously learning new technologies in an industrial environment.
                    </p>
                    <div class="flex flex-row justify-center sm:justify-start gap-3 sm:gap-4 w-full sm:w-auto">
                        <a href="#projects" class="portfolio-btn inline-flex justify-center items-center px-5 py-2.5 sm:px-8 sm:py-4 rounded-full text-xs sm:text-base text-center shadow-md">
                            Explore Projects
                        </a>
                        <a href="#about" class="inline-flex justify-center items-center px-5 py-2.5 sm:px-8 sm:py-4 border border-brand-espresso text-xs sm:text-base font-semibold rounded-full text-brand-espresso hover:bg-brand-espresso hover:text-white transition-all shadow-sm hover:shadow-md text-center">
                            More About Me
                        </a>
                    </div>
                </div>
                
                <div class="w-full sm:w-[45%] lg:w-1/2 flex justify-center relative mt-2 sm:mt-0">
                    <!-- Modern Aesthetic Photo Display -->
                    <div class="relative w-48 h-56 sm:aspect-auto sm:w-72 sm:h-[26rem] lg:w-[26rem] lg:h-[30rem] group">
                        <!-- Aesthetic Blob Background Layer -->
                        <div class="absolute inset-0 bg-brand-latte/50 blob-shape scale-105 blur-sm transition-transform duration-700 group-hover:scale-110"></div>
                        
                        <!-- Image Container with Blob Shape -->
                        <div class="absolute inset-0 overflow-hidden z-10 bg-white blob-shape shadow-xl">
                            <!-- Slider Track -->
                            <div id="hero-slider-track" class="flex w-full h-full transition-transform duration-1000 ease-in-out">
                                <!-- Slide 1 -->
                                <img src="assets/img/1.jpeg" alt="foto 1" class="w-full h-full object-cover shrink-0">
                                <!-- Slide 2 -->
                                <img src="assets/img/2.jpeg" alt="foto 2" class="w-full h-full object-cover shrink-0">
                                <!-- Slide 3 -->
                                <img src="assets/img/3.jpeg" alt="foto 3" class="w-full h-full object-cover shrink-0">
                            </div>
                        </div>

                        <!-- Floating Badge -->
                        <div class="hidden sm:flex portfolio-badge absolute bottom-4 -left-2 sm:-left-4 lg:bottom-10 lg:-left-10 z-20 px-4 py-2.5 sm:px-6 sm:py-4 rounded-2xl sm:rounded-3xl flex items-center gap-3 sm:gap-4 hover:-translate-y-2 transition-transform duration-500 backdrop-blur-md bg-white/90">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-brand-latte flex items-center justify-center text-brand-terracotta bg-brand-tukucream shadow-sm shrink-0">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" /></svg>
                            </div>
                            <div>
                                <p class="text-[10px] sm:text-xs text-brand-mocha font-bold uppercase tracking-wider">Status</p>
                                <p class="text-xs sm:text-sm lg:text-base text-brand-espresso font-bold">5th Semester Student</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Me Section -->
        <section id="about" class="py-6 sm:py-10 lg:py-12 relative scroll-mt-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-12 text-center">
                <h3 class="text-xl sm:text-3xl md:text-5xl font-serif font-bold text-brand-espresso leading-tight mb-3 sm:mb-4">
                    "I believe in blending <span class="italic text-brand-terracotta">aesthetic design</span> with robust engineering to create meaningful digital experiences."
                </h3>
                <p class="text-brand-mocha text-sm sm:text-lg leading-relaxed max-w-3xl mx-auto">
                    Currently pursuing my studies in Software Engineering Technology, I enjoy tackling complex problems and transforming them into simple, beautiful, and intuitive interfaces. My journey involves continuous learning, exploring new frameworks, and contributing to projects that challenge my current skill set.
                </p>
            </div>
        </section>

        <!-- Academic Profile -->
        <section id="academic" class="py-8 sm:py-12 lg:py-16 relative bg-white/50 backdrop-blur-sm border-y border-brand-latte/30 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-12 lg:px-20">
                <div class="mb-6 sm:mb-16 text-center lg:text-left">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-serif mb-2 sm:mb-4"><span class="italic text-brand-terracotta">Academic</span> Profile.</h2>
                    <p class="text-brand-mocha text-sm sm:text-base max-w-2xl font-medium">My current academic journey and core details.</p>
                </div>
                
                <!-- Bento Grid Layout -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 md:auto-rows-fr">
                    <!-- Full Name -->
                    <div class="portfolio-card p-5 sm:p-8 lg:col-span-2 flex flex-col justify-between bg-brand-tukucream relative overflow-hidden group border-none shadow-sm">
                        <div class="absolute right-[-10%] top-[-20%] w-64 h-64 bg-brand-latte/20 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-700"></div>
                        <div class="relative z-10">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-white shadow-sm flex items-center justify-center mb-3 sm:mb-6 text-brand-espresso group-hover:-translate-y-1 transition-transform border border-brand-latte/30">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <h3 class="text-[11px] sm:text-xs uppercase tracking-[0.2em] text-brand-mocha font-bold mb-1.5 sm:mb-2">Full Name</h3>
                            <p class="text-xl sm:text-3xl md:text-4xl font-serif font-bold text-brand-espresso">Yunita Inesis Putri Cahyani</p>
                        </div>
                    </div>

                    <!-- GPA -->
                    <div class="portfolio-card p-5 sm:p-8 bg-brand-terracotta text-white border-none flex flex-col justify-center items-center text-center relative overflow-hidden group shadow-lg shadow-brand-terracotta/20">
                        <svg class="absolute -right-4 -top-4 w-24 h-24 sm:w-32 sm:h-32 text-white/10 group-hover:rotate-90 transition-transform duration-1000" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
                        </svg>
                        <h3 class="text-[11px] sm:text-xs uppercase tracking-[0.2em] text-white/80 font-bold mb-1.5 sm:mb-2 relative z-10">IPK / GPA</h3>
                        <p class="text-4xl sm:text-6xl font-serif font-bold relative z-10 drop-shadow-sm">3.9 <span class="text-xl sm:text-3xl font-normal text-white/80">/ 4.0</span></p>
                        <p class="text-xs sm:text-sm font-medium mt-1.5 sm:mt-2 text-white/90 relative z-10">Latest Transcript (Semester 4)</p>
                    </div>

                    <!-- Semester & Major -->
                    <div class="portfolio-card p-5 sm:p-8 bg-white border-none shadow-sm flex flex-col justify-between group">
                        <div class="flex justify-between items-center sm:items-start mb-3 sm:mb-6">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-brand-tukucream flex items-center justify-center text-brand-espresso group-hover:-translate-y-1 transition-transform border border-brand-latte/30">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <span class="text-2xl sm:text-3xl font-serif font-bold text-brand-terracotta">Sem. 5</span>
                        </div>
                        <div>
                            <h3 class="text-[11px] sm:text-xs uppercase tracking-[0.2em] text-brand-mocha font-bold mb-1.5 sm:mb-2">Study Program</h3>
                            <p class="text-base sm:text-xl font-bold text-brand-espresso leading-snug">Bachelor of Applied Software Engineering Technology</p>
                        </div>
                    </div>

                    <!-- Institution -->
                    <div class="portfolio-card p-5 sm:p-8 lg:col-span-2 bg-brand-latte/20 border-none shadow-sm flex flex-col justify-between gap-4 sm:gap-6 group">
                        <div class="flex items-start gap-4 sm:gap-6">
                            <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-2xl sm:rounded-3xl bg-white flex items-center justify-center text-brand-espresso shadow-sm shrink-0 group-hover:-translate-y-1 transition-transform border border-brand-latte/30">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-[11px] sm:text-xs uppercase tracking-[0.2em] text-brand-mocha font-bold mb-1 sm:mb-2">Educational Institution</h3>
                                <p class="text-lg sm:text-2xl md:text-3xl font-serif font-bold text-brand-espresso">Politeknik Indonusa Surakarta</p>
                                <p class="text-xs sm:text-base text-brand-terracotta font-semibold mt-1">Surakarta, Indonesia • 2024 – Present</p>
                            </div>
                        </div>
                        <div class="pt-3 sm:pt-4 border-t border-brand-latte/40">
                            <p class="text-[10px] sm:text-[11px] uppercase tracking-[0.18em] text-brand-mocha font-bold mb-2 sm:mb-2.5">Relevant Courses</p>
                            <div class="flex flex-wrap gap-1.5 sm:gap-2">
                                @foreach(['Web Programming', 'Mobile Programming', 'Artificial Intelligence', 'Software Analysis & Design', 'Internet of Things', 'Distributed Systems'] as $course)
                                    <span class="px-2.5 py-1 sm:px-3 rounded-full bg-white/80 text-brand-espresso text-[11px] sm:text-xs font-medium border border-brand-latte/40">{{ $course }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Education History -->
        <section id="education" class="py-8 sm:py-12 lg:py-16 relative overflow-hidden scroll-mt-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-12 relative z-10">
                <div class="text-center mb-6 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-serif mb-2 sm:mb-4"><span class="italic text-brand-terracotta">Education</span> History.</h2>
                    <p class="text-brand-mocha text-sm sm:text-base font-medium">My academic background and formal education.</p>
                </div>
                
                <div class="space-y-5 sm:space-y-10 relative before:absolute before:inset-0 before:ml-4 sm:before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-brand-latte">
                    
                    @foreach($educations as $edu)
                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group {{ $loop->first ? 'is-active' : '' }}">
                        <div class="flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-brand-latte {{ $loop->first ? 'bg-white text-brand-terracotta' : 'bg-white text-brand-espresso' }} shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                            @if($loop->first)
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path></svg>
                            @else
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            @endif
                        </div>
                        <div class="w-[calc(100%-3rem)] sm:w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 sm:p-6 rounded-2xl {{ $loop->first ? 'bg-white shadow-sm border border-brand-latte/50 group-hover:shadow-md transition-shadow' : 'bg-brand-tukucream/50 border border-brand-latte/30 group-hover:bg-white group-hover:shadow-sm transition-all' }}">
                            <div class="flex items-center justify-between mb-1 sm:mb-2">
                                <h4 class="font-bold font-serif text-base sm:text-xl text-brand-espresso leading-snug">{{ $edu->school_name }}</h4>
                            </div>
                            <p class="{{ $loop->first ? 'text-brand-terracotta' : 'text-brand-mocha' }} font-semibold text-xs sm:text-base mb-1 sm:mb-2">{{ $edu->degree }}</p>
                            <p class="text-xs sm:text-sm {{ $loop->first ? 'text-brand-mocha' : 'text-brand-mocha/70' }} font-medium">{{ $edu->start_year }} - {{ $edu->end_year ?? 'Present' }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Technical Skills -->
        <section id="skills" class="py-8 sm:py-12 lg:py-16 relative scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-12 lg:px-20">
                <div class="text-center mb-6 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-serif mb-2 sm:mb-4">Core <span class="italic text-brand-terracotta">Skills</span>.</h2>
                    <p class="text-brand-espresso text-sm sm:text-base max-w-2xl mx-auto font-medium">Technologies and skills I have developed.</p>
                </div>
                
                <div class="flex flex-wrap justify-center gap-2 sm:gap-4">
                    @foreach($skills as $skill)
                    <div class="portfolio-badge px-3.5 py-1.5 sm:px-6 sm:py-3 rounded-full flex items-center gap-2 sm:gap-3 text-xs sm:text-base font-semibold hover:-translate-y-1 transition-transform {{ $skill->type === 'soft' ? 'text-brand-terracotta border-brand-terracotta bg-brand-terracotta/5' : 'text-brand-espresso bg-white' }}">
                        {{ $skill->name }}
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Portofolio Project -->
        <section id="projects" class="py-8 sm:py-12 lg:py-16 relative bg-white/50 backdrop-blur-sm border-y border-brand-latte/30 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-12 lg:px-20">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 sm:mb-16 gap-4 sm:gap-6">
                    <div class="text-center md:text-left">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-serif mb-2 sm:mb-4">Academic & <span class="italic text-brand-terracotta">Portfolio Projects</span>.</h2>
                        <p class="text-brand-mocha text-sm sm:text-base font-medium max-w-xl mx-auto md:mx-0">A curated collection of my work, blending intuitive design with solid engineering.</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($projects as $index => $project)
                    <div class="portfolio-card bg-white border border-brand-latte/30 shadow-sm hover:shadow-lg transition-all duration-400 overflow-hidden group flex flex-col">
                        {{-- Image --}}
                        <div class="overflow-hidden relative">
                            @if($project->image_url)
                                @if(Str::startsWith($project->image_url, ['http://', 'https://']))
                                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-full h-40 sm:h-44 object-cover group-hover:scale-105 transition-all duration-600">
                                @else
                                    <img src="{{ asset($project->image_url) }}" alt="{{ $project->title }}" class="w-full h-40 sm:h-44 object-cover group-hover:scale-105 transition-all duration-600">
                                @endif
                            @else
                                <div class="w-full h-40 sm:h-44 bg-gradient-to-br from-brand-tukucream via-brand-latte/25 to-brand-terracotta/15 flex flex-col items-center justify-center p-6 text-center">
                                    <div class="w-12 h-12 rounded-2xl bg-white/90 border border-brand-latte/40 flex items-center justify-center text-brand-terracotta shadow-sm mb-2 group-hover:scale-110 transition-transform">
                                        @if(Str::contains($project->category, 'IoT'))
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                        @endif
                                    </div>
                                    <span class="text-[11px] font-serif italic text-brand-mocha">{{ $project->tech_stack }}</span>
                                </div>
                            @endif
                            {{-- Category badge overlay --}}
                            <span class="absolute top-3 left-3 px-2.5 py-1 text-[10px] font-bold tracking-widest uppercase bg-white/90 backdrop-blur-sm rounded-full text-brand-espresso shadow-sm border border-brand-latte/30">{{ $project->category }}</span>
                        </div>
                        {{-- Info --}}
                        <div class="p-4 sm:p-5 flex flex-col flex-grow">
                            <span class="inline-block mb-1.5 sm:mb-2 text-[10px] font-semibold tracking-widest uppercase text-brand-terracotta">{{ $project->tech_stack }}</span>
                            <h3 class="text-base font-bold font-serif text-brand-espresso mb-1.5 sm:mb-2 leading-snug">{{ $project->title }}</h3>
                            <p class="text-brand-mocha text-xs leading-relaxed flex-grow mb-3 sm:mb-4">{{ Str::limit($project->description, 220) }}</p>
                            @if($project->github_link)
                                <a href="{{ $project->github_link }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold text-brand-espresso hover:text-brand-terracotta transition-colors mt-auto group/link">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.42 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.831.092-.646.35-1.086.636-1.336-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.578 9.578 0 0112 6.836c.85.004 1.705.114 2.504.336 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.161 22 16.418 22 12c0-5.523-4.477-10-10-10z"></path></svg>
                                    View on GitHub
                                    <svg class="w-3 h-3 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-mocha/80 mt-auto">
                                    <svg class="w-3.5 h-3.5 text-brand-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                    Academic Project
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Experience (Internship, Academic, Org & Volunteer) -->
        <section id="experience" class="py-8 sm:py-12 lg:py-16 relative scroll-mt-20">
            <div class="max-w-5xl mx-auto px-4 sm:px-12">
                <div class="text-center mb-6 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-serif mb-2 sm:mb-4"><span class="italic text-brand-terracotta">Internship</span> & Experience.</h2>
                    <p class="text-brand-mocha text-sm sm:text-base font-medium">My industrial internship, academic assistance, organizational leadership, and community involvement.</p>
                </div>

                <!-- Featured Internship Experience -->
                @if(isset($internship))
                <div class="portfolio-card p-5 sm:p-8 lg:p-10 bg-white border border-brand-terracotta/30 shadow-md mb-5 sm:mb-8 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-36 h-36 bg-brand-terracotta/10 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 sm:gap-4 mb-4 sm:mb-6">
                        <div>
                            <span class="inline-block px-3 py-1 bg-brand-terracotta text-white text-[10px] sm:text-[11px] font-bold uppercase tracking-wider rounded-full mb-2 sm:mb-3">Internship Experience</span>
                            <h3 class="text-lg sm:text-2xl font-bold font-serif text-brand-espresso">{{ $internship->role }}</h3>
                            <p class="text-sm sm:text-base text-brand-terracotta font-semibold mt-0.5 sm:mt-1">{{ $internship->company }}</p>
                        </div>
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-4 sm:py-2 rounded-full bg-brand-tukucream border border-brand-latte/50 text-[11px] sm:text-xs font-bold text-brand-espresso w-fit shrink-0">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-brand-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $internship->period }}
                        </span>
                    </div>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-2.5 sm:gap-3.5 text-brand-mocha text-xs sm:text-sm leading-relaxed">
                        @foreach($internship->highlights as $highlight)
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-terracotta mt-1.5 sm:mt-2 shrink-0"></span>
                            <span>{{ $highlight }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-8">
                    @foreach($experiences as $experience)
                    <div class="portfolio-card p-5 sm:p-8 bg-white border border-brand-latte/30 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-24 h-24 {{ $loop->iteration % 2 == 0 ? 'bg-brand-latte/30' : 'bg-brand-tukucream' }} rounded-bl-full -z-10 group-hover:scale-125 transition-transform duration-500"></div>
                        <h3 class="text-lg sm:text-2xl font-bold font-serif text-brand-espresso mb-2 leading-snug">{{ $experience->title }}</h3>
                        <p class="inline-block px-2.5 py-1 sm:px-3 {{ $loop->iteration % 2 == 0 ? 'bg-brand-latte/50 text-brand-espresso' : 'bg-brand-terracotta/10 text-brand-terracotta' }} text-[10px] sm:text-xs font-bold uppercase tracking-wider rounded-full mb-3 sm:mb-4">{{ $experience->role }} • {{ $experience->year }}</p>
                        <p class="text-brand-mocha text-xs sm:text-sm leading-relaxed">
                            {{ $experience->description }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Certificates Section -->
        <section id="certificates" class="py-8 sm:py-12 lg:py-16 relative bg-white/30 backdrop-blur-sm scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-12 lg:px-20">
                <div class="text-center mb-6 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-serif mb-2 sm:mb-4">My <span class="italic text-brand-terracotta">Certificates</span>.</h2>
                    <p class="text-brand-mocha text-sm sm:text-base font-medium">Recognition, internship completion, and participation in professional development.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-8 max-w-5xl mx-auto">
                    <!-- Certificate 1: Industrial Internship -->
                    <div class="portfolio-card overflow-hidden bg-white border border-brand-latte/30 shadow-sm hover:shadow-xl transition-all duration-500 group flex flex-col h-full">
                        <div class="relative aspect-[4/3] w-full bg-brand-latte/10 overflow-hidden flex items-center justify-center border-b border-brand-latte/20">
                            <img src="{{ asset('assets/img/sertif_magang.jpeg') }}" alt="Industrial Internship Certificate - PT ABSystem Technology Solution" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4 sm:p-8 flex flex-col justify-between flex-grow">
                            <div>
                                <div class="flex items-center gap-3 mb-2.5 sm:mb-4">
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-brand-terracotta/15 flex items-center justify-center text-brand-terracotta shrink-0 border border-brand-terracotta/20">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <h3 class="text-base sm:text-xl font-bold font-serif text-brand-espresso leading-snug">Industrial Internship Certificate</h3>
                                </div>
                                <p class="text-brand-mocha text-xs sm:text-sm leading-relaxed mb-4 sm:mb-6">
                                    Certificate of internship completion in Software Development at PT ABSystem Technology Solution (Aug 1 – Oct 31, 2026 • No. MG/ABS/004/X/2026).
                                </p>
                            </div>
                            <a href="{{ asset('assets/img/sertif_magang.jpeg') }}" target="_blank" class="inline-flex items-center text-brand-terracotta font-bold text-xs sm:text-sm hover:gap-2 transition-all mt-auto w-fit">
                                Open Document <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Certificate 2: Peserta Workshop -->
                    <div class="portfolio-card overflow-hidden bg-white border border-brand-latte/30 shadow-sm hover:shadow-xl transition-all duration-500 group flex flex-col h-full">
                        <div class="relative aspect-[4/3] w-full bg-brand-latte/10 overflow-hidden flex items-center justify-center border-b border-brand-latte/20">
                            <!-- Responsive Canvas PDF Preview (renders beautifully on mobile & desktop) -->
                            <canvas data-pdf="{{ asset('assets/img/peserta_workshop.pdf') }}" class="pdf-canvas w-full h-full object-contain pointer-events-none"></canvas>
                        </div>
                        <div class="p-4 sm:p-8 flex flex-col justify-between flex-grow">
                            <div>
                                <div class="flex items-center gap-3 mb-2.5 sm:mb-4">
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-brand-tukucream flex items-center justify-center text-brand-espresso shrink-0 border border-brand-latte/30">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <h3 class="text-base sm:text-xl font-bold font-serif text-brand-espresso leading-snug">Seminar Certificate</h3>
                                </div>
                                <p class="text-brand-mocha text-xs sm:text-sm leading-relaxed mb-4 sm:mb-6">
                                    Participation certificate for the workshop/seminar, recognizing active engagement and skills acquired.
                                </p>
                            </div>
                            <a href="{{ asset('assets/img/peserta_workshop.pdf') }}" target="_blank" class="inline-flex items-center text-brand-terracotta font-bold text-xs sm:text-sm hover:gap-2 transition-all mt-auto w-fit">
                                Open Document <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
 
                    <!-- Certificate 2: Panitia Workshop -->
                    <div class="portfolio-card overflow-hidden bg-white border border-brand-latte/30 shadow-sm hover:shadow-xl transition-all duration-500 group flex flex-col h-full">
                        <div class="relative aspect-[4/3] w-full bg-brand-latte/10 overflow-hidden flex items-center justify-center border-b border-brand-latte/20">
                            <!-- Responsive Canvas PDF Preview (renders beautifully on mobile & desktop) -->
                            <canvas data-pdf="{{ asset('assets/img/panitia_workshop.pdf') }}" class="pdf-canvas w-full h-full object-contain pointer-events-none"></canvas>
                        </div>
                        <div class="p-4 sm:p-8 flex flex-col justify-between flex-grow">
                            <div>
                                <div class="flex items-center gap-3 mb-2.5 sm:mb-4">
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-brand-latte/30 flex items-center justify-center text-brand-espresso shrink-0 border border-brand-latte/30">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <h3 class="text-base sm:text-xl font-bold font-serif text-brand-espresso leading-snug">Workshop Committee</h3>
                                </div>
                                <p class="text-brand-mocha text-xs sm:text-sm leading-relaxed mb-4 sm:mb-6">
                                    Recognition for contribution and leadership as part of the organizing committee for technical workshops.
                                </p>
                            </div>
                            <a href="{{ asset('assets/img/panitia_workshop.pdf') }}" target="_blank" class="inline-flex items-center text-brand-terracotta font-bold text-xs sm:text-sm hover:gap-2 transition-all mt-auto w-fit">
                                Open Document <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
 
                    <!-- Certificate 3: Seminar AI USAHID -->
                    <div class="portfolio-card overflow-hidden bg-white border border-brand-latte/30 shadow-sm hover:shadow-xl transition-all duration-500 group flex flex-col h-full">
                        <div class="relative aspect-[4/3] w-full bg-brand-latte/10 overflow-hidden flex items-center justify-center border-b border-brand-latte/20">
                            <!-- Responsive Canvas PDF Preview (renders beautifully on mobile & desktop) -->
                            <canvas data-pdf="{{ asset('assets/img/seminar AI USAHID.pdf') }}" class="pdf-canvas w-full h-full object-contain pointer-events-none"></canvas>
                        </div>
                        <div class="p-4 sm:p-8 flex flex-col justify-between flex-grow">
                            <div>
                                <div class="flex items-center gap-3 mb-2.5 sm:mb-4">
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-brand-terracotta/20 flex items-center justify-center text-brand-espresso shrink-0 border border-brand-latte/30">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                                            <path d="m5 3 1 2.5L8.5 6 6 7 5 9.5 4 7 1.5 6 4 5.5z" />
                                            <path d="m19 17 1 2.5 2.5.5-2.5 1-1 2.5-1-2.5-2.5-1 2.5-1z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-base sm:text-xl font-bold font-serif text-brand-espresso leading-snug">AI Seminar Participant</h3>
                                </div>
                                <p class="text-brand-mocha text-xs sm:text-sm leading-relaxed mb-4 sm:mb-6">
                                    Participation certificate for the Artificial Intelligence Seminar hosted by Universitas Sahid (USAHID), recognizing knowledge acquired in AI technology.
                                </p>
                            </div>
                            <a href="{{ asset('assets/img/seminar AI USAHID.pdf') }}" target="_blank" class="inline-flex items-center text-brand-terracotta font-bold text-xs sm:text-sm hover:gap-2 transition-all mt-auto w-fit">
                                Open Document <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Future Targets -->
        <section id="targets" class="py-8 sm:py-12 lg:py-16 relative bg-brand-tukucream/50 border-t border-brand-latte/30 scroll-mt-20">
            <div class="max-w-6xl mx-auto px-4 sm:px-12 relative z-10">
                <div class="text-center mb-6 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-serif mb-2 sm:mb-4">Future <span class="italic text-brand-terracotta">Project Targets</span>.</h2>
                    <p class="text-brand-mocha text-sm sm:text-base font-medium max-w-xl mx-auto">Real-world applications I aim to build and implement next applying my internship experience.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                    @php
                        $icons = [
                            'calculator' => '<svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>',
                            'money' => '<svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>',
                            'building' => '<svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>',
                            'default' => '<svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>'
                        ];
                    @endphp
                    @foreach($targets as $target)
                    <div class="p-5 sm:p-8 rounded-2xl sm:rounded-3xl bg-white shadow-sm border border-brand-latte/50 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                        <div class="w-11 h-11 sm:w-14 sm:h-14 {{ $loop->iteration % 2 == 0 ? 'bg-brand-latte/40 text-brand-espresso' : 'bg-brand-terracotta/10 text-brand-terracotta' }} rounded-xl sm:rounded-2xl flex items-center justify-center mb-4 sm:mb-6 border {{ $loop->iteration % 2 == 0 ? 'border-brand-latte' : 'border-brand-terracotta/20' }}">
                            {!! $icons[$target->icon] ?? $icons['default'] !!}
                        </div>
                        <h4 class="text-base sm:text-xl font-bold font-serif mb-2 sm:mb-3 text-brand-espresso">{{ $target->title }}</h4>
                        <p class="text-xs sm:text-sm text-brand-mocha leading-relaxed">
                            {{ $target->description }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-8 sm:py-12 lg:py-16 relative overflow-hidden scroll-mt-20">
            <!-- Background aesthetic -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-3xl h-[400px] bg-brand-latte/20 blur-[120px] rounded-full z-[-1]"></div>
            
            <div class="max-w-4xl mx-auto px-4 sm:px-12">
                <div class="bg-white/60 backdrop-blur-xl p-5 sm:p-10 md:p-16 text-center rounded-[1.5rem] sm:rounded-[3rem] border border-brand-latte/50 shadow-xl">
                    <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold font-serif mb-3 sm:mb-6">Let's <span class="italic text-brand-terracotta">Connect.</span></h2>
                    <p class="text-brand-mocha mb-6 sm:mb-10 max-w-lg mx-auto text-sm sm:text-lg">
                        I'm always open to discussing new projects, creative ideas, or opportunities to be part of your visions.
                    </p>
                    
                    <div class="grid grid-cols-2 sm:flex sm:flex-row sm:flex-wrap justify-center items-center gap-2.5 sm:gap-4">
                        <a href="mailto:yunitaines5@gmail.com" class="flex items-center gap-2 sm:gap-3 px-4 py-3 sm:px-8 sm:py-4 bg-brand-espresso text-white rounded-full text-xs sm:text-base font-medium hover:bg-brand-terracotta transition-colors shadow-lg hover:shadow-xl hover:-translate-y-1 w-full sm:w-auto justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Email Me
                        </a>
                        <a href="https://www.linkedin.com/in/yunita-inesis-putri-cahyani" target="_blank" class="flex items-center gap-2 sm:gap-3 px-4 py-3 sm:px-8 sm:py-4 bg-[#0A66C2] text-white rounded-full text-xs sm:text-base font-medium hover:bg-[#004182] transition-colors shadow-lg hover:shadow-xl hover:-translate-y-1 w-full sm:w-auto justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            LinkedIn
                        </a>
                        <a href="https://github.com/yunitainesis" target="_blank" class="flex items-center gap-2 sm:gap-3 px-4 py-3 sm:px-8 sm:py-4 bg-white text-brand-espresso border border-brand-latte rounded-full text-xs sm:text-base font-medium hover:bg-brand-tukucream transition-colors shadow-sm hover:shadow-md hover:-translate-y-1 w-full sm:w-auto justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.42 2.865 8.166 6.839 9.489.5.092.682-.217.682-.482 0-.237-.008-.866-.013-1.7-2.782.603-3.369-1.34-3.369-1.34-.454-1.156-1.11-1.462-1.11-1.462-.908-.62.069-.608.069-.608 1.003.07 1.531 1.03 1.531 1.03.892 1.529 2.341 1.087 2.91.831.092-.646.35-1.086.636-1.336-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.029-2.683-.103-.253-.446-1.27.098-2.647 0 0 .84-.269 2.75 1.025A9.578 9.578 0 0112 6.836c.85.004 1.705.114 2.504.336 1.909-1.294 2.747-1.025 2.747-1.025.546 1.377.203 2.394.1 2.647.64.699 1.028 1.592 1.028 2.683 0 3.842-2.339 4.687-4.566 4.935.359.309.678.919.678 1.852 0 1.336-.012 2.415-.012 2.743 0 .267.18.578.688.48C19.138 20.161 22 16.418 22 12c0-5.523-4.477-10-10-10z"></path></svg>
                            GitHub
                        </a>
                        <a href="https://wa.me/6285701225827" target="_blank" class="flex items-center gap-2 sm:gap-3 px-4 py-3 sm:px-8 sm:py-4 bg-[#25D366] text-white rounded-full text-xs sm:text-base font-medium hover:bg-[#1ebe5d] transition-colors shadow-lg hover:shadow-xl hover:-translate-y-1 w-full sm:w-auto justify-center border border-[#25D366]">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" clip-rule="evenodd" d="M12.005 2.002h-.008C6.48 2.002 2 6.482 2 12c0 1.768.455 3.428 1.258 4.887l-1.328 4.846 4.962-1.302A9.957 9.957 0 0011.997 22c5.516 0 9.998-4.48 9.998-10s-4.482-9.998-9.99-9.998zm0 18.318c-1.5 0-2.915-.389-4.148-1.077l-.297-.166-3.081.808.824-3.003-.182-.29A8.283 8.283 0 013.682 12c0-4.593 3.738-8.33 8.33-8.33 4.591 0 8.328 3.737 8.328 8.33s-3.737 8.33-8.33 8.33zm4.565-6.223c-.25-.125-1.482-.731-1.712-.815-.23-.083-.398-.125-.565.125-.167.25-.648.815-.796.982-.148.167-.297.188-.547.063-.25-.125-1.058-.39-2.015-1.242-.744-.663-1.246-1.483-1.394-1.733-.148-.25-.015-.385.11-.51.112-.112.25-.292.375-.438.125-.146.167-.25.25-.417.083-.167.042-.313-.021-.438-.063-.125-.565-1.363-.774-1.867-.203-.49-.41-.424-.565-.432-.148-.008-.316-.008-.483-.008-.167 0-.438.063-.668.313-.23.25-.878.858-.878 2.092 0 1.233.899 2.425 1.025 2.592.125.167 1.768 2.7 4.28 3.722.597.242 1.064.387 1.428.496.6.19 1.147.163 1.577.098.482-.073 1.482-.606 1.691-1.192.208-.586.208-1.088.146-1.192-.062-.104-.23-.167-.48-.292z"></path></svg>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="py-6 sm:py-10 border-t border-brand-latte/30 bg-white/50 backdrop-blur-md text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col items-center">
            <a href="#" class="flex items-center gap-3 sm:gap-4 mb-4 sm:mb-6 group">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full overflow-hidden border-2 border-brand-terracotta/20 group-hover:border-brand-terracotta transition-all duration-500">
                    <img src="{{ asset('assets/img/1.jpeg') }}" alt="Yunita Inesis" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                </div>
                <div class="flex flex-col items-start leading-none">
                    <span class="text-xl sm:text-2xl font-serif font-bold tracking-tight italic text-brand-espresso group-hover:text-brand-terracotta transition-colors">Inesis<span class="text-brand-terracotta">.</span></span>
                    <span class="text-[8px] sm:text-[9px] font-sans font-bold tracking-[0.2em] uppercase text-brand-mocha mt-1">Profile</span>
                </div>
            </a>
            <p class="text-xs sm:text-sm text-brand-mocha font-medium">&copy; 2026 Yunita Inesis. Crafted with Laravel & CSS.</p>
        </div>
    </footer>

    <!-- Slider & ScrollSpy & Mobile Menu Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Slider Logic
            let currentSlide = 0;
            const track = document.getElementById('hero-slider-track');
            
            if(track) {
                const slidesCount = track.children.length;
                setInterval(() => {
                    currentSlide = (currentSlide + 1) % slidesCount;
                    track.style.transform = `translateX(-${currentSlide * 100}%)`;
                }, 3000);
            }

             // Mobile Menu Toggle
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');
            const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

            const toggleMenu = (e) => {
                if (e) e.stopPropagation();
                const isOpen = mobileMenu.classList.contains('opacity-100');
                if (isOpen) {
                    mobileMenu.classList.add('scale-95', 'opacity-0', 'pointer-events-none');
                    mobileMenu.classList.remove('scale-100', 'opacity-100');
                    menuIcon.classList.remove('hidden');
                    menuIcon.classList.add('block');
                    closeIcon.classList.add('hidden');
                    closeIcon.classList.remove('block');
                } else {
                    mobileMenu.classList.remove('scale-95', 'opacity-0', 'pointer-events-none');
                    mobileMenu.classList.add('scale-100', 'opacity-100');
                    menuIcon.classList.add('hidden');
                    menuIcon.classList.remove('block');
                    closeIcon.classList.remove('hidden');
                    closeIcon.classList.add('block');
                }
            };

            mobileMenuBtn?.addEventListener('click', toggleMenu);
            mobileNavLinks.forEach(link => link.addEventListener('click', toggleMenu));

            // Close mobile menu if clicked outside
            document.addEventListener('click', (e) => {
                if (mobileMenu && !mobileMenu.classList.contains('pointer-events-none')) {
                    if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                        toggleMenu();
                    }
                }
            });

            // PDF.js Rendering logic for responsive certificate previews
            const pdfjsLib = window['pdfjs-dist/build/pdf'];
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

            document.querySelectorAll('.pdf-canvas').forEach(canvas => {
                const pdfUrl = canvas.getAttribute('data-pdf');
                if (!pdfUrl) return;

                pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
                    return pdf.getPage(1);
                }).then(page => {
                    const viewport = page.getViewport({ scale: 1.2 });
                    const context = canvas.getContext('2d');
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;

                    const renderContext = {
                        canvasContext: context,
                        viewport: viewport
                    };
                    page.render(renderContext);
                }).catch(error => {
                    console.error('Error rendering PDF:', error);
                });
            });

            // ScrollSpy Logic
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.nav-link');
            const nav = document.querySelector('nav');

            // Add shadow to nav on scroll
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) {
                    nav.classList.add('shadow-sm');
                } else {
                    nav.classList.remove('shadow-sm');
                }

                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    if (window.scrollY >= (sectionTop - 250)) {
                        current = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('text-brand-terracotta', 'after:w-full');
                    if (current && link.getAttribute('href').substring(1) === current) {
                        link.classList.add('text-brand-terracotta', 'after:w-full');
                    }
                });
            });
        });
    </script>
</body>
</html>
