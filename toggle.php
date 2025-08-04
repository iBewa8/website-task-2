<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $index = intval($_POST['index']);
    $file = 'data.json';

    if (file_exists($file)) {
        $users = json_decode(file_get_contents($file), true);

        if (isset($users[$index])) {
            // عكس الحالة (0 → 1 أو 1 → 0)
            $users[$index]['status'] = $users[$index]['status'] == 0 ? 1 : 0;

            file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

            echo $users[$index]['status']; // نرجع الحالة الجديدة لعرضها في الصفحة
        }
    }
}