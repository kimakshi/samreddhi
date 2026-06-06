<?php
/**
 * Samreddhi Properties - Database Connection Wrapper
 * Uses PDO MySQL with a high-resiliency SQLite or JSON file fallback 
 * if database credentials are not yet initialized in the local env.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'samreddhin_properties_db');
define('DB_USER', 'root');
define('DB_PASS', '');

class Database {
    private static $connection = null;
    private static $isFallback = false;
    private static $fallbackPath = null;

    public static function connect() {
        if (self::$connection !== null) {
            return self::$connection;
        }

        self::$fallbackPath = __DIR__ . '/data/marketplace_db.json';

        try {
            // Attempt standard PDO connection to MySQL
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            self::$isFallback = false;
        } catch (PDOException $e) {
            // Fall back gracefully to JSON file database to ensure the app is always functional!
            self::$isFallback = true;
            self::initJsonFallback();
        }

        return self::$connection;
    }

    private static function initJsonFallback() {
        if (!file_exists(dirname(self::$fallbackPath))) {
            @mkdir(dirname(self::$fallbackPath), 0777, true);
        }

        if (!file_exists(self::$fallbackPath)) {
            // Seed content matching SQL records
            $seedData = [
                'users' => [
                    [
                        'id' => 'user-client',
                        'name' => 'Alex Martinez',
                        'email' => 'user@preview.com',
                        'role' => 'user',
                        'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=200',
                        'is_suspended' => 0,
                        'verified' => 1
                    ],
                    [
                        'id' => 'user-admin',
                        'name' => 'Robert Vance',
                        'email' => 'admin@preview.com',
                        'role' => 'admin',
                        'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=200',
                        'is_suspended' => 0,
                        'verified' => 1
                    ]
                ],
                'properties' => [
                    [
                        'id' => 'prop-1',
                        'title' => 'The Vertex Corporate Headquarters',
                        'slug' => 'the-vertex-corporate-headquarters',
                        'description' => 'A striking premium architectural marvel situated in the heart of the financial district. Featuring high-efficiency double-glazed low-E facades, soaring triple-height glass atriums, smart security entry automation, and world-class column-free architectural layouts ideal for corporate zoning.',
                        'property_type' => 'office',
                        'purpose' => 'sale',
                        'price' => 48500000.00,
                        'address' => '77 Wall Street',
                        'city' => 'New York',
                        'state' => 'NY',
                        'country' => 'USA',
                        'area_size' => 154000,
                        'bedrooms' => 0,
                        'bathrooms' => 24,
                        'parking' => '300 Underground Intelligent Parking Bays',
                        'amenities' => '24/7 Concierge,LEED Gold Certified,Atrium Skylight,Helipad Access,Executive Suites,Fiber Optic Backbone,High-Speed Elevators,Rooftop Observatory',
                        'images' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=800,https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=800,https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&q=80&w=800',
                        'agent_id' => 'agent-admin',
                        'agent_name' => 'Samreddhin Office Admin',
                        'agent_email' => 'admin@samreddhin.com',
                        'agent_phone' => '+1 (800) 555-SAMR',
                        'agent_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=200',
                        'featured' => 1,
                        'availability_status' => 'available'
                    ],
                    [
                        'id' => 'prop-2',
                        'title' => 'Metro Hub Smart Distribution Center',
                        'slug' => 'metro-hub-smart-distribution-center',
                        'description' => 'A modern state-of-the-art clear-span warehouse and logistics center. Features include active cross-docking infrastructure, 36-foot clean clearance heights, durable laser-leveled high-capacity concrete overlays, and direct express highway transit accessibility.',
                        'property_type' => 'warehouse',
                        'purpose' => 'lease',
                        'price' => 36000.00,
                        'address' => '400 Logistics Blvd',
                        'city' => 'Chicago',
                        'state' => 'IL',
                        'country' => 'USA',
                        'area_size' => 85000,
                        'bedrooms' => 0,
                        'bathrooms' => 8,
                        'parking' => '45 Freight Trailer Docking Bays',
                        'amenities' => 'Cross-Docking,ESFR Sprinkler System,Seismic Reinforcement,36ft High Clearance,Super-Load Floors,Thermal Automated Curtains,CCTV Enclosure',
                        'images' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80&w=800,https://images.unsplash.com/photo-1620714223084-8dfbac6eddec?auto=format&fit=crop&q=80&w=800',
                        'agent_id' => 'agent-admin',
                        'agent_name' => 'Samreddhin Office Admin',
                        'agent_email' => 'admin@samreddhin.com',
                        'agent_phone' => '+1 (800) 555-SAMR',
                        'agent_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=200',
                        'featured' => 1,
                        'availability_status' => 'available'
                    ],
                    [
                        'id' => 'prop-3',
                        'title' => 'Bel Air Glass Pavilion Estate',
                        'slug' => 'bel-air-glass-pavilion-estate',
                        'description' => 'A breath-taking, masterfully conceptualized luxury residential villa. Nestled in a private hill ridge overlooking Bel Air, it features massive infinity negative-edge swimming pools, complete floor-to-ceiling retractable structural glass bounds, premium Calcutta marble counters, and fully automated custom home cinema frameworks.',
                        'property_type' => 'residential',
                        'purpose' => 'sale',
                        'price' => 18950000.00,
                        'address' => '1440 Stradella Road',
                        'city' => 'Los Angeles',
                        'state' => 'CA',
                        'country' => 'USA',
                        'area_size' => 14500,
                        'bedrooms' => 6,
                        'bathrooms' => 8,
                        'parking' => '10 Car Under-Ground Gallery Garage',
                        'amenities' => 'Infinity Heated Pool,Wine Showcase Cellar,Biometric Safe Room,Professional Chef Kitchen,Outdoor Fire Pit,Smart Home Controls,Automated Curtains,Panoramic Deck',
                        'images' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&q=80&w=800,https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800,https://images.unsplash.com/photo-1613977257363-707ba9348227?auto=format&fit=crop&q=80&w=800',
                        'agent_id' => 'agent-admin',
                        'agent_name' => 'Samreddhin Office Admin',
                        'agent_email' => 'admin@samreddhin.com',
                        'agent_phone' => '+1 (800) 555-SAMR',
                        'agent_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=200',
                        'featured' => 1,
                        'availability_status' => 'available'
                    ]
                ],
                'inquiries' => [],
                'visits' => []
            ];
            file_put_contents(self::$fallbackPath, json_encode($seedData, JSON_PRETTY_PRINT));
        }
    }

    public static function isFallback() {
        return self::$isFallback;
    }

    // --- High-Performance CRUD helpers that work uniformly on MySQL or local JSON storage ---
    
    public static function getProperties($filters = []) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $sql = "SELECT * FROM properties WHERE 1=1";
            $params = [];

            if (!empty($filters['type']) && $filters['type'] !== 'all') {
                $sql .= " AND property_type = ?";
                $params[] = $filters['type'];
            }
            if (!empty($filters['purpose']) && $filters['purpose'] !== 'all') {
                $sql .= " AND purpose = ?";
                $params[] = $filters['purpose'];
            }
            if (!empty($filters['city']) && $filters['city'] !== 'all') {
                $sql .= " AND LOWER(city) = ?";
                $params[] = strtolower($filters['city']);
            }
            if (!empty($filters['priceMax'])) {
                $sql .= " AND price <= ?";
                $params[] = floatval($filters['priceMax']);
            }
            if (!empty($filters['areaMin'])) {
                $sql .= " AND area_size >= ?";
                $params[] = intval($filters['areaMin']);
            }
            if (!empty($filters['bedrooms'])) {
                $sql .= " AND bedrooms >= ?";
                $params[] = intval($filters['bedrooms']);
            }
            if (!empty($filters['bathrooms'])) {
                $sql .= " AND bathrooms >= ?";
                $params[] = intval($filters['bathrooms']);
            }
            if (!empty($filters['search'])) {
                $sql .= " AND (title LIKE ? OR description LIKE ? OR address LIKE ?)";
                $searchVal = "%" . $filters['search'] . "%";
                $params[] = $searchVal;
                $params[] = $searchVal;
                $params[] = $searchVal;
            }

            if (!empty($filters['sort'])) {
                if ($filters['sort'] == 'price-asc') $sql .= " ORDER BY price ASC";
                elseif ($filters['sort'] == 'price-desc') $sql .= " ORDER BY price DESC";
                elseif ($filters['sort'] == 'area-desc') $sql .= " ORDER BY area_size DESC";
                else $sql .= " ORDER BY created_at DESC";
            } else {
                $sql .= " ORDER BY created_at DESC";
            }

            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } else {
            // Read from dynamic JSON
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $list = $data['properties'];

            if (!empty($filters['type']) && $filters['type'] !== 'all') {
                $list = array_filter($list, fn($p) => $p['property_type'] == $filters['type']);
            }
            if (!empty($filters['purpose']) && $filters['purpose'] !== 'all') {
                $list = array_filter($list, fn($p) => $p['purpose'] == $filters['purpose']);
            }
            if (!empty($filters['city']) && $filters['city'] !== 'all') {
                $list = array_filter($list, fn($p) => strtolower($p['city']) == strtolower($filters['city']));
            }
            if (!empty($filters['priceMax'])) {
                $list = array_filter($list, fn($p) => $p['price'] <= floatval($filters['priceMax']));
            }
            if (!empty($filters['areaMin'])) {
                $list = array_filter($list, fn($p) => $p['area_size'] >= intval($filters['areaMin']));
            }
            if (!empty($filters['bedrooms'])) {
                $list = array_filter($list, fn($p) => $p['bedrooms'] >= intval($filters['bedrooms']));
            }
            if (!empty($filters['bathrooms'])) {
                $list = array_filter($list, fn($p) => $p['bathrooms'] >= intval($filters['bathrooms']));
            }
            if (!empty($filters['search'])) {
                $q = strtolower($filters['search']);
                $list = array_filter($list, fn($p) => 
                    strpos(strtolower($p['title']), $q) !== false || 
                    strpos(strtolower($p['description']), $q) !== false || 
                    strpos(strtolower($p['address']), $q) !== false
                );
            }

            // Sorters
            if (!empty($filters['sort'])) {
                if ($filters['sort'] == 'price-asc') {
                    usort($list, fn($a, $b) => $a['price'] <=> $b['price']);
                } elseif ($filters['sort'] == 'price-desc') {
                    usort($list, fn($a, $b) => $b['price'] <=> $a['price']);
                } elseif ($filters['sort'] == 'area-desc') {
                    usort($list, fn($a, $b) => $b['area_size'] <=> $a['area_size']);
                }
            }

            return array_values($list);
        }
    }

    public static function getPropertyBySlugOrId($slugOrId) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("SELECT * FROM properties WHERE id = ? OR slug = ? LIMIT 1");
            $stmt->execute([$slugOrId, $slugOrId]);
            return $stmt->fetch() ?: null;
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            foreach ($data['properties'] as $p) {
                if ($p['id'] == $slugOrId || $p['slug'] == $slugOrId) {
                    return $p;
                }
            }
            return null;
        }
    }

    public static function insertProperty($property) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $sql = "INSERT INTO properties (id, title, slug, description, property_type, purpose, price, address, city, state, area_size, bedrooms, bathrooms, parking, amenities, images, agent_id, agent_name, agent_email, agent_phone, agent_avatar, featured, availability_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $property['id'], $property['title'], $property['slug'], $property['description'],
                $property['property_type'], $property['purpose'], $property['price'], $property['address'],
                $property['city'], $property['state'], $property['area_size'], $property['bedrooms'],
                $property['bathrooms'], $property['parking'], $property['amenities'], $property['images'],
                $property['agent_id'], $property['agent_name'], $property['agent_email'], $property['agent_phone'],
                $property['agent_avatar'], $property['featured'], $property['availability_status']
            ]);
            return true;
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $data['properties'][] = $property;
            file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        }
    }

    public static function updateProperty($id, $updates) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $setFields = [];
            $params = [];
            foreach ($updates as $key => $val) {
                $setFields[] = "$key = ?";
                $params[] = $val;
            }
            $params[] = $id;
            $sql = "UPDATE properties SET " . implode(", ", $setFields) . " WHERE id = ?";
            $stmt = $conn->prepare($sql);
            return $stmt->execute($params);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            foreach ($data['properties'] as $idx => $p) {
                if ($p['id'] == $id) {
                    $data['properties'][$idx] = array_merge($p, $updates);
                    file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
                    return true;
                }
            }
            return false;
        }
    }

    public static function deleteProperty($id) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("DELETE FROM properties WHERE id = ?");
            return $stmt->execute([$id]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $before = count($data['properties']);
            $data['properties'] = array_filter($data['properties'], fn($p) => $p['id'] != $id);
            if (count($data['properties']) !== $before) {
                file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
                return true;
            }
            return false;
        }
    }

    public static function insertInquiry($inquiry) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("INSERT INTO inquiries (id, property_id, property_title, property_reference, name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([
                $inquiry['id'], $inquiry['property_id'], $inquiry['property_title'], $inquiry['property_reference'],
                $inquiry['name'], $inquiry['email'], $inquiry['phone'], $inquiry['message'], $inquiry['status']
            ]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $data['inquiries'][] = $inquiry;
            file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        }
    }

    public static function getInquiries() {
        if (!self::isFallback()) {
            $conn = self::connect();
            return $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC")->fetchAll();
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            return array_reverse($data['inquiries']);
        }
    }

    public static function updateInquiryStatus($id, $status) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("UPDATE inquiries SET status = ? WHERE id = ?");
            return $stmt->execute([$status, $id]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            foreach ($data['inquiries'] as &$inq) {
                if ($inq['id'] == $id) {
                    $inq['status'] = $status;
                    file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
                    return true;
                }
            }
            return false;
        }
    }

    public static function deleteInquiry($id) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("DELETE FROM inquiries WHERE id = ?");
            return $stmt->execute([$id]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $data['inquiries'] = array_filter($data['inquiries'], fn($i) => $i['id'] != $id);
            file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        }
    }

    public static function insertVisit($visit) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("INSERT INTO visits (id, property_id, property_title, user_id, name, email, phone, date, time, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([
                $visit['id'], $visit['property_id'], $visit['property_title'], $visit['user_id'],
                $visit['name'], $visit['email'], $visit['phone'], $visit['date'], $visit['time'], $visit['status']
            ]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $data['visits'][] = $visit;
            file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        }
    }

    public static function getVisits() {
        if (!self::isFallback()) {
            $conn = self::connect();
            return $conn->query("SELECT * FROM visits ORDER BY created_at DESC")->fetchAll();
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            return array_reverse($data['visits']);
        }
    }

    public static function updateVisitStatus($id, $status) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("UPDATE visits SET status = ? WHERE id = ?");
            return $stmt->execute([$status, $id]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            foreach ($data['visits'] as &$v) {
                if ($v['id'] == $id) {
                    $v['status'] = $status;
                    file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
                    return true;
                }
            }
            return false;
        }
    }

    public static function deleteVisit($id) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("DELETE FROM visits WHERE id = ?");
            return $stmt->execute([$id]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $data['visits'] = array_filter($data['visits'], fn($v) => $v['id'] != $id);
            file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        }
    }

    public static function getUsers() {
        if (!self::isFallback()) {
            $conn = self::connect();
            return $conn->query("SELECT * FROM users ORDER BY created_at ASC")->fetchAll();
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            return $data['users'];
        }
    }

    public static function insertUser($user) {
        if (!self::isFallback()) {
            $conn = self::connect();
            $stmt = $conn->prepare("INSERT INTO users (id, name, email, role, avatar, is_suspended, verified) VALUES (?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([
                $user['id'], $user['name'], $user['email'], $user['role'], $user['avatar'],
                $user['is_suspended'], $user['verified']
            ]);
        } else {
            $data = json_decode(file_get_contents(self::$fallbackPath), true);
            $data['users'][] = $user;
            file_put_contents(self::$fallbackPath, json_encode($data, JSON_PRETTY_PRINT));
            return true;
        }
    }
}
Database::connect(); // Pre-initialize
