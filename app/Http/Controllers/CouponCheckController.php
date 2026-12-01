<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponCheckController extends Controller
{
    /**
     * Validate a promo code against a service, amount, and customer constraints.
     */
    public function check(Request $request): JsonResponse
    {
        $request->validate([
            'code' => ['required', 'string'],
            'service_id' => ['nullable', 'integer'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'customer_email' => ['nullable', 'string', 'max:100'],
        ]);

        $code = strtoupper(trim($request->input('code')));
        $coupon = Coupon::with(['service', 'category'])->where('code', $code)->first();

        if (! $coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'The coupon code provided does not exist.',
            ], 422);
        }

        $amount = 0.0;
        if ($request->filled('total_amount')) {
            $amount = (float) $request->input('total_amount');
        } elseif ($request->filled('amount')) {
            $amount = (float) $request->input('amount');
        } elseif ($request->filled('service_id')) {
            $service = Service::find($request->input('service_id'));
            $amount = $service ? (float) $service->price : 0.0;
        }

        $serviceId = $request->integer('service_id') ?: null;
        $customerPhone = $request->string('customer_phone')->trim()->value() ?: null;
        $customerEmail = $request->string('customer_email')->trim()->value() ?: null;

        $validationError = $coupon->validationError($amount, $customerPhone, $customerEmail, $serviceId);

        if ($validationError !== null) {
            return response()->json([
                'valid' => false,
                'message' => $validationError,
            ], 422);
        }

        $discount = $coupon->calculateDiscount($amount);
        $newTotal = max(0.0, $amount - $discount);

        return response()->json([
            'valid' => true,
            'code' => $coupon->code,
            'discount' => $discount,
            'discount_type' => $coupon->discount_type,
            'discount_value' => $coupon->discount_value,
            'max_discount_amount' => $coupon->max_discount_amount,
            'discount_amount' => $discount,
            'new_total' => $newTotal,
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
            ],
            'message' => 'Privilege code '.$coupon->code.' applied: saved BDT '.number_format($discount),
        ]);
    }
}
