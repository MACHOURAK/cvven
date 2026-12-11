<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservationModel;
use App\Models\VillageModel;
use App\Models\ChambreModel;
use App\Models\ServiceModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $reservationModel = new ReservationModel();
        $reservations = $reservationModel->orderBy('id', 'DESC')->findAll(8);

        $allReservations = $reservationModel->findAll();
        $stats = [
            'villages' => (new VillageModel())->countAllResults(),
            'chambres' => (new ChambreModel())->countAllResults(),
            'services' => (new ServiceModel())->countAllResults(),
            'reservations' => count($allReservations),
            'confirmees' => 0,
            'attente' => 0,
            'annulees' => 0,
            'revenu' => 0.0,
        ];

        foreach ($allReservations as $reservation) {
            $status = mb_strtolower(trim((string) ($reservation['statut'] ?? '')));
            if (in_array($status, ['confirmée', 'confirmee'], true)) {
                $stats['confirmees']++;
                $stats['revenu'] += (float) ($reservation['prix_total'] ?? 0);
            } elseif (in_array($status, ['annulée', 'annulee'], true)) {
                $stats['annulees']++;
            } else {
                $stats['attente']++;
            }
        }

        return view('admin/dashboard', [
            'reservations' => $reservations,
            'stats' => $stats,
        ]);
    }
}
