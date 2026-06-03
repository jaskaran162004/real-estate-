<?php
// KolkataCommercials Database Seeding Script
// Populates mock data for users, admins, commercial properties, and images

require_once __DIR__ . '/../autoload.php';

use App\Db\Connection;
use App\Models\User;
use App\Models\Admin;
use App\Models\Property;

$db = Connection::getConnection();

echo "Starting Database Seeding...\n";

try {
    // 1. Seed User Lister Account
    $userEmail = 'lister@kolkatacommercials.com';
    $sql = "SELECT id FROM users WHERE email = :email";
    $stmt = $db->prepare($sql);
    $stmt->execute([':email' => $userEmail]);
    $userId = $stmt->fetchColumn();

    if (!$userId) {
        $userModel = new User($db);
        $userId = $userModel->create([
            'name' => 'Amit Chatterjee',
            'email' => $userEmail,
            'phone' => '9876543210',
            'password' => 'Lister@Kolkata2026'
        ]);
        // Set email verified and active directly for seeding
        $db->query("UPDATE users SET is_email_verified = 1, status = 'active' WHERE id = " . $userId);
        echo "Lister User created successfully (lister@kolkatacommercials.com / Lister@Kolkata2026)\n";
    } else {
        echo "Lister User already exists.\n";
    }

    // 2. Fetch default Admin
    $adminId = $db->query("SELECT id FROM admins LIMIT 1")->fetchColumn();

    // 3. Seed Properties
    $properties = [
        [
            'title' => 'Premium 7,000 Sq.Ft. Commercial Space / Warehouse in Rubi Anandopur',
            'description' => 'Highly functional 7,000 sq.ft. commercial space/industrial shed available for rent in Rubi Anandopur, South Kolkata. The facility features standard industrial ceiling height, robust reinforced concrete flooring, wide rolling shutters, 3-phase electricity connection, good ventilation, and a dedicated loading area.',
            'property_type' => 'Warehouse',
            'price' => 180000.00,
            'area' => 7000,
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'full_address' => 'Anandopur Road, near Ruby Crossing',
            'pincode' => '700107',
            'image' => 'uploads/properties/rubi_anandopur_1.jpg'
        ],
        [
            'title' => 'Mega 18,000 Sq.Ft. Commercial Warehouse / Shed on Boral Main Road',
            'description' => 'Spacious and heavy-duty 18,000 sq.ft. commercial warehouse/industrial shed located on Boral Main Road, South Kolkata. Features 26 ft high ceilings, durable concrete flooring, wide rolling shutters, 3-phase heavy industrial power connection, standard fire hydrants, and excellent accessibility for heavy vehicles.',
            'property_type' => 'Warehouse',
            'price' => 270000.00,
            'area' => 18000,
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'full_address' => 'Boral Main Road, Garia',
            'pincode' => '700154',
            'image' => 'uploads/properties/boral_mainroad_1.jpg'
        ],
        [
            'title' => 'Premium 2,500 Sq.Ft. Commercial Office Space in Ruby',
            'description' => 'Fully furnished 2,500 sq.ft. commercial office space in the highly sought-after business district of Ruby, South Kolkata. Features 30 workstations, 2 manager cabins, 1 conference room, reception lobby, pantry, and private washrooms. Centrally air-conditioned.',
            'property_type' => 'Office',
            'price' => 55000.00,
            'area' => 2500,
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'full_address' => 'EM Bypass, Ruby Crossing',
            'pincode' => '700107',
            'image' => 'uploads/properties/ruby_office_1.jpg'
        ],
        [
            'title' => '15 Katha Commercial Land Plot in Sector V, Salt Lake',
            'description' => 'Premium commercial land plot situated in the commercial heart of Salt Lake Sector V. Ideal for building IT parks, corporate offices, or multi-storey retail hubs. 100 ft wide road frontage, ready for immediate construction.',
            'property_type' => 'Commercial Land',
            'price' => 65000000.00,
            'area' => 10800,
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'full_address' => 'Block GP, Sector V, Salt Lake City',
            'pincode' => '700091',
            'image' => 'uploads/properties/saltlake_plot_1.jpg'
        ],
        [
            'title' => '5,000 Sq.Ft. Corporate Office Space in New Town Sector III',
            'description' => 'Plug-and-play corporate office space in New Town with 60 workstations, 3 manager cabins, a conference room, server room, and cafeteria. 100% power backup and centrally air-conditioned.',
            'property_type' => 'Office',
            'price' => 250000.00,
            'area' => 5000,
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'full_address' => 'Action Area III, New Town',
            'pincode' => '700160',
            'image' => 'uploads/properties/newtown_office_1.jpg'
        ]
    ];

    $propModel = new Property($db);

    foreach ($properties as $prop) {
        // Check duplicate
        $sql = "SELECT id FROM properties WHERE title = :title";
        $stmt = $db->prepare($sql);
        $stmt->execute([':title' => $prop['title']]);
        $existingId = $stmt->fetchColumn();

        if (!$existingId) {
            $propData = [
                'title' => $prop['title'],
                'description' => $prop['description'],
                'property_type' => $prop['property_type'],
                'price' => $prop['price'],
                'area' => $prop['area'],
                'city' => $prop['city'],
                'state' => $prop['state'],
                'full_address' => $prop['full_address'],
                'pincode' => $prop['pincode'],
                'created_by' => $userId
            ];

            $propertyId = $propModel->create($propData);

            // Insert mock image path
            $propModel->addImage($propertyId, $prop['image'], true);

            // Auto-Approve mock properties for instant search usability
            $propModel->updateApprovalStatus($propertyId, 'approved', $adminId);

            echo "Seeded Property: '{$prop['title']}' (Approved)\n";
        } else {
            echo "Property '{$prop['title']}' already exists.\n";
        }
    }

    echo "Database Seeding Completed Successfully!\n";

} catch (\Exception $e) {
    echo "Seeding Failed: " . $e->getMessage() . "\n";
}
