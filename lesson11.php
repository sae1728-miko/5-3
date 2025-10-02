<?php
$data = [
    ['name' => '田中', 'age' => 25, 'gender' => '男'],
    ['name' => '鈴木', 'age' => 20, 'gender' => '男'],
    ['name' => '佐藤', 'age' => 23, 'gender' => '女'],
];

foreach ($date as $person) {
    echo "名前: " . $person['name'] . ", 年齢: " . $person['age'] . ", 性別: " . $person['gender'] . PHP_EOL;
}

echo PHP_EOL;

foreach ($data as $person) {
    if ($person['name'] === '鈴木') {
        echo $person['age'] . PHP_EOL;
    }
}
?>