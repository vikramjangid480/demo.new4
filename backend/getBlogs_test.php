<?php
require_once 'config.php';
require_once 'test_data.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            getBlogById($_GET['id']);
        } elseif (isset($_GET['slug'])) {
            getBlogBySlug($_GET['slug']);
        } else {
            getAllBlogs();
        }
        break;
    
    default:
        sendResponse(['error' => 'Method not allowed'], 405);
}

function getAllBlogs() {
    // Get query parameters
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;
    $status = isset($_GET['status']) ? sanitizeInput($_GET['status']) : null;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

    $blogs = getTestBlogs();
    
    // Filter by search
    if ($search) {
        $blogs = array_filter($blogs, function($blog) use ($search) {
            return stripos($blog['title'], $search) !== false || 
                   stripos($blog['content'], $search) !== false ||
                   stripos($blog['tags'], $search) !== false;
        });
    }
    
    // Filter by status (for admin)
    if ($status && $status !== 'all') {
        $blogs = array_filter($blogs, function($blog) use ($status) {
            return $blog['status'] === $status;
        });
    }
    
    $total = count($blogs);
    
    // Pagination
    $offset = ($page - 1) * $limit;
    $blogs = array_slice($blogs, $offset, $limit);
    
    // Add related books for each blog
    foreach ($blogs as &$blog) {
        $blog['related_books'] = getTestRelatedBooks($blog['id']);
    }
    
    $response = [
        'blogs' => array_values($blogs),
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($total / $limit)
    ];
    
    sendResponse($response);
}

function getBlogById($id) {
    $blogs = getTestBlogs();
    $blog = null;
    
    foreach ($blogs as $b) {
        if ($b['id'] == $id) {
            $blog = $b;
            break;
        }
    }
    
    if (!$blog) {
        sendResponse(['error' => 'Blog not found'], 404);
    }
    
    $blog['related_books'] = getTestRelatedBooks($blog['id']);
    sendResponse(['blog' => $blog]);
}

function getBlogBySlug($slug) {
    $blogs = getTestBlogs();
    $blog = null;
    
    foreach ($blogs as $b) {
        if ($b['slug'] === $slug) {
            $blog = $b;
            break;
        }
    }
    
    if (!$blog) {
        sendResponse(['error' => 'Blog not found'], 404);
    }
    
    $blog['related_books'] = getTestRelatedBooks($blog['id']);
    sendResponse(['blog' => $blog]);
}
?>