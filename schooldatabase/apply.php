<?php
require_once 'database/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    
    // Получение и очистка данных
    $child_name = htmlspecialchars(trim($_POST['child_name']));
    $parent_name = htmlspecialchars(trim($_POST['parent_name']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $email = htmlspecialchars(trim($_POST['email']));
    $age = intval($_POST['age']);
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Валидация
    $errors = [];
    
    if (empty($child_name)) {
        $errors[] = "Имя ребенка обязательно";
    }
    
    if (empty($parent_name)) {
        $errors[] = "Имя родителя обязательно";
    }
    
    if (empty($phone)) {
        $errors[] = "Телефон обязателен";
    }
    
    if (empty($age) || $age < 7 || $age > 18) {
        $errors[] = "Выберите корректный возраст";
    }
    
    // Если ошибок нет, сохраняем в БД
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO applications (child_name, parent_name, phone, email, age, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $child_name, $parent_name, $phone, $email, $age, $message);
        
        if ($stmt->execute()) {
            // Перенаправляем с сообщением об успехе
            header('Location: index.php?success=1');
            exit();
        } else {
            // Перенаправляем с сообщением об ошибке
            header('Location: index.php?error=1');
            exit();
        }
        
        $stmt->close();
    } else {
        // Если есть ошибки валидации
        session_start();
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header('Location: index.php');
        exit();
    }
    
    $conn->close();
} else {
    // Если прямой доступ к файлу
    header('Location: index.php');
    exit();
}
?>