<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservationModel;
use App\Models\VillageModel;
use App\Models\ChambreModel;

class Reservations extends BaseController
{
    public function index()
    {
        $model = new ReservationModel();
        $builder = $model->builder();

        $search = trim((string) $this->request->getGet('q'));
        $statut = trim((string) $this->request->getGet('statut'));

        if ($search !== '') {
            $builder->groupStart()
                ->like('nom_client', $search)
                ->orLike('prenom_client', $search)
                ->orLike('id', $search)
                ->groupEnd();
        }

        if ($statut !== '') {
            $builder->where('statut', $statut);
        }

        $reservations = $builder->orderBy('id', 'DESC')->get()->getResultArray();
        $villages = (new VillageModel())->findAll();
        $chambres = (new ChambreModel())->findAll();

        $villageNames = [];
        foreach ($villages as $village) {
            $villageNames[$village['id']] = $village['nom'];
        }
        $chambreNames = [];
        foreach ($chambres as $chambre) {
            $chambreNames[$chambre['id']] = $chambre['nom'];
        }

        return view('admin/reservations/index', [
            'reservations' => $reservations,
            'villageNames' => $villageNames,
            'chambreNames' => $chambreNames,
            'search' => $search,
            'statut' => $statut,
        ]);
    }

    public function changerStatut(int $id)
    {
        $reservation = (new ReservationModel())->find($id);
        if (! $reservation) {
            return redirect()->to('/admin/reservations')->with('error', 'Réservation introuvable.');
        }

        $nouveauStatut = (string) $this->request->getPost('statut');
        $statutsAutorises = ['En attente', 'Confirmée', 'Annulée'];

        if (! in_array($nouveauStatut, $statutsAutorises, true)) {
            return redirect()->to('/admin/reservations')->with('error', 'Statut non valide.');
        }

        (new ReservationModel())->update($id, ['statut' => $nouveauStatut]);
        return redirect()->to('/admin/reservations')->with('success', 'Statut de la réservation mis à jour.');
    }

    public function supprimer(int $id)
    {
        $model = new ReservationModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/reservations')->with('error', 'Réservation introuvable.');
        }

        $model->delete($id);
        return redirect()->to('/admin/reservations')->with('success', 'Réservation supprimée.');
    }
}
