<?php include "header.php"; ?>

<div class="relative bg-emerald-50 text-emerald-950 py-12 md:py-16 overflow-hidden border-b border-emerald-100 text-center">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="assets/light_banner_v2.png" alt="Farm Science Today" class="w-full h-full object-cover object-center opacity-40 ">
        <div class="absolute inset-0 bg-white/70"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-emerald-50 via-transparent to-transparent"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10">
        <nav class="flex justify-center mb-6 text-sm font-semibold text-emerald-600" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="index.php" class="hover:text-emerald-900 transition-colors flex items-center gap-1.5"><i class="fas fa-home text-xs"></i> Home</a></li>
                <li><span class="mx-1 text-slate-500">/</span></li>
                <li aria-current="page" class="text-emerald-950 font-semibold">Farm Science Today > About</li>
            </ol>
        </nav>
        <div class="inline-block bg-emerald-100 text-emerald-800 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">
            ISSN: (Online)
        </div>
        <h1 class="text-4xl md:text-5xl font-bold mb-4 font-['Outfit'] tracking-tight text-emerald-900">Farm Science Today</h1>
        <p class="text-lg md:text-xl text-slate-600 max-w-3xl mx-auto font-light leading-relaxed">Presenting scientific knowledge in a simple, accessible style for agriculture and allied sciences.</p>
        
        <!-- In-page Navigation Tabs -->
        <div class="flex flex-wrap justify-center gap-2 mt-8">
            <a href="#about" class="px-4 py-2 bg-white/90 hover:bg-white text-emerald-900 font-semibold text-xs rounded-full shadow-sm border border-emerald-200 transition-all">
                <i class="fas fa-info-circle mr-1.5 text-emerald-600"></i> About & Scope
            </a>
            <a href="#details" class="px-4 py-2 bg-white/90 hover:bg-white text-emerald-900 font-semibold text-xs rounded-full shadow-sm border border-emerald-200 transition-all">
                <i class="fas fa-list-alt mr-1.5 text-emerald-600"></i> Key Details
            </a>
            <a href="#guidelines" class="px-4 py-2 bg-white/90 hover:bg-white text-emerald-900 font-semibold text-xs rounded-full shadow-sm border border-emerald-200 transition-all">
                <i class="fas fa-file-alt mr-1.5 text-emerald-600"></i> Author Guidelines
            </a>
            <a href="#submission" class="px-4 py-2 bg-white/90 hover:bg-white text-emerald-900 font-semibold text-xs rounded-full shadow-sm border border-emerald-200 transition-all">
                <i class="fas fa-paper-plane mr-1.5 text-emerald-600"></i> Submission Details
            </a>
            <a href="#editorial-board" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-full shadow-sm transition-all">
                <i class="fas fa-users mr-1.5"></i> Editorial Board
            </a>
        </div>
    </div>
</div>

<div class="container mx-auto px-6 py-10 md:py-16 max-w-6xl">
    <div class="grid lg:grid-cols-12 gap-10">
        
        <!-- Main Content Area -->
        <div class="lg:col-span-8 space-y-12">
            
            <!-- Section 1: About & Intro -->
            <section id="about" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-10 relative overflow-hidden">
                <div class="border-l-4 border-emerald-500 pl-4 mb-6">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Section 1</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 font-['Outfit']">Introductory Text, Aims & Scope</h2>
                </div>
                
                <div class="prose prose-emerald max-w-none text-slate-600 leading-relaxed space-y-4">
                    <p class="text-lg font-normal text-slate-700 leading-relaxed bg-[#f7f9f4] p-5 rounded-2xl border border-slate-200/80">
                        <strong>Farm Science Today</strong> is an open-access, multidisciplinary, monthly magazine-cum-e-newsletter that presents scientific knowledge in a simple, accessible style for progressive farmers, students, researchers and others interested in applying science to everyday challenges in Indian agriculture. Alongside research-based articles, it features book reviews, photo features, interviews, farmer success stories and an editorial page.
                    </p>

                    <h3 class="font-['Outfit'] text-xl font-bold text-slate-900 pt-4 border-t border-slate-100">Aims and Scope</h3>
                    <p>To disseminate scientific and technological knowledge on agriculture and allied sciences in a reader-friendly form, bridging the gap between research and its practical application.</p>

                    <h3 class="font-['Outfit'] text-xl font-bold text-slate-900 pt-4 border-t border-slate-100">Subject Areas</h3>
                    <div class="not-prose flex flex-wrap gap-2 pt-2">
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Agriculture</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Horticulture</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Agronomy</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Plant Breeding</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Soil Science</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Plant Pathology</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Entomology</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Biotechnology</span>
                        <span class="px-3.5 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-full text-xs font-semibold">Forestry</span>
                    </div>
                </div>
            </section>

            <!-- Section: Overview & Key Details -->
            <section id="details" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-10">
                <div class="border-l-4 border-[#7CB342] pl-4 mb-6">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Magazine Metadata</span>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-900 font-['Outfit']">Publication Overview & Details</h2>
                </div>

                <div class="overflow-hidden border border-slate-200 rounded-2xl shadow-sm">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <tbody class="divide-y divide-slate-100">
                            <tr class="bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-700 w-1/3">Magazine Name</td>
                                <td class="px-5 py-3.5 text-slate-800 font-bold">Farm Science Today</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-700">ISSN</td>
                                <td class="px-5 py-3.5 text-slate-700 font-semibold"><span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-md text-xs">(Online)</span></td>
                            </tr>
                            <tr class="bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Format of Publication</td>
                                <td class="px-5 py-3.5 text-slate-700">Online (electronic) only</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Language</td>
                                <td class="px-5 py-3.5 text-slate-700 font-semibold">English</td>
                            </tr>
                            <tr class="bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Starting Year</td>
                                <td class="px-5 py-3.5 text-slate-700">2026</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Frequency</td>
                                <td class="px-5 py-3.5 text-slate-700 font-semibold">Monthly</td>
                            </tr>
                            <tr class="bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Access</td>
                                <td class="px-5 py-3.5 text-emerald-700 font-semibold">Open Access</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Publisher</td>
                                <td class="px-5 py-3.5 text-slate-800 font-semibold">Mohit Kumar</td>
                            </tr>
                            <tr class="bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Publisher's Address</td>
                                <td class="px-5 py-3.5 text-slate-700">Sasroli, Jhajjar, Haryana - 124106, India</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Contact</td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    <a href="mailto:ijariglobal@gmail.com" class="text-emerald-600 hover:underline font-medium"><i class="fas fa-envelope mr-1"></i> ijariglobal@gmail.com</a>
                                    <span class="mx-2 text-slate-300">|</span>
                                    <a href="tel:+919729848196" class="text-emerald-600 hover:underline font-medium"><i class="fas fa-phone mr-1"></i> +91 9729848196</a>
                                </td>
                            </tr>
                            <tr class="bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-slate-700">Website & About Page</td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    <a href="emagazine-about.php" class="text-emerald-600 hover:underline font-medium">https://www.ijari.in/emagazine-about.php</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Section 2: Author Guidelines -->
            <section id="guidelines" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-10">
                <div class="border-l-4 border-emerald-500 pl-4 mb-6 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Section 2</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-slate-900 font-['Outfit']">Author Guidelines</h2>
                    </div>
                    <a href="emagazine-guidelines.php" class="text-xs font-bold text-emerald-600 hover:text-emerald-800 underline">Full Guidelines &rarr;</a>
                </div>

                <div class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="bg-[#f7f9f4] p-6 rounded-2xl border border-slate-100">
                            <h4 class="font-bold text-base text-slate-900 mb-3 font-['Outfit'] border-b border-slate-200 pb-2">Manuscript Format</h4>
                            <ul class="space-y-2.5 text-sm text-slate-600">
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Article length:</strong> 1,500–2,000 words</li>
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>File Format:</strong> Microsoft Word (.doc/.docx)</li>
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Typography:</strong> Times New Roman, 12 pt</li>
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Line Spacing:</strong> 1.5 line spacing throughout</li>
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Title:</strong> Short, clear and informative title</li>
                            </ul>
                        </div>

                        <div class="bg-[#f7f9f4] p-6 rounded-2xl border border-slate-100">
                            <h4 class="font-bold text-base text-slate-900 mb-3 font-['Outfit'] border-b border-slate-200 pb-2">Authorship & Structure</h4>
                            <ul class="space-y-2.5 text-sm text-slate-600">
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Maximum 5 authors</strong> with full names, affiliations & corresponding email</li>
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Structure:</strong> Brief summary, introduction, methodology/results & discussion, and conclusion</li>
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Visuals:</strong> At least one relevant colour figure, photograph or illustration</li>
                                <li><i class="fas fa-check text-emerald-500 mr-2"></i> <strong>Declaration:</strong> All authors confirm contribution & accept content responsibility</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 3: Submission Details -->
            <section id="submission" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-10">
                <div class="border-l-4 border-emerald-500 pl-4 mb-6 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Section 3</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-slate-900 font-['Outfit']">Submission Details & Review</h2>
                    </div>
                    <a href="emagazine-submit.php" class="text-xs font-bold text-emerald-600 hover:text-emerald-800 underline">Submit Page &rarr;</a>
                </div>

                <div class="bg-emerald-50 rounded-2xl p-6 border border-emerald-100 text-emerald-950">
                    <p class="text-[15px] leading-relaxed mb-4">
                        Articles are submitted online through the <strong>"Submit Article"</strong> page (<a href="emagazine-submit.php" class="text-emerald-700 underline font-semibold">https://www.ijari.in/emagazine-submit.php</a>).
                    </p>
                    <div class="flex items-start gap-3 bg-white p-4 rounded-xl border border-emerald-200">
                        <i class="fas fa-clock text-emerald-600 text-xl mt-1"></i>
                        <p class="text-sm text-slate-700 leading-relaxed">
                            Submitted articles are reviewed by <strong>subject-matter experts</strong>, and accepted articles are published within <strong>7 business days</strong> after completion of publication formalities and payment of nominal processing charges (₹200).
                        </p>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="emagazine-submit.php" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-6 py-2.5 rounded-xl shadow-md transition-all">
                            Submit Your Article <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Section 4: Editorial Board -->
            <section id="editorial-board" class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 md:p-10">
                <div class="border-l-4 border-emerald-500 pl-4 mb-6 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest">Section 4</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-slate-900 font-['Outfit']">Editorial Board</h2>
                    </div>
                    <a href="emagazine-editorial-board.php" class="text-xs font-bold text-emerald-600 hover:text-emerald-800 underline">Dedicated Board Page &rarr;</a>
                </div>

                <p class="text-slate-600 text-sm leading-relaxed mb-8">
                    Our editorial board consists of distinguished researchers and academicians who guide Farm Science Today and ensure rigorous editorial standards. Below are the members and their verified institutional profile links:
                </p>

                <div class="space-y-8">
                    <!-- Editor in Chief -->
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-4 font-['Outfit'] border-b border-slate-100 pb-2">Editor-in-Chief</h3>
                        <div class="bg-[#f7f9f4] rounded-2xl p-6 border border-slate-100 flex flex-col md:flex-row gap-5 items-start">
                            <div class="w-16 h-16 rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                <i class="fas fa-user-tie text-2xl text-slate-600"></i>
                            </div>
                            <div class="flex-grow">
                                <h4 class="text-lg font-bold text-slate-900 font-['Outfit']">1. Dr. Praveen Kumar</h4>
                                <p class="text-emerald-600 font-semibold text-xs mb-1">Editor-in-Chief</p>
                                <p class="text-slate-600 text-sm mb-1">Assistant Professor (Extension Education)</p>
                                <p class="text-slate-600 text-sm mb-3">Dr. Rajendra Prasad Central Agricultural University (Dr. RPCAU), Pusa, Samastipur</p>
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="https://rpcau.ac.in/profile-of-dr-praveen-kumar/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-100/80 hover:bg-emerald-200 px-3 py-1.5 rounded-full transition-colors">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Institutional Profile
                                    </a>
                                    <a href="mailto:praveen22@rpcau.ac.in" class="text-xs text-slate-500 hover:text-emerald-600"><i class="fas fa-envelope text-emerald-500 mr-1"></i> praveen22@rpcau.ac.in</a>
                                    <a href="tel:+919416410306" class="text-xs text-slate-500 hover:text-emerald-600"><i class="fas fa-phone text-emerald-500 mr-1"></i> +91 9416410306</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Executive & Advisory Members -->
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 mb-4 font-['Outfit'] border-b border-slate-100 pb-2">Executive & Board Members</h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            
                            <!-- Abhishek Raj -->
                            <div class="bg-[#f7f9f4] p-5 rounded-2xl border border-slate-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 font-['Outfit']">2. Dr. Abhishek Raj</h4>
                                    <p class="text-emerald-600 font-semibold text-xs mb-1">Executive Member</p>
                                    <p class="text-slate-600 text-xs mb-1">Assistant Professor (Forest Products and Utilization)</p>
                                    <p class="text-slate-600 text-xs mb-3">Dr. RPCAU, Pusa</p>
                                </div>
                                <div class="pt-2 border-t border-slate-200/60">
                                    <a href="https://rpcau.ac.in/profile-of-dr-abhishek-raj/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:underline">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Institutional Profile
                                    </a>
                                </div>
                            </div>

                            <!-- Rajan Kumar -->
                            <div class="bg-[#f7f9f4] p-5 rounded-2xl border border-slate-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 font-['Outfit']">3. Dr. Rajan Kumar</h4>
                                    <p class="text-emerald-600 font-semibold text-xs mb-1">Executive Member</p>
                                    <p class="text-slate-600 text-xs mb-1">Associate Professor (Agronomy)</p>
                                    <p class="text-slate-600 text-xs mb-3">Dr. RPCAU, Pusa</p>
                                </div>
                                <div class="pt-2 border-t border-slate-200/60">
                                    <a href="https://rpcau.ac.in/profile-of-dr-rajan-kumar/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:underline">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Institutional Profile
                                    </a>
                                </div>
                            </div>

                            <!-- Abhilash Thapa -->
                            <div class="bg-[#f7f9f4] p-5 rounded-2xl border border-slate-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 font-['Outfit']">4. Dr. Abhilash Thapa</h4>
                                    <p class="text-emerald-600 font-semibold text-xs mb-1">Executive Member</p>
                                    <p class="text-slate-600 text-xs mb-1">Assistant Professor (Fisheries Economics)</p>
                                    <p class="text-slate-600 text-xs mb-3">Dr. RPCAU, Pusa</p>
                                </div>
                                <div class="pt-2 border-t border-slate-200/60">
                                    <a href="https://rpcau.ac.in/profile-of-dr-abhilash-thapa/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:underline">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Institutional Profile
                                    </a>
                                </div>
                            </div>

                            <!-- Hemant Kumar -->
                            <div class="bg-[#f7f9f4] p-5 rounded-2xl border border-slate-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 font-['Outfit']">5. Dr. Hemant Kumar</h4>
                                    <p class="text-emerald-600 font-semibold text-xs mb-1">Advisory Member</p>
                                    <p class="text-slate-600 text-xs mb-1">Associate Professor (Forestry)</p>
                                    <p class="text-slate-600 text-xs mb-3">Dr. RPCAU, Pusa</p>
                                </div>
                                <div class="pt-2 border-t border-slate-200/60">
                                    <a href="https://rpcau.ac.in/pt-deen-dayal-upadhyay-college-of-horticulture-and-forestry/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:underline">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Institutional Profile
                                    </a>
                                </div>
                            </div>

                            <!-- Pradeepkumara N. -->
                            <div class="bg-[#f7f9f4] p-5 rounded-2xl border border-slate-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 font-['Outfit']">6. Dr. Pradeepkumara N.</h4>
                                    <p class="text-emerald-600 font-semibold text-xs mb-1">Editorial Board Member</p>
                                    <p class="text-slate-600 text-xs mb-1">Scientist (Vegetable Science)</p>
                                    <p class="text-slate-600 text-xs mb-3">ICAR-CITH Regional Station, Dirang</p>
                                </div>
                                <div class="pt-2 border-t border-slate-200/60">
                                    <a href="https://icarcith.org.in/Home/FacultyByCategory?categoryId=10&categoryName=Scientific%20Staff" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:underline">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Institutional Profile
                                    </a>
                                </div>
                            </div>

                            <!-- Thejangulie Angami -->
                            <div class="bg-[#f7f9f4] p-5 rounded-2xl border border-slate-100 flex flex-col justify-between">
                                <div>
                                    <h4 class="font-bold text-slate-900 font-['Outfit']">7. Dr. Thejangulie Angami</h4>
                                    <p class="text-emerald-600 font-semibold text-xs mb-1">Editorial Board Member</p>
                                    <p class="text-slate-600 text-xs mb-1">Scientist (Fruit Science)</p>
                                    <p class="text-slate-600 text-xs mb-3">ICAR-RC for NEH Region, Arunachal Pradesh Centre, Basar</p>
                                </div>
                                <div class="pt-2 border-t border-slate-200/60">
                                    <a href="http://www.icarneh.ernet.in/Staff/Arunachal_Pradesh.html" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 hover:underline">
                                        <i class="fas fa-external-link-alt text-[10px]"></i> Institutional Profile
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="pt-4 text-center">
                        <a href="emagazine-editorial-board.php" class="inline-flex items-center gap-2 bg-[#f7f9f4] hover:bg-slate-100 text-slate-700 font-semibold text-xs px-5 py-2.5 rounded-full border border-slate-200 transition-colors">
                            <i class="fas fa-users text-emerald-600"></i> View Complete Editorial Board with All Members &rarr;
                        </a>
                    </div>
                </div>
            </section>

        </div>

        <!-- Sidebar Area -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Quick Summary Card -->
            <div class="bg-gradient-to-br from-emerald-800 to-emerald-950 text-white rounded-3xl p-6 shadow-xl border border-emerald-700/50">
                <span class="text-xs font-bold text-emerald-300 uppercase tracking-widest block mb-2 font-['Outfit']">At a Glance</span>
                <h3 class="text-2xl font-bold font-['Outfit'] mb-3">Farm Science Today</h3>
                <p class="text-emerald-100/80 text-xs leading-relaxed mb-6">
                    Bridging research and practice in Indian agriculture through monthly peer-reviewed articles.
                </p>
                <div class="space-y-3 text-xs border-t border-emerald-700/60 pt-4">
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-200/70">Frequency</span>
                        <span class="font-bold text-white">Monthly</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-200/70">Format</span>
                        <span class="font-bold text-white">Online Only</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-200/70">Starting Year</span>
                        <span class="font-bold text-white">2026</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-200/70">Review & Publish</span>
                        <span class="font-bold text-white">Within 7 Days</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-200/70">Processing Fee</span>
                        <span class="font-bold text-[#D4E157]">₹200</span>
                    </div>
                </div>
                <a href="emagazine-submit.php" class="mt-6 block w-full text-center bg-[#D4E157] text-[#1B4332] font-bold py-3 rounded-xl hover:bg-white transition-all text-xs uppercase tracking-wider shadow-md">
                    Submit Article Online
                </a>
            </div>

            <!-- Page Quick Links -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <h4 class="font-bold text-base text-slate-900 mb-4 font-['Outfit'] border-b border-slate-100 pb-2">Magazine Navigation</h4>
                <div class="space-y-2 text-sm font-medium">
                    <a href="emagazine-about.php" class="flex items-center gap-2.5 text-emerald-700 font-semibold py-1.5 transition-colors">
                        <i class="fas fa-info-circle text-emerald-600 w-4"></i> About Magazine
                    </a>
                    <a href="emagazine-editorial-board.php" class="flex items-center gap-2.5 text-slate-700 hover:text-emerald-600 py-1.5 transition-colors">
                        <i class="fas fa-users text-emerald-500 w-4"></i> Editorial Board
                    </a>
                    <a href="emagazine-guidelines.php" class="flex items-center gap-2.5 text-slate-700 hover:text-emerald-600 py-1.5 transition-colors">
                        <i class="fas fa-file-alt text-emerald-500 w-4"></i> Author Guidelines
                    </a>
                    <a href="emagazine-submit.php" class="flex items-center gap-2.5 text-slate-700 hover:text-emerald-600 py-1.5 transition-colors">
                        <i class="fas fa-paper-plane text-emerald-500 w-4"></i> Submit Article
                    </a>
                    <a href="emagazine-archives.php" class="flex items-center gap-2.5 text-slate-700 hover:text-emerald-600 py-1.5 transition-colors">
                        <i class="fas fa-archive text-emerald-500 w-4"></i> Archives
                    </a>
                </div>
            </div>

            <!-- Cover Showcase -->
            <div class="bg-white rounded-3xl p-4 shadow-sm border border-slate-100 overflow-hidden">
                <img src="assets/farm_science_flyer.png" alt="Farm Science Today Cover Flyer" class="w-full h-auto rounded-2xl border border-slate-50 shadow-inner">
            </div>

        </div>

    </div>
</div>

<?php include "footer.php"; ?>
