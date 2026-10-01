<?php

$requestHost = strtolower(explode(":", $_SERVER["HTTP_HOST"] ?? "")[0]);
$isLocal = in_array($requestHost, ["localhost", "127.0.0.1", "::1"], true);

$host = getenv("DB_HOST") ?: ($isLocal ? "localhost" : "sql109.infinityfree.com");
$dbname = getenv("DB_NAME") ?: ($isLocal ? "student_task_manager" : "if0_43063438_studenttask");
$username = getenv("DB_USER") ?: ($isLocal ? "root" : "if0_43063438");
$password = getenv("DB_PASSWORD") ?: ($isLocal ? "" : "sazed1237");
$port = getenv("DB_PORT") ?: "3306";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    die("Database connection failed.");
}