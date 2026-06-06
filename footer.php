<?php
/**
 * Samreddhi Properties - Common Page Footer (PHP)
 */
?>
    </main>

    <!-- Master Footer Block layout -->
    <footer class="bg-primary text-white border-t border-white/10 shrink-0">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-left">
            <!-- Column 1: Brand briefings -->
            <div class="space-y-4">
                <a href="index.php" class="flex items-center gap-2.5 text-xl font-bold font-display tracking-tight text-white mb-2">
                    <svg class="w-5.5 h-5.5 text-secondary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 10.5V20a1 1 0 0 1-1 1h-5v-6h-2v6H6a1 1 0 0 1-1-1v-9.5l7-4.8 7 4.8zM12 2a1 1 0 0 1 .57.18l8 5.5A1 1 0 0 1 20 9.32V20a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V9.32a1 1 0 0 1-.43-.82V8.5L11.43 2.18A1 1 0 0 1 12 2z"/>
                    </svg>
                    <span>APEX<span class="text-secondary font-medium">ESTATE</span></span>
                </a>
                <p class="text-slate-400 text-xs leading-relaxed max-w-sm">
                    Samreddhi Properties is a global, secure, institutional commercial asset broker listing robust, vetted industrial zones and residential domains.
                </p>
                <div class="text-slate-500 font-mono text-[9px] space-y-0.5">
                    <p>ENGINE: PHP PDO DATABASE ACTIVE</p>
                    <p>MAPPED PORT: 3000 DEV ACTIVE</p>
                </div>
            </div>

            <!-- Column 2: Classifications and query mappings -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white font-mono">Asset Classes</h3>
                <ul class="space-y-2 text-xs text-slate-400 font-medium">
                    <li><a href="properties.php?type=office" class="hover:text-secondary transition block">Headquarter Office Spaces</a></li>
                    <li><a href="properties.php?type=warehouse" class="hover:text-secondary transition block">Logistics Distribution Warehouses</a></li>
                    <li><a href="properties.php?type=industrial" class="hover:text-secondary transition block">Heavy Assembly Industrial Complexes</a></li>
                    <li><a href="properties.php?type=residential" class="hover:text-secondary transition block">Bel Air & Suburban Residential Estates</a></li>
                    <li><a href="properties.php?type=retail" class="hover:text-secondary transition block">Commercial Galleries & Shops</a></li>
                    <li><a href="properties.php?type=land" class="hover:text-secondary transition block">Zoned Plots & Strategic Development Land</a></li>
                </ul>
            </div>

            <!-- Column 3: shortcuts & CRM paths -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white font-mono">Marketplace Paths</h3>
                <ul class="space-y-2 text-xs text-slate-400 font-medium">
                    <li><a href="properties.php" class="hover:text-secondary transition block">Browse General Index</a></li>
                    <li><a href="about.php" class="hover:text-secondary transition block">Vision & Values Portfolio</a></li>
                    <li><a href="contact.php" class="hover:text-secondary transition block">Inquire Direct Agent Support</a></li>
                    <li><a href="dashboard.php" class="hover:text-secondary transition block">Active Workspace portal</a></li>
                    <li><a href="dashboard.php?tab=inquiries" class="hover:text-secondary transition block">Incoming Leads Log</a></li>
                    <li><a href="dashboard.php?tab=tours" class="hover:text-secondary transition block">Inspection Tours Schedule</a></li>
                </ul>
            </div>

            <!-- Column 4: Digest signups -->
            <div class="space-y-4 text-xs">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white font-mono">Marketplace Digest</h3>
                <p class="text-slate-400 leading-relaxed">Submit your emails to receive instant listing notifications when premium properties are posted.</p>
                <form onsubmit="alert('Demoisement Brief synchronization active! Subscribed.'); return false;" class="space-y-2 flex flex-col">
                    <input type="email" required class="w-full bg-slate-800 text-white rounded-xl py-2.5 px-3 border border-slate-700 outline-none text-xs" placeholder="advisor@company.com" />
                    <button type="submit" class="w-full bg-secondary hover:bg-secondary/95 text-white py-2.5 rounded-xl transition font-bold font-mono text-[10px] uppercase tracking-wide cursor-pointer">Register Sync</button>
                </form>
            </div>
        </div>

        <div class="border-t border-white/10 py-6 text-center text-slate-500 text-xs">
            <p>© 2026 Samreddhi Properties Private Brokerages Ltd. All rights reserved. Mapped & Secure Platform under multi-signature protocol.</p>
        </div>
    </footer>

</body>
</html>
