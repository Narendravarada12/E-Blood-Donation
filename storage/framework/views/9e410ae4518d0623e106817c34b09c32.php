<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Blood — Connecting Lifesavers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-gradient { background: linear-gradient(135deg, #7f1d1d 0%, #dc2626 50%, #f87171 100%); }
        .glass-nav { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(229, 231, 235, 0.5); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .feature-card:hover { transform: translateY(-10px); }
    </style>
</head>
<body class="bg-white text-gray-900 overflow-x-hidden">

    
    <nav class="fixed w-full z-50 glass-nav">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-600 rounded-2xl flex items-center justify-center text-white text-xl shadow-lg shadow-red-500/30">🩸</div>
                <span class="text-xl font-extrabold tracking-tighter text-gray-900">E-BLOOD</span>
            </a>
            <div class="hidden md:flex items-center gap-8">
                <a href="#features" class="text-sm font-semibold text-gray-600 hover:text-red-600 transition">Features</a>
                <a href="#impact" class="text-sm font-semibold text-gray-600 hover:text-red-600 transition">Impact</a>
                <a href="#how-it-works" class="text-sm font-semibold text-gray-600 hover:text-red-600 transition">Mission</a>
                <div class="w-px h-6 bg-gray-200"></div>
                <a href="<?php echo e(route('login')); ?>" class="text-sm font-bold text-gray-900">Sign In</a>
                <a href="<?php echo e(route('register')); ?>" class="bg-red-600 text-white px-6 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-red-500/30 hover:bg-red-700 transition">Join Now</a>
            </div>
        </div>
    </nav>

    
    <section class="pt-32 pb-20 px-6 relative">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-12 items-center">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 bg-red-50 text-red-600 px-4 py-2 rounded-full text-xs font-black uppercase tracking-widest mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-600"></span>
                    </span>
                    Live Saving Network
                </div>
                <h1 class="text-5xl md:text-7xl font-black text-gray-900 leading-[1.1] mb-6">
                    Connecting <span class="text-red-600">Hearts</span>, Saving <span class="text-red-600">Lives</span>.
                </h1>
                <p class="text-lg text-gray-500 mb-10 leading-relaxed max-w-lg">
                    The world's most advanced digital blood donation platform. Real-time matching, verified donors, and an interactive community dedicated to emergency response.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="<?php echo e(route('register')); ?>" class="bg-gray-900 text-white px-10 py-5 rounded-3xl font-black shadow-2xl hover:bg-black transition-all flex items-center gap-3">
                        Register as Donor <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo e(route('login')); ?>" class="bg-white border-2 border-gray-100 px-10 py-5 rounded-3xl font-black text-gray-900 hover:bg-gray-50 transition-all">
                        Request Blood
                    </a>
                </div>
                <div class="mt-12 flex items-center gap-6">
                    <div class="flex -space-x-3">
                        <div class="w-12 h-12 rounded-full border-4 border-white bg-gray-200"></div>
                        <div class="w-12 h-12 rounded-full border-4 border-white bg-gray-300"></div>
                        <div class="w-12 h-12 rounded-full border-4 border-white bg-gray-400"></div>
                        <div class="w-12 h-12 rounded-full border-4 border-white bg-red-600 flex items-center justify-center text-white text-[10px] font-bold">+<?php echo e($stats['donors']); ?></div>
                    </div>
                    <div class="text-sm">
                        <p class="font-bold text-gray-900">Active Donors Ready</p>
                        <p class="text-gray-400">Join our growing lifesaver network</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="animate-float relative z-10">
                    <div class="bg-white p-8 rounded-[3rem] shadow-2xl border border-gray-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-xl font-black text-gray-800">Emergency Feed</h3>
                            <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-[10px] font-black uppercase tracking-widest animate-pulse">Live</span>
                        </div>
                        <div class="space-y-6">
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex items-center gap-4">
                                <div class="w-12 h-12 bg-red-600 rounded-xl flex items-center justify-center text-white font-black">O+</div>
                                <div>
                                    <p class="text-sm font-bold">Urgent Need: City Hospital</p>
                                    <p class="text-[10px] text-gray-400">Posted 2 mins ago · Boosted Request</p>
                                </div>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex items-center gap-4">
                                <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center text-white font-black">AB-</div>
                                <div>
                                    <p class="text-sm font-bold">Matching Donor Found</p>
                                    <p class="text-[10px] text-gray-400">Transaction verified successfully</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[120%] h-[120%] bg-red-50 rounded-full blur-[100px] -z-10"></div>
            </div>
        </div>
    </section>

    
    <section id="impact" class="py-32 bg-gray-900 text-white overflow-hidden relative">
        
        <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
            <div class="absolute top-10 left-10 w-64 h-64 bg-red-600 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-red-800 rounded-full blur-[120px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-6xl font-black mb-6">Real People. <span class="text-red-500">Real Impact.</span></h2>
                <p class="text-gray-400 max-w-2xl mx-auto text-lg">We don't just move blood; we move hope. Track the pulse of our community's contribution to humanity.</p>
            </div>

            <div class="grid md:grid-cols-4 gap-8 mb-20">
                <div class="bg-white/5 backdrop-blur-lg p-8 rounded-[2.5rem] border border-white/10 text-center">
                    <div class="text-5xl font-black mb-2 text-red-500 counter"><?php echo e($stats['donors']); ?></div>
                    <p class="text-gray-400 font-black uppercase tracking-widest text-[10px]">Registered Lifesavers</p>
                </div>
                <div class="bg-white/5 backdrop-blur-lg p-8 rounded-[2.5rem] border border-white/10 text-center">
                    <div class="text-5xl font-black mb-2 text-red-500 counter"><?php echo e($stats['donations']); ?></div>
                    <p class="text-gray-400 font-black uppercase tracking-widest text-[10px]">Units Donated</p>
                </div>
                <div class="bg-white/5 backdrop-blur-lg p-8 rounded-[2.5rem] border border-white/10 text-center">
                    <div class="text-5xl font-black mb-2 text-red-500 counter"><?php echo e($stats['requests']); ?></div>
                    <p class="text-gray-400 font-black uppercase tracking-widest text-[10px]">Emergency Responses</p>
                </div>
                <div class="bg-red-600 p-8 rounded-[2.5rem] shadow-2xl shadow-red-600/20 text-center scale-110">
                    <div class="text-5xl font-black mb-2 text-white counter"><?php echo e($stats['lives']); ?></div>
                    <p class="text-red-100 font-black uppercase tracking-widest text-[10px]">Lives Protected</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="bg-white/5 backdrop-blur-md p-10 rounded-[3rem] border border-white/10">
                    <h3 class="text-2xl font-black mb-8 flex items-center gap-3">
                        <i class="fa-solid fa-circle-nodes text-red-500"></i> The Power of One
                    </h3>
                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div class="w-12 h-12 bg-red-600/20 rounded-2xl flex items-center justify-center text-red-500 flex-shrink-0">
                                <i class="fa-solid fa-1"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Single Donation</h4>
                                <p class="text-gray-400 text-sm leading-relaxed">One pint of blood contains Red Cells, Plasma, and Platelets. Each component can be used to treat different patients.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="w-12 h-12 bg-red-600/20 rounded-2xl flex items-center justify-center text-red-500 flex-shrink-0">
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Triple Impact</h4>
                                <p class="text-gray-400 text-sm leading-relaxed">Because your blood is split into 3 components, your single visit to a blood bank can literally save **3 different lives**.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-3xl font-black mb-6 leading-tight">Community Goal: <br><span class="text-red-500">10,000 Lives Protected</span></h3>
                    <div class="mb-8">
                        <div class="flex justify-between text-sm font-bold mb-3">
                            <span class="text-gray-400 uppercase tracking-widest text-[10px]">Current Progress</span>
                            <span class="text-red-500"><?php echo e(round(($stats['lives'] / 10000) * 100, 1)); ?>%</span>
                        </div>
                        <div class="w-full h-4 bg-white/10 rounded-full overflow-hidden p-1">
                            <div class="h-full bg-red-600 rounded-full shadow-[0_0_20px_rgba(220,38,38,0.5)] transition-all duration-1000" style="width: <?php echo e(($stats['lives'] / 10000) * 100); ?>%"></div>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm italic">"Your contribution is the pulse of this mission. Every drop counts toward our global safety net."</p>
                </div>
            </div>
        </div>
    </section>

    
    <section id="features" class="py-32 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-20">
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">Revolutionizing <span class="text-red-600">Donation</span>.</h2>
                <p class="text-lg text-gray-500 max-w-2xl mx-auto">Our platform combines cutting-edge technology with humanitarian mission to solve blood scarcity globally.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm transition-all duration-300">
                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 text-2xl mb-8">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Urgent Boosting</h3>
                    <p class="text-gray-500 leading-relaxed mb-6">Promote critical requests to the top of the feed instantly. Our boosting system ensures that emergency needs get maximal visibility across the network.</p>
                </div>
                <div class="feature-card bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm transition-all duration-300">
                    <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mb-8">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Premium Status</h3>
                    <p class="text-gray-500 leading-relaxed mb-6">Premium lifesavers get verified badges and priority matching. Support the platform while enjoying advanced donor analytics and features.</p>
                </div>
                <div class="feature-card bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm transition-all duration-300">
                    <div class="w-16 h-16 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-600 text-2xl mb-8">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <h3 class="text-2xl font-black mb-4">Donor Rewards</h3>
                    <p class="text-gray-500 leading-relaxed mb-6">Earn exclusive badges for your contributions. Our gamified system tracks your impact and honors your dedication to saving lives.</p>
                </div>
            </div>
        </div>
    </section>

    
    <section id="how-it-works" class="py-32 bg-gray-50 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1">
                    <h2 class="text-4xl font-black text-gray-900 mb-8">Our Mission: <br><span class="text-red-600">Frictionless Lifesaving.</span></h2>
                    <div class="space-y-10">
                        <div class="flex gap-6">
                            <div class="w-12 h-12 rounded-2xl bg-white shadow-md flex items-center justify-center text-red-600 font-black flex-shrink-0">1</div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Smart Registration</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">Join as a donor and provide your blood group and location. Our system verifies your eligibility automatically.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="w-12 h-12 rounded-2xl bg-white shadow-md flex items-center justify-center text-red-600 font-black flex-shrink-0">2</div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Instant Matching</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">When a request is posted, our algorithm immediately notifies donors with matching blood types in the same city.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="w-12 h-12 rounded-2xl bg-white shadow-md flex items-center justify-center text-red-600 font-black flex-shrink-0">3</div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Direct Impact</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">Connect directly with the requester, complete the donation, and earn badges for your contribution to humanity.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2 relative">
                    <div class="bg-white p-4 rounded-[3rem] shadow-2xl relative z-10">
                        <img src="https://images.unsplash.com/photo-1615461066159-fea0960485d5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" alt="Blood Donation" class="rounded-[2.5rem] w-full object-cover h-[500px]">
                        <div class="absolute -bottom-6 -left-6 bg-red-600 text-white p-8 rounded-3xl shadow-xl">
                            <p class="text-3xl font-black mb-1">100%</p>
                            <p class="text-[10px] font-bold uppercase tracking-widest">Secure & Transparent</p>
                        </div>
                    </div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[110%] h-[110%] border-2 border-red-100 rounded-full -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="py-20 px-6">
        <div class="max-w-5xl mx-auto hero-gradient rounded-[4rem] p-12 md:p-20 text-white text-center shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-4xl md:text-6xl font-black mb-8 leading-tight">Ready to become a <br> Real-Life Hero?</h2>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="<?php echo e(route('register')); ?>" class="bg-white text-red-600 px-12 py-5 rounded-3xl font-black hover:scale-105 transition-transform shadow-xl">Start Saving Lives Today</a>
                    <a href="<?php echo e(route('login')); ?>" class="bg-black/20 backdrop-blur-md border border-white/20 px-12 py-5 rounded-3xl font-black hover:bg-black/40 transition-all">Member Login</a>
                </div>
            </div>
            <div class="absolute bottom-0 right-0 opacity-10">
                <i class="fa-solid fa-droplet text-[30rem] -mb-40 -mr-20"></i>
            </div>
        </div>
    </section>

    <footer class="py-12 px-6 border-t border-gray-100">
        <div class="max-w-7xl mx-auto flex flex-col md:row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-red-600 rounded-xl flex items-center justify-center text-white text-sm">🩸</div>
                <span class="font-extrabold tracking-tighter">E-BLOOD</span>
            </div>
            <p class="text-sm text-gray-400">© 2026 E-Blood Donation System. Dedicated to Humanity.</p>
            <div class="flex gap-6">
                <a href="#" class="text-gray-400 hover:text-gray-900 transition"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="text-gray-400 hover:text-gray-900 transition"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="text-gray-400 hover:text-gray-900 transition"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\Users\hp\OneDrive\Desktop\eblood\eblood\resources\views/landing.blade.php ENDPATH**/ ?>