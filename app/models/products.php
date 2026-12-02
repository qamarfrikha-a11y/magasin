<?php

function get_categories()
{
    return db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
}

function get_category($id)
{
    $statement = db()->prepare('SELECT * FROM categories WHERE id = ?');
    $statement->execute([$id]);

    return $statement->fetch();
}

function get_products($filters = [])
{
    $sql = 'SELECT products.*, categories.name AS category_name,
                   ROUND(products.price * (100 - products.promotion_percentage) / 100, 3) AS sale_price
            FROM products
            JOIN categories ON categories.id = products.category_id
            WHERE 1 = 1';
    $values = [];

    if (!empty($filters['search'])) {
        $sql .= ' AND (products.name LIKE ? OR products.reference LIKE ? OR products.description LIKE ?)';
        $search = '%' . $filters['search'] . '%';
        $values[] = $search;
        $values[] = $search;
        $values[] = $search;
    }

    if (!empty($filters['category_id'])) {
        $sql .= ' AND products.category_id = ?';
        $values[] = $filters['category_id'];
    }

    if (!empty($filters['promotion'])) {
        $sql .= ' AND products.promotion_percentage > 0';
    }

    if (empty($filters['include_unavailable'])) {
        $sql .= ' AND products.is_available = 1';
    }

    $sql .= ' ORDER BY products.created_at DESC';
    $statement = db()->prepare($sql);
    $statement->execute($values);

    return $statement->fetchAll();
}

function get_product($id)
{
    $statement = db()->prepare(
        'SELECT products.*, categories.name AS category_name,
                ROUND(products.price * (100 - products.promotion_percentage) / 100, 3) AS sale_price
         FROM products
         JOIN categories ON categories.id = products.category_id
         WHERE products.id = ?'
    );
    $statement->execute([$id]);

    return $statement->fetch();
}

function get_products_by_ids($ids)
{
    if (!$ids) {
        return [];
    }

    $productIds = [];
    foreach ($ids as $id) {
        $id = (int) $id;
        if ($id > 0 && !in_array($id, $productIds, true)) {
            $productIds[] = $id;
        }
    }

    if (!$productIds) {
        return [];
    }

    $placeholders = '';
    foreach ($productIds as $id) {
        if ($placeholders !== '') {
            $placeholders .= ',';
        }
        $placeholders .= '?';
    }

    $statement = db()->prepare(
        "SELECT products.*, ROUND(products.price * (100 - products.promotion_percentage) / 100, 3) AS sale_price
         FROM products WHERE products.id IN ($placeholders)"
    );
    $statement->execute($productIds);

    return $statement->fetchAll();
}
