<?php

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=solomono_test2;charset=utf8',
        'root',
        'rootroot',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->query('SELECT * FROM categories');
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (\Throwable $th) {
    var_dump($th);
}

$cat_sub_map = array();

foreach ($categories as $category) {
    $parent_id = (int)(isset($category['parent_id']) ? $category['parent_id'] : 0);
    $cat_sub_map[$parent_id][] = (int)$category['categories_id'];
}

function buildCatSubTree(array $map, int $parent_id): array
{
    $result = array();

    if (!isset($map[$parent_id])) {
        return $result;
    }

    foreach ($map[$parent_id] as $category_id) {
        if (isset($map[$category_id])) {
            // з підкатегоріями
            $result[$category_id] = buildCatSubTree($map, $category_id);
        } else {
            // без підкатегорій(просто ID)
            $result[$category_id] = $category_id;
        }
    }

    return $result;
}

$tree = buildCatSubTree($cat_sub_map, 0);

var_dump($tree);
