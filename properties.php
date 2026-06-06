<?php
/**
 * Samreddhi Properties - Dynamic Search Catalog (PHP)
 */
require_once __DIR__ . '/db.php';
include __DIR__ . '/header.php';

// Prepare active search filters on properties
$searchKeyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$typeFilter = isset($_GET['type']) ? trim($_GET['type']) : 'all';
$purposeFilter = isset($_GET['purpose']) ? trim($_GET['purpose']) : 'all';
$cityFilter = isset($_GET['city']) ? trim($_GET['city']) : 'all';
$priceMax = isset($_GET['priceMax']) ? floatval($_GET['priceMax']) : 50000000;
$areaMin = isset($_GET['areaMin']) ? intval($_GET['areaMin']) : 0;
$bedsFilter = isset($_GET['beds']) ? intval($_GET['beds']) : 0;
$bathsFilter = isset($_GET['baths']) ? intval($_GET['baths']) : 0;
$sortRule = isset($_GET['sort']) ? trim($_GET['sort']) : 'newest';

$filters = [
    'search' => $searchKeyword,
    'type' => $typeFilter,
    'purpose' => $purposeFilter,
    'city' => $cityFilter,
    'priceMax' => $priceMax,
    'areaMin' => $areaMin,
    'bedrooms' => $bedsFilter,
    'bathrooms' => $bathsFilter,
    'sort' => $sortRule
];

// Query catalog matching parameters
$properties = Database::getProperties($filters);
?>

<div class="bg-slate-50 min-h-screen text-left">
    <!-- Header banner -->
    <div class="bg-primary text-white py-12 px-4 shadow-sm relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(37,99,235,0.1),transparent_50%)] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto space-y-2">
            <span class="text-secondary text-xs uppercase tracking-widest font-mono font-bold block">Consolidated Property Exchange</span>
            <h1 class="text-3xl sm:text-4xl font-bold font-display">Properties Catalog Index</h1>
            <p class="text-slate-400 text-xs sm:text-sm font-light leading-relaxed max-w-xl">
                Filter by asset class, pricing allocations, and dimensional metrics. Vetted with live compliance coordinates.
            </p>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Filters Sidebar (Column 1) -->
        <aside class="lg:col-span-1 space-y-6">
            <form action="properties.php" method="GET" class="bg-white border border-slate-200/60 p-6 rounded-2xl shadow-sm space-y-5">
                <div class="flex justify-between items-center pb-2 border-b border-slate-100">
                    <h3 class="text-sm font-bold font-display text-primary flex items-center gap-1.5">
                        <span>🎚</span> Search Controls
                    </h3>
                    <a href="properties.php" class="text-[10px] text-secondary hover:underline font-mono uppercase tracking-wider font-extrabold">Reset</a>
                </div>

                <!-- Keywords -->
                <div class="space-y-1 text-xs">
                    <label class="font-bold text-slate-700 block">Keyword Search</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($searchKeyword); ?>" class="w-full bg-slate-50 border border-slate-200 p-2.5 rounded-xl text-xs outline-none focus:border-secondary transition placeholder:text-slate-400 font-semibold" placeholder="Wall Street, Los Angeles..." />
                </div>

                <!-- Asset Type Classifier -->
                <div class="space-y-1 text-xs">
                    <label class="font-bold text-slate-700 block">Property Class</label>
                    <select name="type" class="w-full bg-slate-50 border border-slate-200 p-2.5 rounded-xl text-xs outline-none focus:border-secondary cursor-pointer font-semibold">
                        <option value="all" <?php echo ($typeFilter === 'all') ? 'selected' : ''; ?>>All Categories</option>
                        <option value="office" <?php echo ($typeFilter === 'office') ? 'selected' : ''; ?>>Corporate Office Space</option>
                        <option value="warehouse" <?php echo ($typeFilter === 'warehouse') ? 'selected' : ''; ?>>Smart Warehouse</option>
                        <option value="industrial" <?php echo ($typeFilter === 'industrial') ? 'selected' : ''; ?>>Heavy Industrial Complex</option>
                        <option value="residential" <?php echo ($typeFilter === 'residential') ? 'selected' : ''; ?>>Premium Residential</option>
                        <option value="retail" <?php echo ($typeFilter === 'retail') ? 'selected' : ''; ?>>Commercial Storefront</option>
                        <option value="land" <?php echo ($typeFilter === 'land') ? 'selected' : ''; ?>>Strategic Zoned Land</option>
                    </select>
                </div>

                <!-- Purpose Selector -->
                <div class="space-y-1 text-xs">
                    <label class="font-bold text-slate-700 block">Procurement Goal</label>
                    <select name="purpose" class="w-full bg-slate-50 border border-slate-200 p-2.5 rounded-xl text-xs outline-none focus:border-secondary cursor-pointer font-semibold">
                        <option value="all" <?php echo ($purposeFilter === 'all') ? 'selected' : ''; ?>>All Goals</option>
                        <option value="sale" <?php echo ($purposeFilter === 'sale') ? 'selected' : ''; ?>>For Purchase / Sale</option>
                        <option value="rent" <?php echo ($purposeFilter === 'rent') ? 'selected' : ''; ?>>For Rent</option>
                        <option value="lease" <?php echo ($purposeFilter === 'lease') ? 'selected' : ''; ?>>For Long-Term Lease</option>
                    </select>
                </div>

                <!-- City Search Area -->
                <div class="space-y-1 text-xs">
                    <label class="font-bold text-slate-700 block">Territory / Location</label>
                    <select name="city" class="w-full bg-slate-50 border border-slate-200 p-2.5 rounded-xl text-xs outline-none cursor-pointer font-semibold">
                        <option value="all" <?php echo ($cityFilter === 'all') ? 'selected' : ''; ?>>All Cities</option>
                        <option value="new york" <?php echo ($cityFilter === 'new york') ? 'selected' : ''; ?>>New York</option>
                        <option value="los angeles" <?php echo ($cityFilter === 'los angeles') ? 'selected' : ''; ?>>Los Angeles</option>
                        <option value="chicago" <?php echo ($cityFilter === 'chicago') ? 'selected' : ''; ?>>Chicago</option>
                        <option value="detroit" <?php echo ($cityFilter === 'detroit') ? 'selected' : ''; ?>>Detroit</option>
                        <option value="beverly hills" <?php echo ($cityFilter === 'beverly hills') ? 'selected' : ''; ?>>Beverly Hills</option>
                        <option value="malibu" <?php echo ($cityFilter === 'malibu') ? 'selected' : ''; ?>>Malibu</option>
                    </select>
                </div>

                <!-- Max Budget Allocation -->
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between font-bold text-slate-700">
                        <span>Max Pricing</span>
                        <span class="text-secondary">$<?php echo number_format($priceMax / 1000000, 1); ?>M</span>
                    </div>
                    <input type="range" name="priceMax" min="10000" max="50000000" step="50000" value="<?php echo htmlspecialchars($priceMax); ?>" class="w-full h-1.5 bg-slate-150 rounded-lg appearance-none cursor-pointer accent-secondary" oninput="this.previousElementSibling.lastElementChild.textContent = '$' + (this.value / 1000000).toFixed(1) + 'M'" />
                </div>

                <!-- Min Area sizing -->
                <div class="space-y-1 text-xs">
                    <label class="font-bold text-slate-700 block">Min Area Size (sq ft)</label>
                    <input type="number" name="areaMin" value="<?php echo htmlspecialchars($areaMin); ?>" min="0" step="500" class="w-full bg-slate-50 border border-slate-200 p-2.5 rounded-xl text-xs font-semibold outline-none focus:border-secondary" placeholder="0" />
                </div>

                <!-- Bedrooms -->
                <div class="space-y-1 text-xs">
                    <label class="font-bold text-slate-700 block">Min Bedrooms (For Residential)</label>
                    <input type="number" name="beds" value="<?php echo htmlspecialchars($bedsFilter); ?>" min="0" class="w-full bg-slate-50 border border-slate-200 p-2.5 rounded-xl text-xs font-semibold outline-none pointer-events-auto" placeholder="0" />
                </div>

                <!-- Sorting policy -->
                <div class="space-y-1 text-xs">
                    <label class="font-bold text-slate-700 block">Sort Parameters</label>
                    <select name="sort" class="w-full bg-slate-50 border border-slate-200 p-2.5 rounded-xl text-xs cursor-pointer font-semibold outline-none focus:border-secondary">
                        <option value="newest" <?php echo ($sortRule === 'newest') ? 'selected' : ''; ?>>Newest First</option>
                        <option value="price-asc" <?php echo ($sortRule === 'price-asc') ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price-desc" <?php echo ($sortRule === 'price-desc') ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="area-desc" <?php echo ($sortRule === 'area-desc') ? 'selected' : ''; ?>>Area: High to Low</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary/95 text-white py-3 rounded-xl transition text-[10px] font-mono font-bold uppercase tracking-wider cursor-pointer">
                    Submit Query Filters
                </button>
            </form>
        </aside>

        <!-- Right Side: Catalog list grid (Column 2-4) -->
        <main class="lg:col-span-3 space-y-6">
            <!-- Results count & visual controller toolbar -->
            <div class="bg-white border border-slate-200/50 p-4.5 rounded-2xl flex flex-wrap justify-between items-center gap-3 shadow-sm">
                <div class="text-xs font-semibold text-slate-600">
                    Showing <span class="text-primary font-bold font-mono text-sm"><?php echo count($properties); ?></span> matched properties in registry exchange
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest font-mono">Layout mode:</label>
                    <div class="flex border border-slate-200 rounded-lg overflow-hidden text-xs bg-slate-50">
                        <span class="px-3 py-1.5 bg-white text-secondary font-bold select-none cursor-pointer">Grid Layout</span>
                    </div>
                </div>
            </div>

            <!-- Match Grid -->
            <?php if (empty($properties)): ?>
                <div class="bg-white border border-slate-200 p-16 rounded-2.5xl text-center space-y-4 shadow-sm">
                    <span class="text-4xl block">🔍</span>
                    <h3 class="text-md font-bold text-slate-800">No properties matched your inputs</h3>
                    <p class="text-xs text-slate-400 font-light max-w-sm mx-auto">Try lowering the budget cap or broadening keywords in the sidebar filtration utility.</p>
                    <a href="properties.php" class="inline-block bg-slate-100 hover:bg-slate-200 py-2.5 px-5 rounded-xl text-xs font-bold text-slate-700 transition font-mono uppercase tracking-wide">Clear All Filters</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php 
                    foreach ($properties as $p) {
                        $imagesArr = explode(',', $p['images']);
                        $priceFormatted = '$' . number_format($p['price']);
                        $addon = ($p['purpose'] !== 'sale') ? '/mo' : '';
                        $purposeText = ($p['purpose'] === 'sale') ? 'FOR SALE' : (($p['purpose'] === 'rent') ? 'FOR RENT' : 'FOR LEASE');
                        ?>
                        <article class="bg-white border border-slate-200/50 rounded-2.5xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col group relative">
                            <!-- Image container -->
                            <div class="h-52 relative bg-slate-950 overflow-hidden">
                                <img src="<?php echo htmlspecialchars($imagesArr[0]); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="w-full h-full object-cover group-hover:scale-103 transition-transform duration-500" />
                                <span class="absolute top-4 left-4 bg-primary text-white text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider"><?php echo htmlspecialchars($purposeText); ?></span>
                                <span class="absolute top-4 right-4 bg-white/95 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-widest"><?php echo htmlspecialchars($p['availability_status']); ?></span>
                            </div>

                            <!-- Context Panel -->
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-1 text-left">
                                    <span class="text-secondary text-[10px] font-extrabold uppercase tracking-wide font-mono block"><?php echo htmlspecialchars($p['property_type']); ?></span>
                                    <h3 class="text-md font-bold text-primary group-hover:text-secondary transition truncate">
                                        <a href="property-details.php?id=<?php echo htmlspecialchars($p['id']); ?>"><?php echo htmlspecialchars($p['title']); ?></a>
                                    </h3>
                                    <p class="text-slate-400 text-xs truncate">📍 <?php echo htmlspecialchars($p['address'] . ', ' . $p['city']); ?></p>
                                </div>

                                <!-- Technical Details -->
                                <div class="grid grid-cols-2 border-t border-b border-slate-50 py-2.5 text-[10px] text-slate-500 font-bold font-mono">
                                    <span>📐 Area: <?php echo number_format($p['area_size']); ?> sqft</span>
                                    <?php if ($p['bedrooms'] > 0): ?>
                                        <span>🛏 Beds: <?php echo htmlspecialchars($p['bedrooms']); ?></span>
                                    <?php else: ?>
                                        <span>🏢 Certified Elite Spec</span>
                                    <?php endif; ?>
                                </div>

                                <div class="flex justify-between items-center pt-1">
                                    <span class="text-base sm:text-lg font-extrabold text-primary font-display"><?php echo htmlspecialchars($priceFormatted . $addon); ?></span>
                                    <a href="property-details.php?id=<?php echo htmlspecialchars($p['id']); ?>" class="text-xs font-bold text-secondary hover:underline cursor-pointer">Details →</a>
                                </div>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php 
include __DIR__ . '/footer.php';
?>
