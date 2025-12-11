<?php

namespace App\Http\Requests\Cajera;

use App\Models\OrderPayment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('cajera') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $items = collect($this->input('items', []))
            ->filter(fn ($item) => !empty($item['product_id']) && !empty($item['quantity']))
            ->values();

        $payments = collect($this->input('payments', []))
            ->filter(function ($payment) {
                $amountBs = (float) ($payment['amount_bs'] ?? 0);
                $amountUsd = (float) ($payment['amount_usd'] ?? 0);

                return !empty($payment['method']) && ($amountBs > 0 || $amountUsd > 0);
            })
            ->values();

        $documentType = strtoupper(trim((string) $this->input('customer_document_type')));
        $allowedTypes = ['V', 'E', 'J', 'P', 'G'];
        if (!in_array($documentType, $allowedTypes, true)) {
            $documentType = null;
        }

        $documentNumber = preg_replace('/[^0-9A-Za-z]/', '', (string) $this->input('customer_document_number'));
        if ($documentNumber === '') {
            $documentNumber = null;
        } else {
            $documentNumber = strtoupper($documentNumber);
        }

        $normalizeAmount = static function ($value): float {
            if ($value === null || $value === '') {
                return 0.0;
            }

            if (is_string($value)) {
                $value = str_replace([' ', ','], ['', '.'], $value);
                $value = preg_replace('/[^0-9.\-]/', '', $value);
            }

            return round((float) $value, 2);
        };

        $isCredit = filter_var($this->input('is_credit'), FILTER_VALIDATE_BOOLEAN);

        $changeOption = $this->input('change_option');
        if (!in_array($changeOption, ['return', 'credit', 'mixed'], true)) {
            $changeOption = 'return';
        }

        $changeReturnUsd = $normalizeAmount($this->input('change_return_usd'));
        $changeReturnBs = $normalizeAmount($this->input('change_return_bs'));
        $changeCreditUsd = $normalizeAmount($this->input('change_credit_usd'));
        $changeCreditBs = $normalizeAmount($this->input('change_credit_bs'));

        if ($isCredit) {
            $changeOption = null;
            $changeReturnUsd = 0.0;
            $changeReturnBs = 0.0;
            $changeCreditUsd = 0.0;
            $changeCreditBs = 0.0;
        }

        $this->merge([
            'items' => $items->all(),
            'payments' => $payments->all(),
            'is_credit' => $isCredit,
            'customer_document_type' => $documentType,
            'customer_document_number' => $documentNumber,
            'customer_document' => $documentType && $documentNumber ? $documentType . '-' . $documentNumber : null,
            'change_option' => $changeOption,
            'change_return_usd' => $changeReturnUsd,
            'change_return_bs' => $changeReturnBs,
            'change_credit_usd' => $changeCreditUsd,
            'change_credit_bs' => $changeCreditBs,
        ]);
    }

    public function rules(): array
    {
        $isCredit = $this->boolean('is_credit');

        $paymentRules = $isCredit ? ['array'] : ['required', 'array', 'min:1'];
        $paymentMethodRules = $isCredit
            ? ['nullable', 'string', Rule::in(array_keys(OrderPayment::METHODS))]
            : ['required', 'string', Rule::in(array_keys(OrderPayment::METHODS))];

        return [
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_document_type' => ['nullable', 'string', 'max:2', 'required_with:customer_document_number', Rule::in(['V', 'E', 'J', 'P', 'G'])],
            'customer_document_number' => ['nullable', 'string', 'max:30', 'required_with:customer_document_type', 'regex:/^[0-9A-Za-z]+$/'],
            'customer_document' => ['nullable', 'string', 'max:60'],
            'change_option' => ['nullable', 'string', Rule::in(['return', 'credit', 'mixed'])],
            'change_return_usd' => ['nullable', 'numeric', 'min:0'],
            'change_return_bs' => ['nullable', 'numeric', 'min:0'],
            'change_credit_usd' => ['nullable', 'numeric', 'min:0'],
            'change_credit_bs' => ['nullable', 'numeric', 'min:0'],
            'customer_phone' => $isCredit
                ? ['required', 'string', 'max:30']
                : ['nullable', 'string', 'max:30'],
            'customer_address' => $isCredit
                ? ['required', 'string', 'max:255']
                : ['nullable', 'string', 'max:255'],
            'customer_email' => ['nullable', 'string', 'max:150', 'email'],
            'notes' => ['nullable', 'string', 'max:500'],
            'is_credit' => ['boolean'],
            'due_date' => $isCredit
                ? ['required', 'date', 'after_or_equal:today']
                : ['nullable', 'date', 'after_or_equal:today'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payments' => $paymentRules,
            'payments.*.method' => $paymentMethodRules,
            'payments.*.amount_bs' => ['nullable', 'numeric', 'min:0'],
            'payments.*.amount_usd' => ['nullable', 'numeric', 'min:0'],
            'payments.*.reference' => ['nullable', 'string', 'max:120'],
        ];
    }
}



