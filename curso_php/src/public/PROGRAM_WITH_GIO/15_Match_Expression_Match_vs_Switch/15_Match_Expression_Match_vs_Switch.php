<?php
$paymentStatus = false;

$paymentStatusDisplay = match($paymentStatus) {
    1 > 2 => 'Paid',
    2,3 => 'Payement Declined',
    0 => 'Pending Payment',
    default => 'Unknow Payment Status',
};

echo $paymentStatusDisplay;