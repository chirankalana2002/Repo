<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'db.php';

if(isset($_POST['submit'])){
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    $cooking_time = trim($_POST['cooking_time'] ?? '');

    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image = basename($_FILES['image']['name']);
        $target = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $image;
        if(!move_uploaded_file($_FILES['image']['tmp_name'], $target)){
            echo "Image upload failed. Check file permissions and upload directory.";
        }
    }

    try {
        $stmt = $conn->prepare("INSERT INTO recipes (name, category, ingredients, instructions, cooking_time, image) VALUES (?, ?, ?, ?, ?, ?)");
        if($stmt->execute([$name, $category, $ingredients, $instructions, $cooking_time, $image])){
            echo "Recipe added successfully!";
        } else {
            echo "Error adding recipe.";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
}
?>