<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrdersExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Order::with('customer', 'orderItems', 'customer.subcategory')
                    ->get()
                    ->map(function($order) {
                        return [
                            'Order Number'   => $order->order_number,
                            'Customer Name'  => $order->customer->username ?? '-',
                            'subcategory'        => $order->customer->subcategory->name ?? '-',
                            'Phone'          => $order->shipping_phone,
                            'Address'        => 
                                ($order->shipping_address ?? '-') . ', ' . 
                                ($order->customer->district ?? '-') . ', ' . 
                                ($order->shipping_city ?? '-'),
                            'Status'         => $order->status,
                            'Payment Method' => $order->payment_method,
                            'Total Price'    => $order->total_price,
                            'Order Date'     => $order->ordered_at 
                                                ? $order->ordered_at->format('Y-m-d H:i') 
                                                : $order->created_at->format('Y-m-d H:i'),
                        ];
                    });
    }


    public function headings(): array
    {
        return [
            'Order Number',
            'Customer Name',
            'subcategory',
            'Phone',
            'Address',
            'Status',
            'Payment Method',
            'Total Price',
            'Order Date'
        ];
    }
}
