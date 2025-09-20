<?php
require_once 'config.php';
require_once 'test_data.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'POST':
        addBlog();
        break;
    
    case 'PUT':
        updateBlog();
        break;
    
    case 'DELETE':
        if (isset($_GET['id'])) {
            deleteBlog($_GET['id']);
        } else {
            sendResponse(['error' => 'Blog ID required for deletion'], 400);
        }
        break;
    
    default:
        sendResponse(['error' => 'Method not allowed'], 405);
}

function addBlog() {
    try {
        // Get form data
        $title = isset($_POST['title']) ? sanitizeInput($_POST['title']) : null;
        $content = isset($_POST['content']) ? $_POST['content'] : null;
        $excerpt = isset($_POST['excerpt']) ? sanitizeInput($_POST['excerpt']) : null;
        $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $tags = isset($_POST['tags']) ? sanitizeInput($_POST['tags']) : '';
        $meta_title = isset($_POST['meta_title']) ? sanitizeInput($_POST['meta_title']) : $title;
        $meta_description = isset($_POST['meta_description']) ? sanitizeInput($_POST['meta_description']) : $excerpt;
        $is_featured = isset($_POST['is_featured']) ? (bool)$_POST['is_featured'] : false;
        $status = isset($_POST['status']) ? sanitizeInput($_POST['status']) : 'draft';
        
        // Validation
        if (!$title || !$content || !$category_id) {
            sendResponse(['error' => 'Title, content, and category are required'], 400);
        }
        
        // Generate slug
        $slug = generateSlug($title);
        
        // Handle file upload
        $featured_image = null;
        if (isset($_FILES['featured_image'])) {
            $featured_image = uploadFile($_FILES['featured_image']);
            if (!$featured_image && $_FILES['featured_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                sendResponse(['error' => 'Failed to upload featured image'], 400);
            }
        }
        
        // Generate excerpt if not provided
        if (!$excerpt && $content) {
            $excerpt = substr(strip_tags($content), 0, 200) . '...';
        }
        
        // Simulate blog creation (in real app, this would save to database)
        $blog_id = rand(1000, 9999); // Generate random ID for demo
        
        sendResponse(['message' => 'Blog created successfully', 'blog_id' => $blog_id, 'slug' => $slug], 201);
        
    } catch (Exception $e) {
        sendResponse(['error' => 'Failed to create blog: ' . $e->getMessage()], 500);
    }
}

function updateBlog() {
    try {
        // Get JSON data for PUT request
        $input = json_decode(file_get_contents('php://input'), true);
        
        $id = isset($input['id']) ? (int)$input['id'] : null;
        $title = isset($input['title']) ? sanitizeInput($input['title']) : null;
        $content = isset($input['content']) ? $input['content'] : null;
        
        if (!$id || !$title || !$content) {
            sendResponse(['error' => 'ID, title, and content are required'], 400);
        }
        
        // Simulate blog update
        sendResponse(['message' => 'Blog updated successfully']);
        
    } catch (Exception $e) {
        sendResponse(['error' => 'Failed to update blog: ' . $e->getMessage()], 500);
    }
}

function deleteBlog($id) {
    try {
        // Simulate blog deletion
        sendResponse(['message' => 'Blog deleted successfully']);
        
    } catch (Exception $e) {
        sendResponse(['error' => 'Failed to delete blog: ' . $e->getMessage()], 500);
    }
}
?>