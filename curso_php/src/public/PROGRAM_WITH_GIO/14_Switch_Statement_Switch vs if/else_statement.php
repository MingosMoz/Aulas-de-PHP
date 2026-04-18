<?php 

$paymentStatus = 'paid';

switch($paymentStatus) {
    case 'paid':
        echo 'Paide';
        break;

    case 'declined':
        echo 'Payment Declined';
        break;
        
    case 'pending':
        echo 'Pending Payment';
        break;
        
    default:
    echo 'Unknow Payment Status';    

}


?>