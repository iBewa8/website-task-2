<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);

    if (!empty($name) && $age > 0) {
        $file = 'data.json';
        $users = [];

        if (file_exists($file)) {
            $json = file_get_contents($file);
            $users = json_decode($json, true);
        }

        $newUser = [
            'name' => $name,
            'age' => $age,
            'status' => 0
        ];

        $users[] = $newUser;
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
    }
}

header("Location: index.php");
exit;