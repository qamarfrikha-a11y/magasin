<?php

function get_orders_with_items($userId = null)
{
    $sql = 'SELECT orders.*, users.name AS customer_name, users.email,
                   order_items.product_id, order_items.quantity, order_items.unit_price,
                   products.name AS product_name
            FROM orders
            JOIN users ON users.id = orders.user_id
            LEFT JOIN order_items ON order_items.order_id = orders.id
            LEFT JOIN products ON products.id = order_items.product_id';
    $values = [];

    if ($userId !== null) {
        $sql .= ' WHERE orders.user_id = ?';
        $values[] = $userId;
    }

    $sql .= ' ORDER BY orders.created_at DESC, order_items.id';
    $statement = db()->prepare($sql);
    $statement->execute($values);
    $orders = [];

    foreach ($statement->fetchAll() as $row) {
        $orderId = (int) $row['id'];
        if (!isset($orders[$orderId])) {
            $orders[$orderId] = [
                'id' => $orderId,
                'user_id' => (int) $row['user_id'],
                'total' => $row['total'],
                'status' => $row['status'],
                'delivery_date' => $row['delivery_date'],
                'created_at' => $row['created_at'],
                'customer_name' => $row['customer_name'],
                'email' => $row['email'],
                'items' => [],
            ];
        }

        if ($row['product_id'] !== null) {
            $orders[$orderId]['items'][] = [
                'product_name' => $row['product_name'],
                'quantity' => (int) $row['quantity'],
                'unit_price' => $row['unit_price'],
            ];
        }
    }

    return array_values($orders);
}

function get_orders()
{
    return get_orders_with_items();
}

function get_user_orders($userId)
{
    return get_orders_with_items($userId);
}

function validate_pending_order($orderId, $deliveryDate)
{
    $statement = db()->prepare(
        'UPDATE orders SET status="validated", delivery_date=? WHERE id=? AND status="pending"'
    );
    $statement->execute([$deliveryDate, $orderId]);

    return $statement->rowCount() === 1;
}

function get_order_for_email($orderId)
{
    $statement = db()->prepare(
        'SELECT orders.id, orders.delivery_date, users.name, users.email
         FROM orders JOIN users ON users.id=orders.user_id WHERE orders.id=?'
    );
    $statement->execute([$orderId]);

    return $statement->fetch();
}

function transition_pending_order($orderId, $newStatus, $userId = null)
{
    if (!in_array($newStatus, ['rejected', 'cancelled'], true)) {
        throw new InvalidArgumentException('Unsupported order status transition.');
    }

    $connection = db();
    $connection->beginTransaction();

    try {
        $sql = 'SELECT id FROM orders WHERE id = ? AND status = "pending"';
        $values = [$orderId];

        if ($userId !== null) {
            $sql .= ' AND user_id = ?';
            $values[] = $userId;
        }

        $orderQuery = $connection->prepare($sql . ' FOR UPDATE');
        $orderQuery->execute($values);

        if (!$orderQuery->fetch()) {
            $connection->commit();
            return false;
        }

        $itemsQuery = $connection->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ?');
        $itemsQuery->execute([$orderId]);
        $restock = $connection->prepare('UPDATE products SET stock = stock + ? WHERE id = ?');

        foreach ($itemsQuery->fetchAll() as $item) {
            $restock->execute([(int) $item['quantity'], (int) $item['product_id']]);
        }

        $update = $connection->prepare('UPDATE orders SET status = ? WHERE id = ? AND status = "pending"');
        $update->execute([$newStatus, $orderId]);

        if ($update->rowCount() !== 1) {
            throw new RuntimeException('The order changed while it was being processed.');
        }

        $connection->commit();

        return true;
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }

        throw $error;
    }
}

function reject_pending_order($orderId)
{
    return transition_pending_order($orderId, 'rejected');
}

function cancel_customer_order($orderId, $userId)
{
    return transition_pending_order($orderId, 'cancelled', $userId);
}
