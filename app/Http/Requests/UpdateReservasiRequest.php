<?php

namespace App\Http\Requests;

use App\Models\Reservasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    Reservasi::STATUS_DIKONFIRMASI,
                    Reservasi::STATUS_SELESAI,
                    Reservasi::STATUS_DIBATALKAN,
                ]),
            ],
            'status_bayar' => [
                'required',
                Rule::in([
                    Reservasi::BAYAR_BELUM,
                    Reservasi::BAYAR_LUNAS,
                    Reservasi::BAYAR_DIBATALKAN,
                ]),
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $status = $this->input('status');
            $statusBayar = $this->input('status_bayar');

            if ($status === Reservasi::STATUS_DIBATALKAN && $statusBayar === Reservasi::BAYAR_LUNAS) {
                $validator->errors()->add('status_bayar', 'Status pembayaran tidak boleh Lunas jika reservasi Dibatalkan.');
            }

            if ($statusBayar === Reservasi::BAYAR_DIBATALKAN && $status !== Reservasi::STATUS_DIBATALKAN) {
                $validator->errors()->add('status', 'Status reservasi harus Dibatalkan jika status pembayaran Dibatalkan.');
            }

            if ($status === Reservasi::STATUS_SELESAI && $statusBayar !== Reservasi::BAYAR_LUNAS) {
                $validator->errors()->add('status', 'Reservasi hanya dapat ditandai Selesai setelah pembayaran Lunas.');
            }
        });
    }
}