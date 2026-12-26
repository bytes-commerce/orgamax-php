<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BytesCommerce\Orgamax\OrgaMaxClient;

$client = OrgaMaxClient::create(
    apiKey: getenv('ORGAMAX_API_KEY') ?: 'demo-key',
    apiSecret: getenv('ORGAMAX_API_SECRET') ?: 'demo-secret',
    ownershipId: getenv('ORGAMAX_OWNERSHIP_ID') ?: 'demo-ownership',
);

$customerId = 'c-existing-1001';
$articleId  = 'a-existing-42';

$order = $client->orders()->create([
    'order' => [
        'customerId' => $customerId,
        'orderDate'  => date('Y-m-d'),
        'positions'  => [[
            'articleId' => $articleId,
            'quantity'  => 2,
            'price'     => 199.00,
        ]],
    ],
]);

$orderId = $order->first()['id'];
echo "Order id={$orderId}\n";

$invoice = $client->orders()->createInvoice(
    orderId: $orderId,
    payload: [
        'invoiceDate' => date('Y-m-d'),
        'dueDate'     => date('Y-m-d', strtotime('+14 days')),
    ],
);

$invoiceId = $invoice->first()['id'];
echo "Invoice id={$invoiceId} drafted from order {$orderId}\n";

$client->invoices()->send($invoiceId, [
    'method' => 'email',
    'to'     => 'buchhaltung@acme.example',
]);
echo "Invoice sent\n";

$client->invoices()->lock($invoiceId);
echo "Invoice locked\n";

$pdf = $client->invoices()->downloadDocument($invoiceId);
$safeInvoiceId = preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $invoiceId) ?? 'invoice';
$filename = __DIR__ . "/invoice-{$safeInvoiceId}.pdf";
file_put_contents($filename, $pdf->toString());
echo "Invoice PDF saved to {$filename}\n";

$client->invoices()->addPayment($invoiceId, [
    'amount'      => 199.00,
    'paidAt'      => date('Y-m-d'),
    'paymentType' => 'bankTransfer',
]);
echo "Payment recorded\n";

$final = $client->invoices()->get($invoiceId);
echo "Final invoice state: " . json_encode($final->first(), JSON_PRETTY_PRINT) . "\n";
