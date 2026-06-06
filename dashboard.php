<?php
/**
 * Samreddhi Properties - Dynamic Workspace Portal (PHP)
 */
require_once __DIR__ . '/db.php';
include __DIR__ . '/header.php';

// Check role from session
$role = $_SESSION['role'];

// -----------------------------------------------------
// 1. Handle POST actions for listings management (CRUD)
// -----------------------------------------------------
$actionFeedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['crud_action'])) {
        $action = $_POST['crud_action'];
        
        // --- ADD PROPERTY (CREATE) ---
        if ($action === 'create_property') {
            $propId = 'prop-' . uniqid();
            $title = trim($_POST['prop_title']);
            $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)) . '-' . rand(100, 999);
            
            $newProperty = [
                'id' => $propId,
                'title' => $title,
                'slug' => $slug,
                'description' => trim($_POST['prop_description']),
                'property_type' => $_POST['prop_type'],
                'purpose' => $_POST['prop_purpose'],
                'price' => floatval($_POST['prop_price']),
                'address' => trim($_POST['prop_address']),
                'city' => trim($_POST['prop_city']),
                'state' => trim($_POST['prop_state']),
                'area_size' => intval($_POST['prop_area_size']),
                'bedrooms' => intval($_POST['prop_bedrooms']),
                'bathrooms' => intval($_POST['prop_bathrooms']),
                'parking' => trim($_POST['prop_parking']),
                'amenities' => trim($_POST['prop_amenities']) ?: 'Zoned Utilities,Express Access',
                'images' => trim($_POST['prop_images']) ?: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=800',
                'agent_id' => 'agent-1',
                'agent_name' => 'Sarah Jenkins',
                'agent_email' => 'sarah.advisor@apexestate.com',
                'agent_phone' => '+1 (555) 724-4903',
                'agent_avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200',
                'featured' => isset($_POST['prop_featured']) ? 1 : 0,
                'availability_status' => 'available'
            ];
            
            Database::insertProperty($newProperty);
            $actionFeedback = "New real estate asset '{$title}' successfully published to index!";
        }
        
        // --- EDIT PROPERTY (UPDATE STATUS) ---
        elseif ($action === 'edit_status') {
            $pId = $_POST['prop_id'];
            $newStatus = $_POST['new_status'];
            Database::updateProperty($pId, ['availability_status' => $newStatus]);
            $actionFeedback = "Property state modified to " . strtoupper($newStatus);
        }
        
        // --- DELETE PROPERTY (DESTROY) ---
        elseif ($action === 'delete_property') {
            $pId = $_POST['prop_id'];
            Database::deleteProperty($pId);
            $actionFeedback = "Real estate asset listing dropped from repository.";
        }
        
        // --- UPDATE VISIT INSPECTIONS (TOUR APPROVAL) ---
        elseif ($action === 'update_visit') {
            $vId = $_POST['visit_id'];
            $newStatus = $_POST['visit_status'];
            Database::updateVisitStatus($vId, $newStatus);
            $actionFeedback = "Visitation booking updated to [{$newStatus}].";
        }

        // --- UPDATE INQUIRY DIRECTS (LEAD RECLASSIFY) ---
        elseif ($action === 'update_inquiry') {
            $inqId = $_POST['inquiry_id'];
            $newStatus = $_POST['inquiry_status'];
            Database::updateInquiryStatus($inqId, $newStatus);
            $actionFeedback = "Lead status cataloged as " . strtoupper($newStatus);
        }
    }
}

// -----------------------------------------------------
// 2. Fetch queries for listings tables details panels
// -----------------------------------------------------
$allProperties = Database::getProperties(['priceMax' => PHP_INT_MAX]);
$allInquiries = Database::getInquiries();
$allVisits = Database::getVisits();

// Filter for clients specific inspection schedule
$clientVisits = array_filter($allVisits, fn($v) => $v['user_id'] === 'user-client');

// Calculate total valuation sums for stats panels
$totalValuation = 0;
foreach ($allProperties as $p) {
    $totalValuation += floatval($p['price']);
}
?>

<div class="bg-slate-50 min-h-screen text-left">
    <!-- Active context info banner -->
    <div class="bg-primary text-white py-10 px-4">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="space-y-1.5">
                <div class="inline-block bg-secondary text-white text-[9px] font-extrabold uppercase px-2.5 py-1 rounded font-mono">
                    System portal connected
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold font-display">Workspace Console Hub</h1>
                <p class="text-slate-400 text-xs sm:text-sm font-light">Management interface mapped under secure authorization protocol.</p>
            </div>
            
            <div class="flex items-center gap-3 bg-slate-900 border border-white/10 p-4 rounded-2xl relative">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=150" class="w-11 h-11 rounded-full object-cover shrink-0 border" alt="Profile avatar" />
                <div class="text-xs">
                    <span class="block font-bold text-white"><?php echo ($role === 'user') ? 'Alex Martinez' : (($role === 'agent') ? 'Sarah Jenkins' : 'Robert Vance (Admin)'); ?></span>
                    <span class="text-slate-400 font-mono text-[10px] uppercase"><?php echo htmlspecialchars($role); ?> PROFILE ROLE</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
        
        <!-- Feedback Alerts -->
        <?php if (!empty($actionFeedback)): ?>
            <div class="bg-emerald-50 border border-emerald-250 p-4 rounded-xl flex items-center gap-3 text-xs text-emerald-800 font-bold shadow-sm">
                <span>✓</span>
                <span><?php echo htmlspecialchars($actionFeedback); ?></span>
            </div>
        <?php endif; ?>

        <!-- ============================================ -->
        <!-- PERSPECTIVE A: STANDARD VISITOR CLIENT WORKSPACE -->
        <!-- ============================================ -->
        <?php if ($role === 'user'): ?>
            
            <!-- Dual Layout columns: Inspections & Watchlist options -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- My Visitation appointments (Col 1-7) -->
                <section class="lg:col-span-8 bg-white border border-slate-200/50 rounded-2.5xl p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex justify-between items-center pb-3 border-b">
                        <h3 class="text-md font-bold font-display text-primary">My Scheduled Inspection Tours</h3>
                        <span class="text-[9px] bg-indigo-50 text-indigo-700 font-bold px-2.5 py-1 rounded font-mono uppercase">Vetted Logs</span>
                    </div>

                    <?php if (empty($clientVisits)): ?>
                        <div class="border p-12 bg-slate-50 rounded-2xl text-center space-y-2">
                            <span class="text-2xl block">🗓</span>
                            <p class="text-xs text-slate-500 font-semibold">No active inspection schedules submitted</p>
                            <a href="properties.php" class="inline-block bg-primary text-white text-[10px] uppercase font-bold font-mono px-4 py-2 rounded-lg mt-1 tracking-wide">Pick Asset</a>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-xs font-medium text-left border-collapse">
                                <thead>
                                    <tr class="text-slate-400 border-b border-slate-100 font-mono text-[10px] pb-3">
                                        <th class="py-3 font-bold uppercase">Candidate Property</th>
                                        <th class="py-3 font-bold uppercase">Requested Date</th>
                                        <th class="py-3 font-bold uppercase">Requested Time</th>
                                        <th class="py-3 font-bold uppercase text-right">Schedule Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php foreach ($clientVisits as $v): 
                                        $badge = ($v['status'] === 'approved') ? 'bg-emerald-50 text-emerald-700' : (($v['status'] === 'declined') ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600');
                                        ?>
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="py-3.5 font-bold text-slate-800"><?php echo htmlspecialchars($v['property_title']); ?></td>
                                            <td class="py-3.5 text-slate-550 font-mono"><?php echo htmlspecialchars($v['date']); ?></td>
                                            <td class="py-3.5 text-slate-550"><?php echo htmlspecialchars($v['time']); ?></td>
                                            <td class="py-3.5 text-right font-bold">
                                                <span class="inline-block px-2.5 py-0.5 rounded-full uppercase text-[9px] font-extrabold <?php echo $badge; ?>">
                                                    <?php echo htmlspecialchars($v['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- Saved watchlists properties preview (Col 8-12) -->
                <aside class="lg:col-span-4 bg-white border border-slate-200/50 rounded-2.5xl p-6 shadow-sm space-y-6">
                    <div class="pb-3 border-b">
                        <h3 class="text-md font-bold font-display text-primary">Pre-Approved Candidates</h3>
                        <p class="text-slate-400 text-[10px] font-medium block">Pre-screened listings matching investor profile</p>
                    </div>

                    <div class="space-y-4">
                        <?php 
                        $counter = 0;
                        foreach ($allProperties as $p) {
                            if ($counter >= 3) break;
                            $counter++;
                            $imagesArr = explode(',', $p['images']);
                            ?>
                            <div class="flex items-center gap-3.5 border-b pb-3 last:border-b-0 last:pb-0">
                                <img src="<?php echo htmlspecialchars($imagesArr[0]); ?>" class="w-14 h-14 rounded-xl object-cover shrink-0 select-none bg-slate-900 border" alt="saved" />
                                <div class="min-w-0 text-xs">
                                    <h4 class="font-bold text-slate-800 truncate"><a href="property-details.php?id=<?php echo htmlspecialchars($p['id']); ?>" class="hover:text-secondary"><?php echo htmlspecialchars($p['title']); ?></a></h4>
                                    <span class="text-slate-400 text-[10px] font-mono">$<?php echo number_format($p['price']); ?> • <?php echo htmlspecialchars($p['city']); ?></span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </aside>
            </div>

        <!-- ============================================ -->
        <!-- PERSPECTIVE B: AGENTS / BROKERS WORKSPACE & ADMIN -->
        <!-- ============================================ -->
        <?php else: ?>
            
            <!-- Statistics High-Performance summary metrics -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white border rounded-2xl p-5 shadow-sm text-left">
                    <span class="text-[10px] font-mono font-extrabold text-slate-400 uppercase tracking-widest block">Active Inventory</span>
                    <span class="text-2xl font-bold font-display text-primary pt-1 block"><?php echo count($allProperties); ?> Listings</span>
                    <span class="text-[10px] text-emerald-500 font-bold block pt-0.5">100% verified status</span>
                </div>
                <div class="bg-white border rounded-2xl p-5 shadow-sm text-left">
                    <span class="text-[10px] font-mono font-extrabold text-slate-400 uppercase tracking-widest block">Cumulative Valuations</span>
                    <span class="text-2xl font-bold font-display text-primary pt-1 block">$<?php echo number_format($totalValuation / 1000000, 1); ?>M</span>
                    <span class="text-[10px] text-indigo-500 font-bold block pt-0.5">Vetted commercial ledger</span>
                </div>
                <div class="bg-white border rounded-2xl p-5 shadow-sm text-left">
                    <span class="text-[10px] font-mono font-extrabold text-slate-400 uppercase tracking-widest block">Client Leads Logged</span>
                    <span class="text-2xl font-bold font-display text-primary pt-1 block"><?php echo count($allInquiries); ?> Inquiries</span>
                    <span class="text-[10px] text-amber-500 font-bold block pt-0.5">Response rate: 89.2%</span>
                </div>
                <div class="bg-white border rounded-2xl p-5 shadow-sm text-left">
                    <span class="text-[10px] font-mono font-extrabold text-slate-400 uppercase tracking-widest block">Inspections Requested</span>
                    <span class="text-2xl font-bold font-display text-primary pt-1 block"><?php echo count($allVisits); ?> Bookings</span>
                    <span class="text-[10px] text-slate-400 font-medium block pt-0.5">Awaiting active approvals</span>
                </div>
            </section>

            <!-- Dynamic Section Grid Panels -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Listings CRUD indices (Col 1-8) -->
                <section class="lg:col-span-8 space-y-8">
                    
                    <!-- Listing table registry -->
                    <div class="bg-white border p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-6">
                        <div class="flex justify-between items-center pb-3 border-b">
                            <h3 class="text-md font-bold font-display text-primary">Manage Listings Registry</h3>
                            <span class="text-[10px] bg-slate-900 text-white font-mono font-bold px-2.5 py-1 rounded">VILLAE_INDEX</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-xs font-medium text-left border-collapse">
                                <thead>
                                    <tr class="text-slate-400 border-b border-slate-100 font-mono text-[10px] pb-3">
                                        <th class="py-3 font-bold uppercase">Asset Listing</th>
                                        <th class="py-3 font-bold uppercase">Class Type</th>
                                        <th class="py-3 font-bold uppercase">Valuation</th>
                                        <th class="py-3 font-bold uppercase">State Status</th>
                                        <th class="py-3 font-bold uppercase text-right">Database Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php foreach ($allProperties as $p): ?>
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="py-3.5 font-bold text-slate-800">
                                                <a href="property-details.php?id=<?php echo htmlspecialchars($p['id']); ?>" class="hover:text-secondary transition text-xs">
                                                    <?php echo htmlspecialchars($p['title']); ?>
                                                </a>
                                                <span class="block text-[10.5px] text-slate-450 font-normal">📍 <?php echo htmlspecialchars($p['city'] . ', ' . $p['state']); ?></span>
                                            </td>
                                            <td class="py-3.5 text-slate-550 uppercase tracking-widest font-mono text-[10px]"><?php echo htmlspecialchars($p['property_type']); ?></td>
                                            <td class="py-3.5 font-bold text-slate-700 font-mono">$<?php echo number_format($p['price']); ?></td>
                                            <td class="py-3.5">
                                                <form action="" method="POST" class="inline">
                                                    <input type="hidden" name="crud_action" value="edit_status" />
                                                    <input type="hidden" name="prop_id" value="<?php echo htmlspecialchars($p['id']); ?>" />
                                                    <select name="new_status" onchange="this.form.submit()" class="bg-slate-50 border p-1 rounded font-mono text-[9px] font-bold cursor-pointer uppercase text-slate-600">
                                                        <option value="available" <?php echo ($p['availability_status'] === 'available') ? 'selected' : ''; ?>>Available</option>
                                                        <option value="sold" <?php echo ($p['availability_status'] === 'sold') ? 'selected' : ''; ?>>Sold</option>
                                                        <option value="leased" <?php echo ($p['availability_status'] === 'leased') ? 'selected' : ''; ?>>Leased</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="py-3.5 text-right">
                                                <form action="" method="POST" onsubmit="return confirm('Drop this active property listing from database indices permanently?')" class="inline">
                                                    <input type="hidden" name="crud_action" value="delete_property" />
                                                    <input type="hidden" name="prop_id" value="<?php echo htmlspecialchars($p['id']); ?>" />
                                                    <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 px-2.5 py-1 rounded font-mono text-[9px] font-bold transition uppercase cursor-pointer">
                                                        Drop
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Inspection booked tours schedule approved/declined panel -->
                    <div class="bg-white border p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-6">
                        <div class="flex justify-between items-center pb-3 border-b">
                            <h3 class="text-md font-bold font-display text-primary">Inspection Visitation Bookings</h3>
                            <span class="text-[9px] bg-secondary/10 text-secondary font-bold px-2.5 py-1 rounded font-mono uppercase">Appointments List</span>
                        </div>

                        <?php if (empty($allVisits)): ?>
                            <div class="border p-8 bg-slate-50 rounded-2xl text-center text-slate-400 text-xs">No active inspection booked schedules yet.</div>
                        <?php else: ?>
                            <div class="overflow-x-auto">
                                <table class="w-full text-xs font-medium text-left border-collapse">
                                    <thead>
                                        <tr class="text-slate-400 border-b border-slate-100 font-mono text-[10px]">
                                            <th class="py-3 font-bold uppercase">Applicant Client</th>
                                            <th class="py-3 font-bold uppercase">Target Property</th>
                                            <th class="py-3 font-bold uppercase">Date & Hours</th>
                                            <th class="py-3 font-bold uppercase">Active Status</th>
                                            <th class="py-3 font-bold uppercase text-right">Portal Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        <?php foreach ($allVisits as $v): ?>
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="py-3.5">
                                                    <span class="block font-bold text-slate-800"><?php echo htmlspecialchars($v['name']); ?></span>
                                                    <span class="block text-[10px] text-slate-400"><?php echo htmlspecialchars($v['email']); ?> • <?php echo htmlspecialchars($v['phone']); ?></span>
                                                </td>
                                                <td class="py-3.5 text-slate-650 truncate max-w-[150px]" title="<?php echo htmlspecialchars($v['property_title']); ?>">
                                                    <?php echo htmlspecialchars($v['property_title']); ?>
                                                </td>
                                                <td class="py-3.5 text-slate-500 font-mono">
                                                    <?php echo htmlspecialchars($v['date']); ?><br>
                                                    <span class="text-[10px] font-normal text-slate-400"><?php echo htmlspecialchars($v['time']); ?></span>
                                                </td>
                                                <td class="py-3.5">
                                                    <span class="px-2.5 py-1 text-[9px] font-bold rounded-full uppercase <?php echo ($v['status'] === 'approved') ? 'bg-emerald-50 text-emerald-700' : (($v['status'] === 'declined') ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600'); ?>">
                                                        <?php echo htmlspecialchars($v['status']); ?>
                                                    </span>
                                                </td>
                                                <td class="py-3.5 text-right space-y-1">
                                                    <form action="" method="POST" class="inline-block mr-1">
                                                        <input type="hidden" name="crud_action" value="update_visit" />
                                                        <input type="hidden" name="visit_id" value="<?php echo htmlspecialchars($v['id']); ?>" />
                                                        <input type="hidden" name="visit_status" value="approved" />
                                                        <button type="submit" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded font-mono text-[9px] font-extrabold uppercase tracking-wide cursor-pointer">
                                                            Approve
                                                        </button>
                                                    </form>
                                                    <form action="" method="POST" class="inline-block">
                                                        <input type="hidden" name="crud_action" value="update_visit" />
                                                        <input type="hidden" name="visit_id" value="<?php echo htmlspecialchars($v['id']); ?>" />
                                                        <input type="hidden" name="visit_status" value="declined" />
                                                        <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 px-2 py-0.5 rounded font-mono text-[9px] font-extrabold uppercase tracking-wide cursor-pointer">
                                                            Decline
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Client campaign leads/inquiries box list -->
                    <div class="bg-white border p-6 sm:p-8 rounded-2.5xl shadow-sm space-y-6">
                        <div class="flex justify-between items-center pb-3 border-b">
                            <h3 class="text-md font-bold font-display text-primary">CRM Client Campaign Leads</h3>
                            <span class="text-[9px] bg-amber-50 text-amber-700 font-extrabold px-2.5 py-1 rounded font-mono uppercase">Inquiries Exchange</span>
                        </div>

                        <?php if (empty($allInquiries)): ?>
                            <div class="border p-8 bg-slate-50 rounded-2xl text-center text-slate-400 text-xs">No client inquiry briefs received currently.</div>
                        <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach ($allInquiries as $inq): ?>
                                    <div class="border p-4.5 rounded-2xl bg-slate-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 text-xs font-medium">
                                        <div class="space-y-1.5 text-left flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-slate-800 text-sm"><?php echo htmlspecialchars($inq['name']); ?></span>
                                                <span class="text-[9px] bg-slate-200 text-slate-700 px-2 py-0.5 rounded font-bold uppercase font-mono tracking-wider"><?php echo htmlspecialchars($inq['property_title'] ?: 'General'); ?></span>
                                            </div>
                                            <p class="text-[10px] text-slate-450 font-mono"><?php echo htmlspecialchars($inq['email']); ?> • <?php echo htmlspecialchars($inq['phone']); ?></p>
                                            <p class="text-slate-600 text-xs font-light max-w-2xl leading-relaxed italic border-l-2 border-slate-200 pl-3">"<?php echo htmlspecialchars($inq['message']); ?>"</p>
                                        </div>

                                        <div class="flex sm:flex-col items-end gap-2 shrink-0 w-full md:w-auto border-t md:border-t-0 pt-3 md:pt-0">
                                            <span class="text-[9px] font-mono uppercase font-bold px-2 py-0.5 rounded shadow-inner <?php echo ($inq['status'] === 'resolved') ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'; ?>">
                                                Lead: <?php echo htmlspecialchars($inq['status']); ?>
                                            </span>
                                            <div class="flex gap-1.5 pt-1.5">
                                                <form action="" method="POST" class="inline">
                                                    <input type="hidden" name="crud_action" value="update_inquiry" />
                                                    <input type="hidden" name="inquiry_id" value="<?php echo htmlspecialchars($inq['id']); ?>" />
                                                    <input type="hidden" name="inquiry_status" value="contacted" />
                                                    <button type="submit" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 p-1 rounded font-mono text-[9px] font-bold uppercase cursor-pointer">Contacted</button>
                                                </form>
                                                <form action="" method="POST" class="inline">
                                                    <input type="hidden" name="crud_action" value="update_inquiry" />
                                                    <input type="hidden" name="inquiry_id" value="<?php echo htmlspecialchars($inq['id']); ?>" />
                                                    <input type="hidden" name="inquiry_status" value="resolved" />
                                                    <button type="submit" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 p-1 rounded font-mono text-[9px] font-bold uppercase cursor-pointer">Resolve</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Broker Publish Form: CREATE PROPERTY (Col 9-12) -->
                <aside class="lg:col-span-4 bg-white border border-slate-200/50 p-6 rounded-2.5xl shadow-sm space-y-6">
                    <div class="pb-3 border-b">
                        <h3 class="text-md font-bold font-display text-primary">Mount Fresh Real Estate</h3>
                        <p class="text-slate-400 text-[10px] font-medium leading-normal">Publish vetted properties directly into active MySQL indices</p>
                    </div>

                    <form action="" method="POST" class="space-y-4 text-xs font-medium text-left">
                        <input type="hidden" name="crud_action" value="create_property" />

                        <div class="space-y-1">
                            <label class="text-slate-600 block">Property Title / Name</label>
                            <input type="text" name="prop_title" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none text-xs" placeholder="Upper Manhattan Office Plaza" />
                        </div>

                        <div class="grid grid-cols-2 gap-3.5 text-xs">
                            <div class="space-y-1">
                                <label class="text-slate-600 block">Property Type</label>
                                <select name="prop_type" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none cursor-pointer">
                                    <option value="office">Office</option>
                                    <option value="warehouse" selected>Warehouse</option>
                                    <option value="industrial">Industrial</option>
                                    <option value="residential">Residential</option>
                                    <option value="retail">Retail Shop</option>
                                    <option value="land">Strategic Land</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-slate-600 block">Procurement Goal</label>
                                <select name="prop_purpose" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none cursor-pointer">
                                    <option value="sale" selected>Sale</option>
                                    <option value="rent">Rent</option>
                                    <option value="lease">Lease</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3.5 text-xs">
                            <div class="space-y-1">
                                <label class="text-slate-600 block">Asking Valuation ($)</label>
                                <input type="number" name="prop_price" required min="1" step="1000" class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none font-mono text-xs" placeholder="5000000" />
                            </div>
                            <div class="space-y-1">
                                <label class="text-slate-600 block">Total Area Size (sq ft)</label>
                                <input type="number" name="prop_area_size" required min="1" step="100" class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none font-mono text-xs" placeholder="12500" />
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3.5 text-xs">
                            <div class="space-y-1">
                                <label class="text-slate-600 block">Bathrooms</label>
                                <input type="number" name="prop_bathrooms" min="0" value="0" class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none text-xs" />
                            </div>
                            <div class="space-y-1">
                                <label class="text-slate-600 block">Bedrooms (Residential Only)</label>
                                <input type="number" name="prop_bedrooms" min="0" value="0" class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none text-xs" />
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-slate-600 block">Parking Layout Space</label>
                            <input type="text" name="prop_parking" class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none text-xs" placeholder="Gated Underground bays" />
                        </div>

                        <div class="space-y-1">
                            <label class="text-slate-600 block">Office / Property Address</label>
                            <input type="text" name="prop_address" required class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none text-xs" placeholder="500 Broadway Avenue" />
                        </div>

                        <div class="grid grid-cols-2 gap-3.5 text-xs">
                            <div class="space-y-1">
                                <label class="text-slate-600 block">City</label>
                                <input type="text" name="prop_city" required class="w-full bg-slate-50 border p-2.5 rounded-xl text-xs outline-none" placeholder="New York" />
                            </div>
                            <div class="space-y-1">
                                <label class="text-slate-600 block">State</label>
                                <input type="text" name="prop_state" required class="w-full bg-slate-50 border p-2.5 rounded-xl text-xs outline-none" placeholder="NY" />
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-slate-600 block">Primary Photo URL</label>
                            <input type="url" name="prop_images" class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none text-xs" placeholder="https://images.unsplash.com/photo-..." />
                        </div>

                        <div class="space-y-1">
                            <label class="text-slate-600 block">Amenities (comas separated)</label>
                            <input type="text" name="prop_amenities" class="w-full bg-slate-50 border p-2.5 rounded-xl outline-none text-xs" placeholder="High Elevation View,Fiber Optic Backbone,LEED Vetted" />
                        </div>

                        <div class="flex items-center gap-2.5 pt-1.5">
                            <input type="checkbox" name="prop_featured" value="1" id="featured_chk" class="w-4 h-4 text-secondary rounded cursor-pointer" />
                            <label for="featured_chk" class="text-slate-600 font-bold select-none cursor-pointer">Promote asset as Featured</label>
                        </div>

                        <button type="submit" class="w-full bg-secondary hover:bg-secondary/95 text-white py-3 rounded-xl transition text-[10px] font-mono font-bold uppercase tracking-wider cursor-pointer whitespace-nowrap">
                            Register Property Asset
                        </button>
                    </form>
                </aside>
            </div>
            
        <?php endif; ?>
    </div>
</div>

<?php 
include __DIR__ . '/footer.php';
?>
