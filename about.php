<?php
/**
 * Samreddhi Properties - About Us Editorial Layout (PHP)
 */
require_once __DIR__ . '/db.php';
include __DIR__ . '/header.php';
?>

<div class="bg-slate-50 py-10 text-left">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center space-y-3 pb-4">
            <span class="text-secondary text-xs uppercase tracking-widest font-mono font-bold block">Elite Structural Leadership</span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold font-display text-primary">Vigorous Transparency, Masterful Assets</h1>
            <p class="text-slate-500 text-xs sm:text-sm font-light max-w-xl mx-auto leading-relaxed">
                Defining institutional standards of investment brokers in commercial real estate portals worldwide.
            </p>
        </div>

        <!-- Premium Section Banner Grid -->
        <article class="grid grid-cols-1 lg:grid-cols-2 gap-12 bg-white border p-6 sm:p-10 rounded-3xl shadow-sm items-center">
            <div class="space-y-6">
                <span class="text-secondary text-[10px] font-extrabold uppercase tracking-widest font-mono block">Our Core Core Mission</span>
                <h2 class="text-2xl sm:text-3xl font-bold font-display text-primary leading-tight">Securing Capital Placement on Real estate</h2>
                <p class="text-slate-600 text-xs sm:text-sm font-light leading-relaxed">
                    At Samreddhi Properties, we don't merely present property listings; we design compliance-ready environments. Every industrial logistics center, smart office tower corporate headquarters, or coastal residential manor undergoes rigorous vetting processes by our geotechnical committees.
                </p>
                <p class="text-slate-600 text-xs sm:text-sm font-light leading-relaxed">
                    Headquartered on Wall Street, New York, our platform serves multi-signatures institutions, broker groups, and sovereign entities with total transactional assurance.
                </p>
            </div>
            <div class="relative rounded-2xl overflow-hidden shadow-md">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=700" class="w-full h-80 object-cover" alt="Apex Boardroom meetings" />
            </div>
        </article>

        <!-- Dynamic value parameters columns -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white border p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-4">
                <span class="text-3xl">🛡</span>
                <h4 class="text-md font-bold font-display text-primary">Uncompromising Vetting</h4>
                <p class="text-slate-500 text-xs font-light leading-relaxed">
                    All compliance profiles, zoning codes, and geotechnical maps of candidate listings are verified prior to index catalog entry.
                </p>
            </div>
            <div class="bg-white border p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-4">
                <span class="text-3xl">📈</span>
                <h4 class="text-md font-display font-bold text-primary">Structured Analytics</h4>
                <p class="text-slate-500 text-xs font-light leading-relaxed">
                    We supply real-time transactional, utility flow rate summaries, and detailed tax schedules for all commercial investments.
                </p>
            </div>
            <div class="bg-white border p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-4">
                <span class="text-3xl">👥</span>
                <h4 class="text-md font-display font-bold text-primary">Elite Client Focus</h4>
                <p class="text-slate-500 text-xs font-light leading-relaxed">
                    Personalized inspection coordinators manage logistics itineraries, security clearance authorizations, and direct brokerage negotiations.
                </p>
            </div>
        </section>
    </div>
</div>

<?php 
include __DIR__ . '/footer.php';
?>
