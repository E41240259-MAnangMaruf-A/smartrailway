<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Railway AI - Future of Railway Safety</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #09090b; /* zinc-950 */
            color: #f4f4f5; /* zinc-100 */
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
        .glass-panel {
            background: rgba(24, 24, 27, 0.4);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-nav {
            background: rgba(9, 9, 11, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .hero-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, rgba(0,0,0,0) 70%);
            top: -100px;
            left: 50%;
            transform: translateX(-50%);
            z-index: -1;
            pointer-events: none;
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden selection:bg-emerald-500 selection:text-white">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-zinc-900 shadow-[0_0_20px_rgba(16,185,129,0.4)] group-hover:shadow-[0_0_25px_rgba(16,185,129,0.6)] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" y1="22" x2="4" y2="15"></line></svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-white group-hover:text-emerald-400 transition-colors">Smart Railway AI</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-sm font-semibold text-emerald-400 border-b-2 border-emerald-500 pb-1">Platform</a>
                    <a href="#" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Technology</a>
                    <a href="#" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Safety Logic</a>
                    <a href="#" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Docs</a>
                </div>

                <!-- Auth / CTA -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Operator Login</a>
                    <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 rounded-full bg-white text-zinc-900 text-sm font-bold hover:bg-zinc-200 transition-all transform hover:-translate-y-0.5 shadow-lg shadow-white/10">
                        Launch Console
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden min-h-screen flex items-center">
        <div class="hero-glow"></div>
        <!-- Grid background -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxwYXRoIGQ9Ik0wIDEwaDQwTTAgMjBoNDBNMCAzMGg0ME0xMCAwdjQwTTIwIDB2NDBNejAgMHY0MCIgc3Ryb2tlPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDMpIiBmaWxsPSJub25lIi8+Cjwvc3ZnPg==')] -z-10"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 w-full">
            <div class="lg:grid lg:grid-cols-12 gap-16 items-center">
                <div class="lg:col-span-7 text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full glass-panel border-emerald-500/30 text-emerald-400 text-xs font-bold tracking-widest mb-6">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        SYSTEM V2.0 ONLINE
                    </div>

                    <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-white leading-[1.1] mb-6">
                        Railway Safety, <br />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">Automated by AI</span>
                    </h1>
                    
                    <p class="mt-4 text-xl text-zinc-400 max-w-2xl mb-10 leading-relaxed font-light">
                        Deploy industrial-grade IoT sensors paired with deep learning to eliminate human error. Sub-second response times. Zero accidents.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ url('/dashboard') }}" class="px-8 py-4 rounded-full bg-emerald-500 text-zinc-950 font-bold text-lg hover:bg-emerald-400 shadow-[0_0_20px_rgba(16,185,129,0.3)] transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                            Enter Command Center
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#" class="px-8 py-4 rounded-full glass-panel text-white border border-zinc-700 font-semibold text-lg hover:bg-zinc-800 transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Watch Simulation
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 mt-16 lg:mt-0 relative animate-float">
                    <!-- Futuristic Dashboard Card -->
                    <div class="glass-panel rounded-2xl p-6 border border-zinc-800 shadow-2xl relative overflow-hidden">
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-500 to-cyan-500"></div>
                        
                        <div class="flex justify-between items-center mb-6">
                            <div class="text-xs text-zinc-400 font-mono tracking-wider uppercase">Live Telemetry - Node Alpha</div>
                            <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)] animate-pulse"></div>
                        </div>

                        <div class="space-y-6">
                            <!-- Metric 1 -->
                            <div>
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-zinc-500">Prediction Model</span>
                                    <span class="text-emerald-400 font-mono">99.9% CONFIDENCE</span>
                                </div>
                                <div class="w-full h-1.5 bg-zinc-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 w-[99.9%] shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                                </div>
                            </div>

                            <!-- Metric 2 -->
                            <div class="flex items-center gap-4 bg-zinc-900/50 rounded-xl p-4 border border-zinc-800/50">
                                <div class="w-12 h-12 rounded-lg bg-emerald-500/10 flex items-center justify-center border border-emerald-500/20">
                                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-white font-mono">0.012<span class="text-sm text-zinc-500">s</span></div>
                                    <div class="text-xs text-zinc-500 uppercase tracking-wider">Actuation Latency</div>
                                </div>
                            </div>
                            
                            <!-- State -->
                            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-4 text-center">
                                <div class="font-mono text-emerald-400 text-lg font-bold tracking-widest">GATES OPEN - SAFE</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Technology Section -->
    <section class="py-24 bg-zinc-900/50 border-y border-zinc-800/50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Intelligence at the Edge</h2>
                <p class="text-lg text-zinc-400">Our modular architecture processes sensory data locally, executing split-second safety protocols without relying on cloud latency.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-panel rounded-2xl p-8 hover:bg-zinc-800/50 transition-colors duration-300 group">
                    <div class="w-14 h-14 rounded-xl bg-zinc-800 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 border border-zinc-700">
                        <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Ultrasonic Arrays</h3>
                    <p class="text-zinc-400 leading-relaxed text-sm">Industrial-grade distance sensing ensures absolute precision in tracking approaching mass up to 5km away.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="glass-panel rounded-2xl p-8 hover:bg-zinc-800/50 transition-colors duration-300 group relative">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-cyan-500 rounded-2xl opacity-0 group-hover:opacity-20 transition duration-500 blur-sm"></div>
                    <div class="w-14 h-14 rounded-xl bg-emerald-500/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 border border-emerald-500/20 relative z-10">
                        <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 relative z-10">Predictive Machine Learning</h3>
                    <p class="text-zinc-400 leading-relaxed text-sm relative z-10">Random Forest models continuously learn and adapt to environmental noise, guaranteeing 99.8% prediction accuracy.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-panel rounded-2xl p-8 hover:bg-zinc-800/50 transition-colors duration-300 group">
                    <div class="w-14 h-14 rounded-xl bg-zinc-800 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 border border-zinc-700">
                        <svg class="h-7 w-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Automated Interlocks</h3>
                    <p class="text-zinc-400 leading-relaxed text-sm">Direct hardware control of barrier servos and signaling lights ensures foolproof deployment when thresholds are breached.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-zinc-950 border-t border-zinc-900 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded bg-emerald-500/20 flex items-center justify-center">
                    <svg class="h-4 w-4 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" y1="22" x2="4" y2="15"></line></svg>
                </div>
                <span class="text-zinc-500 font-semibold text-sm">© 2024 Smart Railway AI</span>
            </div>
            <div class="flex gap-8 text-sm text-zinc-500 font-medium">
                <a href="#" class="hover:text-emerald-400 transition-colors">Documentation</a>
                <a href="#" class="hover:text-emerald-400 transition-colors">API Reference</a>
                <a href="#" class="hover:text-emerald-400 transition-colors">System Status</a>
            </div>
        </div>
    </footer>

</body>
</html>
