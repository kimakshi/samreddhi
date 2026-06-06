<?php
/**
 * Samreddhi Properties - Dynamic PHP Homepage
 */
require_once __DIR__ . '/db.php';
include __DIR__ . '/header.php';

// Fetch featured properties directly from database
$featuredProperties = Database::getProperties(['priceMax' => 999999999]);
$featuredProperties = array_filter($featuredProperties, fn($p) => isset($p['featured']) && $p['featured'] == 1);
$featuredProperties = array_slice($featuredProperties, 0, 3);
?>

<!-- Gorgeous Luxury Hero Section -->
<section class="relative bg-slate-950 text-white py-24 px-4 sm:px-6 lg:px-8 overflow-hidden text-left luxury-shadow">
    <!-- Semi-ambient decorative background glows -->
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(37,99,235,0.18),transparent_50%)] pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,rgba(245,158,11,0.08),transparent_40%)] pointer-events-none"></div>
    
    <div class="w-full max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative">
        <div class="lg:col-span-7 space-y-8">
            <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-secondary">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Elite Real Estate Portfolios</span>
            </div>
            
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold font-display leading-[1.1] tracking-tight bg-gradient-to-r from-white via-slate-100 to-slate-300 bg-clip-text text-transparent">
                Exceptional Asset Portfolios for Commercial & Residential Ventures
            </h1>
            
            <p class="text-slate-400 text-sm sm:text-base font-light max-w-2xl leading-relaxed">
                Unlock premier corporate buildings, high-productivity logistics warehouses, heavy industrial assembly complexes, suburban estates, and zoned plots. Tailored for scalable acquisitions and professional investments.
            </p>

            <!-- Search Console Card Bar -->
            <form action="properties.php" method="GET" class="bg-slate-900/90 border border-white/10 p-2.5 rounded-2xl flex flex-col md:flex-row gap-2.5 luxury-shadow max-w-3xl">
                <div class="flex-1 flex items-center px-3.5 gap-2.5">
                    <span class="text-slate-400">🔎</span>
                    <input type="text" name="search" class="w-full bg-transparent text-white outline-none border-none py-2 text-xs placeholder:text-slate-500 font-medium" placeholder="Search Wall Street, Bel Air, LA..." />
                </div>
                <div class="h-px md:h-10 w-full md:w-px bg-white/10 my-1 md:my-0"></div>
                <div class="flex-shrink-0 flex items-center px-3.5 gap-2.5 min-w-[150px]">
                    <span class="text-slate-400">🏢</span>
                    <select name="type" class="w-full bg-transparent text-white outline-none border-none text-xs font-semibold cursor-pointer">
                        <option value="all" class="bg-slate-950 text-white">All Classes</option>
                        <option value="office" class="bg-slate-950 text-white">Office Space</option>
                        <option value="warehouse" class="bg-slate-950 text-white">Warehouse</option>
                        <option value="industrial" class="bg-slate-950 text-white">Industrial</option>
                        <option value="residential" class="bg-slate-950 text-white">Residential</option>
                        <option value="retail" class="bg-slate-950 text-white">Retail Shop</option>
                        <option value="land" class="bg-slate-950 text-white">Zoned Land</option>
                    </select>
                </div>
                <button type="submit" class="bg-secondary hover:bg-secondary/95 text-white py-3.5 px-6 rounded-xl transition font-bold font-mono text-[10px] uppercase tracking-wider cursor-pointer whitespace-nowrap">
                    Search Index →
                </button>
            </form>
            
            <!-- Statistical Highlights -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 pt-4 border-t border-white/5">
                <div>
                    <span class="block text-2xl sm:text-3xl font-bold font-display text-white">$14.2B+</span>
                    <span class="block text-[10px] text-slate-500 font-semibold uppercase tracking-wider">Asset Transactions</span>
                </div>
                <div>
                    <span class="block text-2xl sm:text-3xl font-bold font-display text-white">350K+</span>
                    <span class="block text-[10px] text-slate-500 font-semibold uppercase tracking-wider">Acres Active</span>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <span class="block text-2xl sm:text-3xl font-bold font-display text-white">99.8%</span>
                    <span class="block text-[10px] text-slate-500 font-semibold uppercase tracking-wider">Brokerage Rating</span>
                </div>
            </div>
        </div>
        
        <div class="lg:col-span-5 relative hidden lg:block">
            <!-- Modern Bento Banner Layout with premium property preview -->
            <div class="relative rounded-3xl overflow-hidden glass-dark p-3.5">
                <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=600" class="w-full h-80 object-cover rounded-2xl shadow-inner select-none" alt="Samreddhi Properties Premium Header" />
                <div class="absolute bottom-10 left-10 right-10 bg-slate-950/80 backdrop-blur-xl border border-white/10 p-5 rounded-2xl text-left">
                    <span class="text-secondary text-[9px] font-bold font-mono uppercase tracking-widest block">Core Headquarters Asset</span>
                    <h4 class="text-sm font-bold text-white mt-1">The Vertex Corporate Headquarters</h4>
                    <p class="text-slate-400 text-xs mt-0.5">77 Wall Street • New York, NY</p>
                    <div class="mt-3.5 flex justify-between items-center text-xs">
                        <span class="font-bold text-accent">$48.5M Valuation</span>
                        <a href="property-details.php?id=prop-1" class="text-white hover:text-secondary underline font-semibold transition">Inspect Map →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categorical shortcuts bento-card grids -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-left">
    <div class="space-y-2 mb-10">
        <span class="text-secondary text-xs uppercase tracking-widest font-mono font-bold block">Asset Classification</span>
        <h2 class="text-2xl sm:text-3xl font-bold font-display text-primary">Dynamic Property Portfolios</h2>
        <p class="text-slate-500 text-xs font-light max-w-xl">Browse targeted categories to accelerate your property selection.</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Office -->
        <a href="properties.php?type=office" class="bg-white border border-slate-200/55 p-5 rounded-2xl block hover:border-secondary hover:shadow-md transition text-left group">
            <span class="text-2xl block mb-3.5 group-hover:scale-110 transition duration-300">🏢</span>
            <h4 class="text-xs font-extrabold text-primary uppercase font-mono group-hover:text-secondary">Office Spaces</h4>
            <span class="text-[10px] text-slate-400 font-medium block mt-1">Corporate HQ</span>
        </a>
        <!-- Warehouse -->
        <a href="properties.php?type=warehouse" class="bg-white border border-slate-200/55 p-5 rounded-2xl block hover:border-secondary hover:shadow-md transition text-left group">
            <span class="text-2xl block mb-3.5 group-hover:scale-110 transition duration-300">📦</span>
            <h4 class="text-xs font-extrabold text-primary uppercase font-mono group-hover:text-secondary">Warehouses</h4>
            <span class="text-[10px] text-slate-400 font-medium block mt-1">Smart Logistics</span>
        </a>
        <!-- Industrial -->
        <a href="properties.php?type=industrial" class="bg-white border border-slate-200/55 p-5 rounded-2xl block hover:border-secondary hover:shadow-md transition text-left group">
            <span class="text-2xl block mb-3.5 group-hover:scale-110 transition duration-300">⚙</span>
            <h4 class="text-xs font-extrabold text-primary uppercase font-mono group-hover:text-secondary">Industrial</h4>
            <span class="text-[10px] text-slate-400 font-medium block mt-1">Heavy Plants</span>
        </a>
        <!-- Residential -->
        <a href="properties.php?type=residential" class="bg-white border border-slate-200/55 p-5 rounded-2xl block hover:border-secondary hover:shadow-md transition text-left group">
            <span class="text-2xl block mb-3.5 group-hover:scale-110 transition duration-300">🏡</span>
            <h4 class="text-xs font-extrabold text-primary uppercase font-mono group-hover:text-secondary">Residential</h4>
            <span class="text-[10px] text-slate-400 font-medium block mt-1">Luxury Villas</span>
        </a>
        <!-- Retail -->
        <a href="properties.php?type=retail" class="bg-white border border-slate-200/55 p-5 rounded-2xl block hover:border-secondary hover:shadow-md transition text-left group">
            <span class="text-2xl block mb-3.5 group-hover:scale-110 transition duration-300">🛍</span>
            <h4 class="text-xs font-extrabold text-primary uppercase font-mono group-hover:text-secondary">Retail Shops</h4>
            <span class="text-[10px] text-slate-400 font-medium block mt-1">Busy Galleries</span>
        </a>
        <!-- Land -->
        <a href="properties.php?type=land" class="bg-white border border-slate-200/55 p-5 rounded-2xl block hover:border-secondary hover:shadow-md transition text-left group">
            <span class="text-2xl block mb-3.5 group-hover:scale-110 transition duration-300">🗺</span>
            <h4 class="text-xs font-extrabold text-primary uppercase font-mono group-hover:text-secondary">Strategic Land</h4>
            <span class="text-[10px] text-slate-400 font-medium block mt-1">Zoned Plots</span>
        </a>
    </div>
</section>

<!-- Featured properties grid -->
<section class="bg-slate-50 py-16 border-t border-b border-slate-100 text-left">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-3 mb-10">
            <div class="space-y-2">
                <span class="text-secondary text-xs uppercase tracking-widest font-mono font-bold block">Elite Selections</span>
                <h2 class="text-2xl sm:text-3xl font-bold font-display text-primary">Featured Real Estate Portfolios</h2>
                <p class="text-slate-500 text-xs font-light max-w-sm">Inspected, accredited, and cleared assets recommended for procurement.</p>
            </div>
            <a href="properties.php" class="bg-white border border-slate-250 hover:bg-slate-50 py-2.5 px-5 rounded-xl text-xs font-bold font-mono uppercase tracking-wide transition shrink-0 luxury-shadow">
                View Full Catalog →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            if (empty($featuredProperties)) {
                echo '<div class="col-span-full border p-12 bg-white rounded-2.5xl text-center text-slate-500 text-xs font-semibold">No featured properties available currently in database.</div>';
            } else {
                foreach ($featuredProperties as $p) {
                    $imagesArr = explode(',', $p['images']);
                    $priceFormatted = '$' . number_format($p['price']);
                    $addon = ($p['purpose'] !== 'sale') ? '/mo' : '';
                    $purposeLabel = ($p['purpose'] === 'sale') ? 'FOR SALE' : (($p['purpose'] === 'rent') ? 'FOR RENT' : 'FOR LEASE');
                    ?>
                    <article class="bg-white border border-slate-200/50 rounded-2.5xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group relative">
                        <!-- Image Block -->
                        <div class="h-56 relative bg-slate-950 overflow-hidden">
                            <img src="<?php echo htmlspecialchars($imagesArr[0]); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 select-none" />
                            <span class="absolute top-4 left-4 bg-primary text-white text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider"><?php echo htmlspecialchars($purposeLabel); ?></span>
                            <span class="absolute top-4 right-4 bg-white/90 text-primary text-[10px] font-bold px-2.5 py-1 rounded-md max-w-full truncate uppercase tracking-widest"><?php echo htmlspecialchars($p['availability_status']); ?></span>
                        </div>

                        <!-- Content Block -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-1.5 text-left">
                                <span class="text-secondary text-[11px] font-extrabold uppercase tracking-wide font-mono block"><?php echo htmlspecialchars($p['property_type']); ?></span>
                                <h3 class="text-base font-bold text-primary group-hover:text-secondary transition block truncate">
                                    <a href="property-details.php?id=<?php echo htmlspecialchars($p['id']); ?>"><?php echo htmlspecialchars($p['title']); ?></a>
                                </h3>
                                <p class="text-slate-400 text-xs truncate">📍 <?php echo htmlspecialchars($p['address'] . ', ' . $p['city']); ?></p>
                                <p class="text-slate-500 text-xs font-light line-clamp-2 pt-1"><?php echo htmlspecialchars($p['description']); ?></p>
                            </div>

                            <!-- Specs info row -->
                            <div class="flex justify-between items-center text-[10px] text-slate-500 font-bold font-mono py-3 border-t border-b border-slate-50">
                                <span>📐 Area: <?php echo number_format($p['area_size']); ?> sq ft</span>
                                <?php if ($p['bedrooms'] > 0): ?>
                                    <span>🛏 Beds: <?php echo htmlspecialchars($p['bedrooms']); ?></span>
                                <?php else: ?>
                                    <span>🏢 High Tier Spec</span>
                                <?php endif; ?>
                            </div>

                            <div class="flex justify-between items-center">
                                <div class="text-left">
                                    <span class="block text-[8px] font-extrabold text-slate-400 uppercase tracking-wider font-mono">Asking Cap</span>
                                    <span class="text-md sm:text-lg font-extrabold text-primary font-display"><?php echo htmlspecialchars($priceFormatted . $addon); ?></span>
                                </div>
                                <a href="property-details.php?id=<?php echo htmlspecialchars($p['id']); ?>" class="bg-slate-100 hover:bg-secondary hover:text-white px-4 py-2.5 rounded-xl text-xs font-extrabold text-slate-700 transition tracking-wide cursor-pointer select-none">
                                    Explore Asset
                                </a>
                            </div>
                        </div>
                    </article>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Dynamic Testimonial Carousel display -->
<section class="bg-primary text-white py-16 px-4 text-left relative overflow-hidden">
    <!-- Ambient mesh background -->
    <div class="absolute inset-x-0 bottom-0 top-1/2 bg-[radial-gradient(ellipse_at_bottom,rgba(37,99,235,0.12),transparent_60%)] pointer-events-none"></div>

    <div class="w-full max-w-4xl mx-auto text-center space-y-6 relative">
        <span class="text-secondary text-xs uppercase tracking-widest font-mono font-bold block">Testimonial Success</span>
        
        <h2 class="text-2xl sm:text-3xl font-bold font-display text-white">Trust of Enterprise Operators</h2>
        
        <div id="dynamic-testimonial" class="py-8 space-y-6">
            <p class="text-sm sm:text-base md:text-lg font-light italic leading-relaxed text-slate-300">
                "Acquiring our new 154,000 sq ft smart corporate tower through Samreddhi Properties was flawless. The platform provides deep, vetted data transparency allowing our legal team to execute with zero structural friction."
            </p>
            <div class="flex items-center justify-center gap-3">
                <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=100" class="w-10 h-10 rounded-full object-cover border border-white/20" alt="Testimonial contributor" />
                <div class="text-left">
                    <cite class="block text-xs font-bold text-white not-italic">Eleanor Vance</cite>
                    <span class="block text-[10px] text-slate-500 font-medium">VP of Operations, Premium Logistics Corp</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to action block -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-left">
    <div class="bg-gradient-to-r from-secondary to-blue-700 rounded-3xl p-8 sm:p-12 relative overflow-hidden shadow-xl text-white">
        <!-- Ambients background -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.1),transparent_60%)] pointer-events-none"></div>

        <div class="max-w-2xl space-y-6 relative">
            <h2 class="text-3xl sm:text-4xl font-bold font-display tracking-tight leading-tight">Ready to Invest or List Your Premium Commercial Asset?</h2>
            <p class="text-blue-100 text-xs sm:text-sm font-light leading-relaxed">
                Unlock robust broker services, customized marketing packages, direct leads integration, and automated visits scheduler for your entire portfolio stack.
            </p>
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="properties.php" class="bg-white text-secondary hover:bg-slate-50 px-5.5 py-3 rounded-xl font-bold text-xs font-mono uppercase tracking-wider transition luxury-shadow">
                    Browse Index
                </a>
                <a href="contact.php" class="border border-white/30 hover:bg-white/10 px-5.5 py-3 rounded-xl font-bold text-xs font-mono uppercase tracking-wider transition">
                    Contact Advisory
                </a>
            </div>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/footer.php';
?>