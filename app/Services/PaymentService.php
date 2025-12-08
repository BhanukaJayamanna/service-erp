<?php

namespace App\Services;

use App\Models\PosSale;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;
use Exception;

class PaymentService
{
    protected $allowedMethods = ['cash', 'card', 'mobile_money', 'bank_transfer', 'mixed'];

    /**
     * Process payment for a POS sale.
     */
    public function processPayment(PosSale $sale, array $paymentData): array
    {
        try {
            $paymentMethod = $paymentData['payment_method'];
            
            if (!in_array($paymentMethod, $this->allowedMethods)) {
                throw new Exception('Invalid payment method');
            }

            switch ($paymentMethod) {
                case 'cash':
                    return $this->processCashPayment($sale, $paymentData);
                case 'card':
                    return $this->processCardPayment($sale, $paymentData);
                case 'mobile_money':
                    return $this->processMobileMoneyPayment($sale, $paymentData);
                case 'bank_transfer':
                    return $this->processBankTransferPayment($sale, $paymentData);
                case 'mixed':
                    return $this->processMixedPayment($sale, $paymentData);
                default:
                    throw new Exception('Unsupported payment method');
            }

        } catch (Exception $e) {
            Log::error("Payment processing error: " . $e->getMessage(), [
                'sale_id' => $sale->id,
                'payment_data' => $paymentData
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
                'transaction_id' => null
            ];
        }
    }

    /**
     * Process cash payment.
     */
    protected function processCashPayment(PosSale $sale, array $paymentData): array
    {
        $totalAmount = $sale->total_amount;
        $paidAmount = $paymentData['paid_amount'];

        if ($paidAmount < $totalAmount) {
            throw new Exception('Insufficient cash payment');
        }

        $changeAmount = $paidAmount - $totalAmount;

        $sale->update([
            'paid_amount' => $paidAmount,
            'change_amount' => $changeAmount,
            'payment_method' => 'cash',
            'status' => 'completed'
        ]);

        return [
            'success' => true,
            'message' => 'Cash payment processed successfully',
            'transaction_id' => $sale->sale_number,
            'change_amount' => $changeAmount
        ];
    }

    /**
     * Process card payment.
     */
    protected function processCardPayment(PosSale $sale, array $paymentData): array
    {
        // In a real implementation, this would integrate with a payment processor
        // For now, we'll simulate the process
        
        $cardDetails = $paymentData['card_details'] ?? [];
        $totalAmount = $sale->total_amount;

        // Simulate card processing (replace with actual payment gateway)
        $transactionResult = $this->simulateCardTransaction($totalAmount, $cardDetails);

        if (!$transactionResult['success']) {
            throw new Exception($transactionResult['message']);
        }

        $sale->update([
            'paid_amount' => $totalAmount,
            'change_amount' => 0,
            'payment_method' => 'card',
            'status' => 'completed',
            'payment_details' => [
                'card_type' => $cardDetails['card_type'] ?? 'unknown',
                'last_four' => $cardDetails['last_four'] ?? 'xxxx',
                'transaction_id' => $transactionResult['transaction_id'],
                'approval_code' => $transactionResult['approval_code']
            ]
        ]);

        return [
            'success' => true,
            'message' => 'Card payment processed successfully',
            'transaction_id' => $transactionResult['transaction_id'],
            'approval_code' => $transactionResult['approval_code']
        ];
    }

    /**
     * Process mobile money payment.
     */
    protected function processMobileMoneyPayment(PosSale $sale, array $paymentData): array
    {
        $mobileDetails = $paymentData['mobile_details'] ?? [];
        $totalAmount = $sale->total_amount;
        $phoneNumber = $mobileDetails['phone_number'] ?? '';
        $provider = $mobileDetails['provider'] ?? 'unknown';

        // Simulate mobile money transaction
        $transactionResult = $this->simulateMobileMoneyTransaction($totalAmount, $phoneNumber, $provider);

        if (!$transactionResult['success']) {
            throw new Exception($transactionResult['message']);
        }

        $sale->update([
            'paid_amount' => $totalAmount,
            'change_amount' => 0,
            'payment_method' => 'mobile_money',
            'status' => 'completed',
            'payment_details' => [
                'provider' => $provider,
                'phone_number' => $phoneNumber,
                'transaction_id' => $transactionResult['transaction_id'],
                'reference_code' => $transactionResult['reference_code']
            ]
        ]);

        return [
            'success' => true,
            'message' => 'Mobile money payment processed successfully',
            'transaction_id' => $transactionResult['transaction_id'],
            'reference_code' => $transactionResult['reference_code']
        ];
    }

    /**
     * Process bank transfer payment.
     */
    protected function processBankTransferPayment(PosSale $sale, array $paymentData): array
    {
        $bankDetails = $paymentData['bank_details'] ?? [];
        $totalAmount = $sale->total_amount;
        $referenceNumber = $bankDetails['reference_number'] ?? '';

        if (empty($referenceNumber)) {
            throw new Exception('Bank transfer reference number is required');
        }

        $sale->update([
            'paid_amount' => $totalAmount,
            'change_amount' => 0,
            'payment_method' => 'bank_transfer',
            'status' => 'completed',
            'payment_details' => [
                'reference_number' => $referenceNumber,
                'bank_name' => $bankDetails['bank_name'] ?? 'unknown',
                'account_number' => $bankDetails['account_number'] ?? 'unknown'
            ]
        ]);

        return [
            'success' => true,
            'message' => 'Bank transfer payment recorded successfully',
            'transaction_id' => $referenceNumber,
            'reference_number' => $referenceNumber
        ];
    }

    /**
     * Process mixed payment (combination of payment methods).
     */
    protected function processMixedPayment(PosSale $sale, array $paymentData): array
    {
        $paymentBreakdown = $paymentData['payment_breakdown'] ?? [];
        $totalAmount = $sale->total_amount;
        $totalPaid = 0;
        $results = [];

        foreach ($paymentBreakdown as $method => $amount) {
            if (!in_array($method, $this->allowedMethods) || $method === 'mixed') {
                throw new Exception("Invalid payment method in breakdown: {$method}");
            }

            $totalPaid += $amount;
            $results[$method] = $amount;
        }

        if (abs($totalPaid - $totalAmount) > 0.01) {
            throw new Exception('Payment breakdown does not match total amount');
        }

        $changeAmount = max(0, $totalPaid - $totalAmount);

        $sale->update([
            'paid_amount' => $totalPaid,
            'change_amount' => $changeAmount,
            'payment_method' => 'mixed',
            'status' => 'completed',
            'payment_details' => $results
        ]);

        return [
            'success' => true,
            'message' => 'Mixed payment processed successfully',
            'transaction_id' => $sale->sale_number,
            'payment_breakdown' => $results,
            'change_amount' => $changeAmount
        ];
    }

    /**
     * Simulate card transaction (replace with actual payment gateway).
     */
    protected function simulateCardTransaction(float $amount, array $cardDetails): array
    {
        // Simulate payment gateway response
        $success = rand(1, 100) <= 95; // 95% success rate

        if ($success) {
            return [
                'success' => true,
                'transaction_id' => 'TXN' . time() . rand(1000, 9999),
                'approval_code' => 'APPR' . rand(100000, 999999),
                'message' => 'Transaction approved'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Card declined - insufficient funds'
            ];
        }
    }

    /**
     * Simulate mobile money transaction.
     */
    protected function simulateMobileMoneyTransaction(float $amount, string $phoneNumber, string $provider): array
    {
        // Simulate mobile money provider response
        $success = rand(1, 100) <= 90; // 90% success rate

        if ($success) {
            return [
                'success' => true,
                'transaction_id' => strtoupper($provider) . time() . rand(100, 999),
                'reference_code' => 'REF' . rand(1000000, 9999999),
                'message' => 'Payment successful'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Mobile money payment failed - please try again'
            ];
        }
    }

    /**
     * Process refund payment.
     */
    public function processRefund(PosSale $originalSale, float $refundAmount): array
    {
        try {
            $paymentMethod = $originalSale->payment_method;
            
            switch ($paymentMethod) {
                case 'cash':
                    return $this->processCashRefund($originalSale, $refundAmount);
                case 'card':
                    return $this->processCardRefund($originalSale, $refundAmount);
                case 'mobile_money':
                    return $this->processMobileMoneyRefund($originalSale, $refundAmount);
                case 'bank_transfer':
                    return $this->processBankTransferRefund($originalSale, $refundAmount);
                case 'mixed':
                    return $this->processMixedRefund($originalSale, $refundAmount);
                default:
                    throw new Exception('Unsupported refund method');
            }

        } catch (Exception $e) {
            Log::error("Refund processing error: " . $e->getMessage(), [
                'original_sale_id' => $originalSale->id,
                'refund_amount' => $refundAmount
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Process cash refund.
     */
    protected function processCashRefund(PosSale $originalSale, float $refundAmount): array
    {
        return [
            'success' => true,
            'message' => 'Cash refund approved - please return cash to customer',
            'refund_method' => 'cash',
            'refund_amount' => $refundAmount
        ];
    }

    /**
     * Process card refund.
     */
    protected function processCardRefund(PosSale $originalSale, float $refundAmount): array
    {
        // Simulate card refund processing
        $paymentDetails = $originalSale->payment_details ?? [];
        $originalTransactionId = $paymentDetails['transaction_id'] ?? '';

        return [
            'success' => true,
            'message' => 'Card refund processed - funds will be returned to original card',
            'refund_method' => 'card',
            'refund_amount' => $refundAmount,
            'original_transaction_id' => $originalTransactionId,
            'refund_transaction_id' => 'REF' . time() . rand(1000, 9999)
        ];
    }

    /**
     * Process mobile money refund.
     */
    protected function processMobileMoneyRefund(PosSale $originalSale, float $refundAmount): array
    {
        $paymentDetails = $originalSale->payment_details ?? [];
        
        return [
            'success' => true,
            'message' => 'Mobile money refund initiated',
            'refund_method' => 'mobile_money',
            'refund_amount' => $refundAmount,
            'phone_number' => $paymentDetails['phone_number'] ?? 'unknown'
        ];
    }

    /**
     * Process bank transfer refund.
     */
    protected function processBankTransferRefund(PosSale $originalSale, float $refundAmount): array
    {
        return [
            'success' => true,
            'message' => 'Bank transfer refund recorded - manual processing required',
            'refund_method' => 'bank_transfer',
            'refund_amount' => $refundAmount
        ];
    }

    /**
     * Process mixed payment refund.
     */
    protected function processMixedRefund(PosSale $originalSale, float $refundAmount): array
    {
        $paymentDetails = $originalSale->payment_details ?? [];
        
        return [
            'success' => true,
            'message' => 'Mixed payment refund approved - process according to original payment methods',
            'refund_method' => 'mixed',
            'refund_amount' => $refundAmount,
            'original_breakdown' => $paymentDetails
        ];
    }

    /**
     * Validate payment data.
     */
    public function validatePaymentData(array $paymentData): array
    {
        $errors = [];

        if (!isset($paymentData['payment_method']) || !in_array($paymentData['payment_method'], $this->allowedMethods)) {
            $errors[] = 'Invalid payment method';
        }

        if (!isset($paymentData['paid_amount']) || $paymentData['paid_amount'] <= 0) {
            $errors[] = 'Invalid payment amount';
        }

        $method = $paymentData['payment_method'] ?? '';

        switch ($method) {
            case 'card':
                if (empty($paymentData['card_details'])) {
                    $errors[] = 'Card details are required';
                }
                break;
            case 'mobile_money':
                if (empty($paymentData['mobile_details']['phone_number'])) {
                    $errors[] = 'Phone number is required for mobile money';
                }
                break;
            case 'bank_transfer':
                if (empty($paymentData['bank_details']['reference_number'])) {
                    $errors[] = 'Reference number is required for bank transfer';
                }
                break;
            case 'mixed':
                if (empty($paymentData['payment_breakdown'])) {
                    $errors[] = 'Payment breakdown is required for mixed payment';
                }
                break;
        }

        return $errors;
    }

    /**
     * Get supported payment methods.
     */
    public function getSupportedMethods(): array
    {
        return [
            'cash' => [
                'name' => 'Cash',
                'icon' => 'fas fa-money-bill',
                'requires_change' => true
            ],
            'card' => [
                'name' => 'Credit/Debit Card',
                'icon' => 'fas fa-credit-card',
                'requires_change' => false
            ],
            'mobile_money' => [
                'name' => 'Mobile Money',
                'icon' => 'fas fa-mobile-alt',
                'requires_change' => false
            ],
            'bank_transfer' => [
                'name' => 'Bank Transfer',
                'icon' => 'fas fa-university',
                'requires_change' => false
            ],
            'mixed' => [
                'name' => 'Mixed Payment',
                'icon' => 'fas fa-coins',
                'requires_change' => true
            ]
        ];
    }
}