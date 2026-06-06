<?php
/**
 * Samreddhi Properties - Dynamic Detailed Property View (PHP)
 */
require_once __DIR__ . '/db.php';

// Retrieve active property parameters
$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$property = null;

if (!empty($id)) {
    $property = Database::getPropertyBySlugOrId($id);
}

// Redirect if missing
if (!$property) {
    header("Location: properties.php");
    exit;
}

$images = explode(',', $property['images']);
$amenities = explode(',', $property['amenities']);
$priceFormatted = '$' . number_format($property['price']);
$addon = ($property['purpose'] !== 'sale') ? '/mo' : '';

// -----------------------------------------------------
// Handle Inquiries/Bookings Form Submissions POST requests
// -----------------------------------------------------
$messageSuccess = '';
$formType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action_type']) && $_POST['action_type'] === 'submit_inquiry') {
        $inqId = 'inq-' . uniqid();
        $inquiry = [
            'id' => $inqId,
            'property_id' => $property['id'],
            'property_title' => $property['title'],
            'property_reference' => $property['slug'],
            'name' => trim($_POST['client_name']),
            'email' => trim($_POST['client_email']),
            'phone' => trim($_POST['client_phone']),
            'message' => trim($_POST['client_message']),
            'status' => 'new'
        ];
        Database::insertInquiry($inquiry);
        $messageSuccess = 'Inquiry brief successfully registered with asset advisor Jenkins!';
        $formType = 'inquiry';
    } 
    elseif (isset($_POST['action_type']) && $_POST['action_type'] === 'book_visit') {
        $visitId = 'visit-' . uniqid();
        $visit = [
            'id' => $visitId,
            'property_id' => $property['id'],
            'property_title' => $property['title'],
            'user_id' => 'user-client', // Default preview user session ID
            'name' => trim($_POST['visitor_name']),
            'email' => trim($_POST['visitor_email']),
            'phone' => trim($_POST['visitor_phone']),
            'date' => $_POST['visit_date'],
            'time' => $_POST['visit_time'],
            'status' => 'pending'
        ];
        Database::insertVisit($visit);
        $messageSuccess = 'Inspection schedule logged! Confirming and sending booking details.';
        $formType = 'visit';
    }
}

include __DIR__ . '/header.php';
?>

<div class="bg-slate-50 py-10 text-left">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Breadcrumbs Navigation -->
        <nav class="text-xs text-slate-400 font-medium">
            <a href="index.php" class="hover:text-secondary">Home</a> • 
            <a href="properties.php" class="hover:text-secondary">Browse</a> • 
            <span class="text-slate-600 font-bold"><?php echo htmlspecialchars($property['title']); ?></span>
        </nav>

        <!-- Dynamic Form Results Response panel -->
        <?php if (!empty($messageSuccess)): ?>
            <div class="bg-emerald-50 border border-emerald-250 p-5 rounded-2xl flex items-center gap-3.5 shadow-sm">
                <span class="text-3xl">✓</span>
                <div>
                    <h4 class="text-emerald-900 font-bold text-sm">Action Complete</h4>
                    <p class="text-emerald-700 text-xs font-medium"><?php echo htmlspecialchars($messageSuccess); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Detailed title panel bar -->
        <div class="bg-white border border-slate-200/50 p-6 rounded-2.5xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6 shadow-sm">
            <div class="space-y-1.5 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="bg-slate-900 text-white text-[9px] font-extrabold font-mono px-2.5 py-1 rounded-md uppercase tracking-wider"><?php echo htmlspecialchars($property['property_type']); ?></span>
                    <span class="bg-secondary/15 text-secondary text-[9px] font-extrabold font-mono px-2.5 py-1 rounded-md uppercase tracking-wider">For <?php echo htmlspecialchars($property['purpose']); ?></span>
                    <span class="bg-emerald-100 text-emerald-800 text-[9px] font-extrabold font-mono px-2.5 py-1 rounded-md uppercase tracking-wider"><?php echo htmlspecialchars($property['availability_status']); ?></span>
                </div>
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold font-display text-primary"><?php echo htmlspecialchars($property['title']); ?></h1>
                <p class="text-slate-400 text-xs sm:text-sm">📍 <?php echo htmlspecialchars($property['address'] . ', ' . $property['city'] . ', ' . $property['state'] . ', ' . $property['country']); ?></p>
            </div>

            <div class="text-left md:text-right shrink-0">
                <span class="block text-[9px] font-mono font-extrabold text-slate-400 uppercase tracking-widest">Pricing Allocation</span>
                <span class="block text-2xl sm:text-3xl font-extrabold text-secondary font-display"><?php echo htmlspecialchars($priceFormatted . $addon); ?></span>
                <span class="text-[10px] text-slate-400 font-medium">Strictly audited by compliance committees</span>
            </div>
        </div>

        <!-- Photos showcase slide container -->
        <section class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-8 bg-slate-950 h-[320px] sm:h-[450px] rounded-3xl overflow-hidden relative border border-slate-300">
                <img src="<?php echo htmlspecialchars($images[0]); ?>" class="w-full h-full object-cover select-none" id="details-main-image-display" alt="Active property" />
                <div class="absolute bottom-5 right-5 bg-black/70 backdrop-blur text-white text-[10px] font-bold font-mono px-3.5 py-1.5 rounded-xl">
                    Institutional Asset Portfolio View
                </div>
            </div>

            <!-- Side gallery columns -->
            <div class="md:col-span-4 flex flex-row md:flex-col gap-4 overflow-x-auto md:overflow-visible">
                <?php foreach ($images as $index => $imgUrl): ?>
                    <button onclick="document.getElementById('details-main-image-display').src='<?php echo addslashes($imgUrl); ?>'" class="w-full md:h-[139px] shrink-0 bg-slate-950 rounded-2.5xl overflow-hidden border border-slate-200 hover:border-secondary transition cursor-pointer select-none">
                        <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="Thumbnail view" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition" />
                    </button>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- General properties breakdown data columns -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Info Panel (Column 1-2) -->
            <main class="lg:col-span-2 space-y-8">
                <!-- Description card -->
                <div class="bg-white border border-slate-200/50 p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 font-mono">Asset Parameters Portfolio</h3>
                    <p class="text-slate-600 text-sm font-light leading-relaxed whitespace-pre-wrap"><?php echo htmlspecialchars($property['description']); ?></p>
                </div>

                <!-- Specs bento layout -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-white border border-slate-200/50 p-5 rounded-2.5xl text-center flex flex-col justify-center items-center">
                        <span class="text-2xl mb-1.5 block">📐</span>
                        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider font-mono">Total Area Size</span>
                        <span class="text-md sm:text-base font-extrabold text-primary pt-1"><?php echo number_format($property['area_size']); ?> sq ft</span>
                    </div>

                    <?php if ($property['bedrooms'] > 0): ?>
                        <div class="bg-white border border-slate-200/50 p-5 rounded-2.5xl text-center flex flex-col justify-center items-center">
                            <span class="text-2xl mb-1.5 block">🛏</span>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider font-mono">Bedrooms Layout</span>
                            <span class="text-md sm:text-base font-extrabold text-primary pt-1"><?php echo htmlspecialchars($property['bedrooms']); ?> Rooms</span>
                        </div>
                    <?php endif; ?>

                    <?php if ($property['bathrooms'] > 0): ?>
                        <div class="bg-white border border-slate-200/50 p-5 rounded-2.5xl text-center flex flex-col justify-center items-center">
                            <span class="text-2xl mb-1.5 block">🚿</span>
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-wider font-mono">Bathrooms Total</span>
                            <span class="text-md sm:text-base font-extrabold text-primary pt-1"><?php echo htmlspecialchars($property['bathrooms']); ?> Suites</span>
                        </div>
                    <?php endif; ?>

                    <div class="bg-white border border-slate-200/50 p-5 rounded-2.5xl text-center flex flex-col justify-center items-center col-span-2 sm:col-span-1">
                        <span class="text-2xl mb-1.5 block">🚘</span>
                        <span class="text-xs text-slate-400 font-bold uppercase tracking-wider font-mono">Parking Alloc</span>
                        <span class="text-xs font-bold text-primary pt-1 leading-normal"><?php echo htmlspecialchars($property['parking'] ?: 'Standard plot garage'); ?></span>
                    </div>
                </div>

                <!-- Amenities table lists -->
                <div class="bg-white border border-slate-200/50 p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 font-mono">Institutional Amenities List</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($amenities as $am): ?>
                            <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 p-3 rounded-xl">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span class="text-xs font-bold text-slate-700"><?php echo htmlspecialchars(trim($am)); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Compliance map coordinates info box -->
                <div class="bg-white border border-slate-200/50 p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 font-mono">Zoning Vector & Geotechnical Certification</h3>
                    <div class="bg-slate-100 text-slate-700 border p-5 rounded-2.5xl space-y-2 text-xs relative overflow-hidden">
                        <span class="bg-secondary/10 text-secondary text-[9px] font-extrabold uppercase px-2 py-0.5 rounded absolute top-5 right-5 font-mono">Verified GPS GPS coordinates</span>
                        <p class="font-bold">Compliance Map Code: M-<?php echo strtoupper($property['slug']); ?></p>
                        <p class="font-light text-slate-500 leading-relaxed max-w-md">Mapped territory sits inside authorized commercial grids. Substation connections and heavy logistics channels are established. Geotechnical approval certificate is bound on record.</p>
                        <div class="pt-3 font-mono text-[10px] text-slate-400 font-semibold uppercase">
                            LAT: 40.7064 • LON: -74.0094
                        </div>
                    </div>
                </div>
            </main>

            <!-- Agent Contact Cards & Forms Sidebar (Column 3) -->
            <aside class="lg:col-span-1 space-y-8">
                
                <!-- Agent Intro Details -->
                <div class="bg-white border border-slate-200/50 p-6 rounded-2.5xl text-center space-y-4 shadow-sm">
                    <img src="<?php echo htmlspecialchars($property['agent_avatar'] ?: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200'); ?>" class="w-20 h-20 rounded-full mx-auto object-cover border-4 border-slate-50 shadow-md select-none" alt="Agent avatar" />
                    <div>
                        <h4 class="text-md font-bold font-display text-primary"><?php echo htmlspecialchars($property['agent_name']); ?></h4>
                        <span class="text-[10px] text-slate-400 uppercase tracking-widest font-bold font-mono">Certified Asset Specialist</span>
                    </div>

                    <!-- Direct Connect items -->
                    <div class="grid grid-cols-2 gap-3 pt-2 text-xs font-bold font-mono">
                        <a href="tel:<?php echo preg_replace('/[^\d+]/', '', $property['agent_phone']); ?>" class="bg-slate-100 hover:bg-slate-200 text-slate-700 p-2.5 rounded-xl block transition">Call direct</a>
                        <a href="https://wa.me/<?php echo preg_replace('/[^\d]/', '', $property['agent_phone']); ?>" class="bg-emerald-500 hover:bg-emerald-600 text-white p-2.5 rounded-xl block transition whitespace-nowrap">WhatsApp</a>
                    </div>
                </div>

                <!-- Form 1: Property Inquiry Card -->
                <div class="bg-white border border-slate-200/50 p-6 rounded-2.5xl shadow-sm space-y-4">
                    <h3 class="text-sm font-bold font-display text-primary pb-2 border-b border-slate-100">Inquire Details Brief</h3>
                    <form action="" method="POST" class="space-y-3.5 text-xs">
                        <input type="hidden" name="action_type" value="submit_inquiry" />
                        
                        <div>
                            <input type="text" name="client_name" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none" placeholder="Your Full Name" />
                        </div>
                        <div>
                            <input type="email" name="client_email" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none" placeholder="advisor@yourfirm.com" />
                        </div>
                        <div>
                            <input type="tel" name="client_phone" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none" placeholder="+1 (555) 000-0000" />
                        </div>
                        <div>
                            <textarea name="client_message" rows="4" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none resize-none" placeholder="Please send the complete prospectus layout blueprint, tax schedule details & compliance reports."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-secondary hover:bg-secondary/95 text-white py-3 rounded-xl transition text-[10px] font-mono font-bold uppercase tracking-wider cursor-pointer">
                            Submit Inquiry Brief
                        </button>
                    </form>
                </div>

                <!-- Form 2: Inspection Tour Request Tool -->
                <div class="bg-primary hover:shadow-lg border border-slate-800 p-6 rounded-2.5xl text-white space-y-4 transition-all duration-300">
                    <h3 class="text-sm font-bold font-display tracking-tight text-white pb-2 border-b border-slate-700">Schedule Physical Inspection</h3>
                    <form action="" method="POST" class="space-y-3.5 text-xs text-primary">
                        <input type="hidden" name="action_type" value="book_visit" />
                        
                        <div>
                            <input type="text" name="visitor_name" required class="w-full bg-slate-850 text-white border border-slate-700 p-2.5 rounded-xl outline-none placeholder:text-slate-500" placeholder="Visitor Name" />
                        </div>
                        <div>
                            <input type="email" name="visitor_email" required class="w-full bg-slate-850 text-white border border-slate-700 p-2.5 rounded-xl outline-none placeholder:text-slate-500" placeholder="visitor@firm.com" />
                        </div>
                        <div>
                            <input type="tel" name="visitor_phone" required class="w-full bg-slate-850 text-white border border-slate-700 p-2.5 rounded-xl outline-none placeholder:text-slate-500" placeholder="Mobile phone" />
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <label class="text-[9px] font-bold text-slate-400 block mb-1">VISIT DATE</label>
                                <input type="date" name="visit_date" required class="w-full bg-slate-850 text-white border border-slate-700 p-2.5 rounded-xl outline-none cursor-pointer" />
                            </div>
                            <div>
                                <label class="text-[9px] font-bold text-slate-400 block mb-1">VISIT TIME</label>
                                <select name="visit_time" required class="w-full bg-slate-850 text-white border border-slate-700 p-2.5 rounded-xl outline-none cursor-pointer">
                                    <option value="09:00 AM" class="bg-slate-900 text-white">09:00 AM</option>
                                    <option value="11:00 AM" class="bg-slate-900 text-white" selected>11:00 AM</option>
                                    <option value="02:00 PM" class="bg-slate-900 text-white">02:00 PM</option>
                                    <option value="04:30 PM" class="bg-slate-900 text-white">04:30 PM</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-white hover:bg-slate-100 text-primary py-3 rounded-xl transition text-[10px] font-mono font-bold uppercase tracking-wider cursor-pointer">
                            Request Booking Slot
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</div>

<?php 
include __DIR__ . '/footer.php';
?>
