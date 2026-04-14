<?php

namespace App\Notifications;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReceipt extends Notification implements ShouldQueue
{
    use Queueable;

    protected $payment;
    protected $order;

    public function __construct(Payment $payment, Order $order)
    {
        $this->payment = $payment;
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('Payment Receipt - Order #' . $this->order->order_number)
            ->greeting('Dear ' . $notifiable->first_name . ' ' . $notifiable->last_name . ',')
            ->line('Thank you for your payment!')
            ->line('Payment Details:')
            ->line('**Order Number:** ' . $this->order->order_number)
            ->line('**Payment Number:** ' . $this->payment->payment_number)
            ->line('**Amount Paid:** KSh ' . number_format($this->payment->amount, 2))
            ->line('**Payment Method:** ' . strtoupper($this->payment->payment_method))
            ->line('**Payment Date:** ' . $this->payment->payment_date->format('M d, Y H:i:s'));

        if ($this->payment->mpesa_transaction_id) {
            $mail->line('**M-PESA Transaction ID:** ' . $this->payment->mpesa_transaction_id);
        }

        $remaining = $this->order->total_amount - $this->order->paid_amount;

        if ($remaining > 0) {
            $mail->line('**Remaining Balance:** KSh ' . number_format($remaining, 2));
        } else {
            $mail->line('**Status:** Fully Paid ✓');
        }

        return $mail
            ->action('View Order Details', url('/student/orders/' . $this->order->id))
            ->line('Thank you for shopping with FOCUS Kenya!');
    }

    public function toArray($notifiable)
    {
        return [
            'payment_id' => $this->payment->id,
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'payment_number' => $this->payment->payment_number,
            'amount' => $this->payment->amount,
            'payment_method' => $this->payment->payment_method,
            'status' => 'completed'
        ];
    }
}
