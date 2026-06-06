<?php
/**
 * Apex Estate - General Inquiries & Contact (PHP)
 */
require_once __DIR__ . '/db.php';

$messageSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inqId = 'inq-' . uniqid();
    $inquiry = [
        'id' => $inqId,
        'property_id' => NULL,
        'property_title' => 'General Campaign Inquiry',
        'property_reference' => 'general-inquiry',
        'name' => trim($_POST['client_name']),
        'email' => trim($_POST['client_email']),
        'phone' => trim($_POST['client_phone']),
        'message' => trim($_POST['client_message']),
        'status' => 'new'
    ];
    Database::insertInquiry($inquiry);
    $messageSuccess = 'General campaign message successfully logged in database registry manager!';
}

include __DIR__ . '/header.php';
?>

<div class="bg-slate-50 py-10 text-left">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center space-y-3">
            <span class="text-secondary text-xs uppercase tracking-widest font-mono font-bold block">Advisory Access</span>
            <h1 class="text-3xl sm:text-4xl font-bold font-display text-primary">Inquire Advisory Counsel Support</h1>
            <p class="text-slate-500 text-xs sm:text-sm font-light max-w-md mx-auto leading-relaxed">
                Connect with institutional real estate advisors instantly regarding capital allocations or asset lists.
            </p>
        </div>

        <?php if (!empty($messageSuccess)): ?>
            <div class="bg-emerald-50 border border-emerald-200 p-5 rounded-2xl flex items-center gap-3 shadow-sm">
                <span class="text-3xl">✓</span>
                <div>
                    <h4 class="text-emerald-900 font-bold text-sm">Campaign Log successful</h4>
                    <p class="text-emerald-700 text-xs font-semibold"><?php echo htmlspecialchars($messageSuccess); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Left Block contact info links -->
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-white border p-6 sm:p-8 rounded-2.5xl space-y-5 shadow-sm">
                    <h3 class="text-sm font-bold font-display uppercase tracking-wider text-slate-400 font-mono pb-2.5 border-b border-slate-100">Global Offices</h3>
                    
                    <div class="space-y-4 text-xs font-medium text-slate-700 leading-normal">
                        <div class="space-y-1">
                            <span class="text-secondary font-bold uppercase block tracking-wider font-mono text-[10px]">Headquarters Brokerage</span>
                            <p class="font-bold text-slate-800">77 Wall Street, Financial District</p>
                            <p class="text-slate-400 font-light">New York City, NY 10005, United States</p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-secondary font-bold uppercase block tracking-wider font-mono text-[10px]">Suburban West Coast Division</span>
                            <p class="font-bold text-slate-800">1440 Stradella Road, Bel Air</p>
                            <p class="text-slate-400 font-light">Los Angeles, CA 90077, United States</p>
                        </div>
                    </div>
                </div>

                <div class="bg-primary text-white border p-6 sm:p-8 rounded-2.5xl text-center space-y-3 shadow-sm relative overflow-hidden">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(37,99,235,0.15),transparent_60%)] pointer-events-none"></div>
                    <span class="text-3xl block">☎</span>
                    <h4 class="text-md font-display font-bold">Priority Hotline Link</h4>
                    <p class="text-xs text-slate-400 font-light pb-2 leading-relaxed">Secured institutional brokers are accessible 24/7 on priority allocations.</p>
                    <a href="tel:+15557244903" class="inline-block bg-white hover:bg-slate-50 text-slate-800 font-bold font-mono text-[10px] px-4.5 py-2.5 rounded-xl transition uppercase tracking-wider">Dial Advisory</a>
                </div>
            </div>

            <!-- Right block message board submissions -->
            <div class="lg:col-span-8">
                <div class="bg-white border border-slate-200 p-6 sm:p-10 rounded-3xl shadow-sm space-y-6">
                    <h3 class="text-sm font-mono font-bold uppercase tracking-wider text-slate-400 pb-3 border-b border-slate-100">Inquiry Brief Submission Form</h3>
                    
                    <form action="" method="POST" class="space-y-5 text-xs text-left">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-600 block">Your Full Name</label>
                                <input type="text" name="client_name" required class="w-full bg-slate-50 border p-3 rounded-xl outline-none" placeholder="Robert Sterling" />
                            </div>
                            <div class="space-y-1.5">
                                <label class="font-bold text-slate-600 block">Work Email Address</label>
                                <input type="email" name="client_email" required class="w-full bg-slate-50 border p-3 rounded-xl outline-none" placeholder="sterling@capital.com" />
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-600 block">Contact Phone Number</label>
                            <input type="tel" name="client_phone" required class="w-full bg-slate-50 border p-3 rounded-xl outline-none" placeholder="+1 (415) 300-8800" />
                        </div>

                        <div class="space-y-1.5">
                            <label class="font-bold text-slate-600 block">Comprehensive message brief</label>
                            <textarea name="client_message" rows="6" required class="w-full bg-slate-50 border p-3 rounded-xl outline-none resize-none" placeholder="Specify parameters regarding preferred locations, approximate allocation scales, zoning classifications, or operational timing constraints."></textarea>
                        </div>

                        <button type="submit" class="bg-secondary hover:bg-secondary/95 text-white py-3.5 px-6 rounded-xl transition text-[10px] font-mono font-bold uppercase tracking-wider cursor-pointer select-none">
                            Transmit Advisory Brief
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include __DIR__ . '/footer.php';
?>
