<?php
// Test data without database for demonstration
function getTestCategories() {
    return [
        ['id' => 1, 'name' => 'Fiction', 'slug' => 'fiction'],
        ['id' => 2, 'name' => 'History', 'slug' => 'history'],
        ['id' => 3, 'name' => 'Science', 'slug' => 'science'],
        ['id' => 4, 'name' => 'Self-Help', 'slug' => 'self-help'],
        ['id' => 5, 'name' => 'Technology', 'slug' => 'technology']
    ];
}

function getTestBlogs() {
    return [
        [
            'id' => 1,
            'title' => 'Building Your Personal Library: A Complete Guide',
            'slug' => 'building-personal-library-complete-guide',
            'content' => '<h2>Introduction</h2><p>Building a personal library is more than just collecting books—it\'s about creating a curated space that reflects your interests, values, and intellectual journey...</p>',
            'excerpt' => 'Essential tips for curating a collection that reflects your personality and interests',
            'featured_image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'category_id' => 1,
            'category_name' => 'Fiction',
            'category_slug' => 'fiction',
            'tags' => 'library, books, reading, collection, personal development',
            'meta_title' => 'Building Your Personal Library: A Complete Guide',
            'meta_description' => 'Essential tips for curating a collection that reflects your personality',
            'is_featured' => true,
            'status' => 'published',
            'view_count' => 125,
            'created_at' => '2024-01-15 10:30:00',
            'updated_at' => '2024-01-15 10:30:00'
        ],
        [
            'id' => 2,
            'title' => 'The Evolution of Fantasy Literature',
            'slug' => 'evolution-fantasy-literature',
            'content' => '<h2>From Tolkien to Modern Fantasy</h2><p>Fantasy literature has undergone tremendous evolution since the publication of The Lord of the Rings...</p>',
            'excerpt' => 'Exploring how fantasy literature has transformed over the decades',
            'featured_image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'category_id' => 1,
            'category_name' => 'Fiction',
            'category_slug' => 'fiction',
            'tags' => 'fantasy, literature, evolution, tolkien, world-building',
            'meta_title' => 'The Evolution of Fantasy Literature',
            'meta_description' => 'Exploring how fantasy literature has transformed over decades',
            'is_featured' => false,
            'status' => 'published',
            'view_count' => 89,
            'created_at' => '2024-01-10 14:20:00',
            'updated_at' => '2024-01-10 14:20:00'
        ],
        [
            'id' => 3,
            'title' => 'Ancient Libraries: Guardians of Knowledge',
            'slug' => 'ancient-libraries-guardians-knowledge',
            'content' => '<h2>The Library of Alexandria</h2><p>Perhaps the most famous ancient library, Alexandria represented the pinnacle of scholarly achievement...</p>',
            'excerpt' => 'Discover the fascinating history of ancient libraries and their role',
            'featured_image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'category_id' => 2,
            'category_name' => 'History',
            'category_slug' => 'history',
            'tags' => 'history, libraries, ancient, knowledge, preservation',
            'meta_title' => 'Ancient Libraries: Guardians of Knowledge',
            'meta_description' => 'Discover the fascinating history of ancient libraries',
            'is_featured' => true,
            'status' => 'published',
            'view_count' => 156,
            'created_at' => '2024-01-05 09:15:00',
            'updated_at' => '2024-01-05 09:15:00'
        ]
    ];
}

function getTestRelatedBooks($blog_id) {
    $books = [
        1 => [
            ['id' => 1, 'title' => 'The Library Book', 'author' => 'Susan Orlean', 'purchase_link' => 'https://www.amazon.com/Library-Book-Susan-Orlean/dp/1476740186'],
            ['id' => 2, 'title' => 'The Name of the Rose', 'author' => 'Umberto Eco', 'purchase_link' => 'https://www.amazon.com/Name-Rose-Umberto-Eco/dp/0544176561']
        ],
        2 => [
            ['id' => 3, 'title' => 'The Lord of the Rings', 'author' => 'J.R.R. Tolkien', 'purchase_link' => 'https://www.amazon.com/Lord-Rings-J-R-R-Tolkien/dp/0544003411'],
            ['id' => 4, 'title' => 'The Name of the Wind', 'author' => 'Patrick Rothfuss', 'purchase_link' => 'https://www.amazon.com/Name-Wind-Patrick-Rothfuss/dp/0756404746']
        ],
        3 => [
            ['id' => 5, 'title' => 'The Library of Alexandria', 'author' => 'Roy MacLeod', 'purchase_link' => 'https://www.amazon.com/Library-Alexandria-Roy-MacLeod/dp/1860646549']
        ]
    ];
    
    return $books[$blog_id] ?? [];
}
?>