<?php
/*
 * tracking.php
 * US-04 Track Order Status: the tracking data of one order. The order page and the API
 * both use this function, so they always show the same thing.
 */

// $order is a row from Order::findForTable().
// $orderModel is not used yet: US-06 (Estimate Waiting Time) will need it to count
// the orders that are waiting in the kitchen.
function buildTrackingInfo(Order $orderModel, array $order): array
{
    $status = $order['status'];

    return [
        'id' => (int) $order['id'],
        'status' => $status,
        'status_label' => OrderStatus::label($status),
        'badge_class' => OrderStatus::badgeClass($status),
        'step_index' => OrderStatus::stepIndex($status),
        'is_finished' => OrderStatus::isFinished($status),
    ];
}
