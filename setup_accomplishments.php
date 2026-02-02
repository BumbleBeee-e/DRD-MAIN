<?php
echo "<h2>Setting up Accomplishments Table...</h2>";

try {
    // Use the correct database name: drd_website
    $pdo = new PDO('mysql:host=localhost;dbname=drd_website', 'root', 'tau-drd');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Database connected successfully!<br>";
    
    // Create table
    $sql = "CREATE TABLE IF NOT EXISTS accomplishments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        category VARCHAR(100) NOT NULL,
        date DATE NOT NULL,
        impact VARCHAR(255) NOT NULL,
        image_url VARCHAR(500),
        tags TEXT,
        featured TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "✅ Table created successfully!<br>";
    
    // Check if data exists
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM accomplishments");
    $count = $stmt->fetch()['count'];
    
    if ($count == 0) {
        // Insert sample data
        $sample_data = [
            [
                'title' => 'Sustainable Agriculture Innovation Award 2024',
                'description' => 'Received national recognition for developing drought-resistant rice varieties that increased yield by 40% in water-scarce regions through innovative breeding techniques.',
                'category' => 'Research Excellence',
                'date' => '2024-03-15',
                'impact' => '10,000+ farmers benefited',
                'image_url' => 'uploads/COMPONENTS/ag.bio..jpg',
                'tags' => 'Agriculture, Innovation, Sustainability',
                'featured' => 1
            ],
            [
                'title' => 'Technology Transfer Excellence',
                'description' => 'Successfully commercialized 3 agricultural technologies through partnership with private sector, generating ₱5M in revenue and creating sustainable market pathways.',
                'category' => 'Technology Transfer',
                'date' => '2024-02-20',
                'impact' => '₱5M revenue generated',
                'image_url' => 'uploads/COMPONENTS/RND.jpg',
                'tags' => 'Technology, Commercialization, Partnership',
                'featured' => 1
            ],
            [
                'title' => 'Community Extension Program Impact',
                'description' => 'Reached 5,000+ farmers through training programs on modern farming techniques and sustainable practices across 15 provinces.',
                'category' => 'Extension Services',
                'date' => '2024-01-10',
                'impact' => '5,000+ farmers trained',
                'image_url' => 'uploads/WEB-BG/BG4.jpg',
                'tags' => 'Extension, Training, Community',
                'featured' => 0
            ],
            [
                'title' => 'International Research Collaboration',
                'description' => 'Established partnership with 5 international universities for joint research on climate-smart agriculture and food security initiatives.',
                'category' => 'International Collaboration',
                'date' => '2023-12-05',
                'impact' => '5 university partnerships',
                'image_url' => 'uploads/WEB-BG/AB1.jpg',
                'tags' => 'International, Research, Collaboration',
                'featured' => 1
            ],
            [
                'title' => 'Student Research Excellence',
                'description' => '15 student research projects won national awards in agricultural innovation competitions, showcasing next-generation talent.',
                'category' => 'Student Achievement',
                'date' => '2023-11-15',
                'impact' => '15 national awards',
                'image_url' => 'uploads/COMPONENTS/ag.bio..jpg',
                'tags' => 'Students, Research, Awards',
                'featured' => 0
            ],
            [
                'title' => 'Sustainable Development Goals Recognition',
                'description' => 'DRD programs aligned with UN SDGs received recognition from national government for environmental impact and social responsibility.',
                'category' => 'SDG Alignment',
                'date' => '2023-10-20',
                'impact' => '8 SDGs addressed',
                'image_url' => 'uploads/COMPONENTS/RND.jpg',
                'tags' => 'SDG, Sustainability, Environment',
                'featured' => 1
            ]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO accomplishments (title, description, category, date, impact, image_url, tags, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        foreach ($sample_data as $data) {
            $stmt->execute([
                $data['title'],
                $data['description'],
                $data['category'],
                $data['date'],
                $data['impact'],
                $data['image_url'],
                $data['tags'],
                $data['featured']
            ]);
        }
        
        echo "✅ Sample data inserted successfully!<br>";
        echo "📊 Added " . count($sample_data) . " sample accomplishments<br>";
    } else {
        echo "ℹ️ Table already has $count records<br>";
    }
    
    // Verify data
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM accomplishments");
    $final_count = $stmt->fetch()['count'];
    
    echo "<h3>✅ Setup Complete!</h3>";
    echo "<p><strong>Total Accomplishments:</strong> $final_count</p>";
    echo "<p><a href='admin/accomplishments.php'>👉 Go to Admin Accomplishments Page</a></p>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
