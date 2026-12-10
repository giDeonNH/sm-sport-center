<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isAdmin = $this->user()?->isAdmin() ?? false;

        return [
            'id_pengguna' => $isAdmin ? 'required|exists:pengguna,id_pengguna' : 'nullable',
            'id_lapangan' => 'required|exists:lapangan,id_lapangan',
            'tanggal'     => 'required|date_format:Y-m-d|after_or_equal:today',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ];
    }

    public function messages(): array
    {
        return [
            'id_pengguna.required'    => 'Silakan pilih pelanggan terlebih dahulu.',
            'id_lapangan.required'    => 'Silakan pilih lapangan terlebih dahulu.',
            'tanggal.after_or_equal'  => 'Tanggal reservasi tidak boleh kurang dari hari ini.',
            'jam_mulai.date_format'   => 'Format jam mulai tidak valid (gunakan HH:MM).',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid (gunakan HH:MM).',
            'jam_selesai.after'       => 'Jam selesai harus lebih akhir dari jam mulai.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $mulai = Carbon::createFromFormat('H:i', $this->input('jam_mulai'));
            $selesai = Carbon::createFromFormat('H:i', $this->input('jam_selesai'));

            // Wajib kelipatan jam bulat (:00) dengan durasi minimal 1 jam
            if ($mulai->minute !== 0 || $selesai->minute !== 0) {
                $validator->errors()->add('jam_mulai', 'Pemesanan lapangan hanya berlaku per jam bulat (menit :00).');
                return;
            }

            if ($mulai->diffInMinutes($selesai) < 60) {
                $validator->errors()->add('jam_selesai', 'Durasi sewa minimal adalah 1 jam.');
                return;
            }

            // Batas jam operasional 08:00 - 22:00
            if ($mulai->hour < 8 || $selesai->hour > 22 || ($selesai->hour === 22 && $selesai->minute > 0)) {
                $validator->errors()->add('jam_mulai', 'Jam operasional lapangan adalah pukul 08:00 hingga 22:00.');
                return;
            }

            // Tolak jam yang sudah lewat jika memesan untuk hari ini
            $now = Carbon::now('Asia/Jakarta');
            if ($this->input('tanggal') === $now->toDateString() && $mulai->format('H:i') <= $now->format('H:i')) {
                $validator->errors()->add('jam_mulai', 'Jam mulai yang dipilih sudah terlewat untuk hari ini.');
            }
        });
    }
}