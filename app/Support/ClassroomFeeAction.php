<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/** Presentation only. Checkout amounts and payment eligibility remain server-side in Phase 16. */
final class ClassroomFeeAction
{
    public static function onlineAvailable(int $batchId): bool
    {
        // Phase 15 installations without Phase 16 must continue to render normally.
        if (!class_exists(MentumPayments::class) || !config('mentum_payments.enabled')
            || !Route::has('mentum.payments.checkout')
            || !Schema::hasTable('mentum_payment_fee_rules')) {
            return false;
        }

        $options = MentumPayments::options();
        return !empty($options[(string) $batchId]);
    }

    public static function resolve(array $program): array
    {
        $registration = route('classroom.registration', ['program' => $program['slug']]);
        if (self::onlineAvailable((int) $program['id'])) {
            return ['label' => 'Pay now', 'url' => $registration];
        }

        $label = (string) ($program['fees_button_label'] ?? 'Register now');
        // An outdated manually entered payment label must not advertise disabled checkout.
        if (strcasecmp(trim($label), 'Pay now') === 0) {
            return ['label' => 'Register now', 'url' => $registration];
        }

        return [
            'label' => $label,
            'url' => ClassroomPrograms::safeUrl($program['fees_button_url'] ?? null) ?: $registration,
        ];
    }
}
