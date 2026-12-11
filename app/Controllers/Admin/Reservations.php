<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservationModel;
use App\Models\ChambreModel;

class Reservations extends BaseController
{
    public function index()
    {
        $builder = (new ReservationModel())->builder();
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
        $villages = db_connect()->table('villages')->get()->getResultArray();
        $chambres = db_connect()->table('chambres')->get()->getResultArray();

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
        $db = db_connect();
        $reservationModel = new ReservationModel();
        $chambreModel = new ChambreModel();
        $nouveauStatut = trim((string) $this->request->getPost('statut'));
        $statutsAutorises = ['En attente', 'Confirmée', 'Annulée'];

        if (! in_array($nouveauStatut, $statutsAutorises, true)) {
            return redirect()->to('/admin/reservations')->with('error', 'Statut non valide.');
        }

        $db->transBegin();
        $reservation = $db->table('reservations')->where('id', $id)->get()->getRowArray();
        if (! $reservation) {
            $db->transRollback();
            return redirect()->to('/admin/reservations')->with('error', 'Réservation introuvable.');
        }

        $chambre = $db->table('chambres')->where('id', $reservation['chambre_id'])->get()->getRowArray();
        if (! $chambre) {
            $db->transRollback();
            return redirect()->to('/admin/reservations')->with('error', 'Chambre associée introuvable.');
        }

        $ancienStatut = mb_strtolower(trim((string) $reservation['statut']));
        $nouveauStatutNormalise = mb_strtolower($nouveauStatut);
        $ancienActif = ! in_array($ancienStatut, ['annulée', 'annulee'], true);
        $nouveauActif = $nouveauStatutNormalise !== 'annulée';

        // Une réservation active occupe déjà le stock. Une annulation le libère.
        if ($ancienActif && ! $nouveauActif) {
            $db->table('chambres')->where('id', $chambre['id'])->update([
                'nombre_disponible' => (int) $chambre['nombre_disponible'] + (int) $reservation['nombre_chambres'],
            ]);
        } elseif (! $ancienActif && $nouveauActif) {
            $quantite = (int) $reservation['nombre_chambres'];
            if ((int) $chambre['nombre_disponible'] < $quantite) {
                $db->transRollback();
                return redirect()->to('/admin/reservations')->with('error', 'Stock insuffisant pour réactiver cette réservation.');
            }
            $db->table('chambres')->where('id', $chambre['id'])->update([
                'nombre_disponible' => (int) $chambre['nombre_disponible'] - $quantite,
            ]);
        }

        $db->table('reservations')->where('id', $id)->update(['statut' => $nouveauStatut]);
        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->to('/admin/reservations')->with('error', 'La mise à jour a échoué.');
        }

        $db->transCommit();
        return redirect()->to('/admin/reservations')->with('success', 'Statut mis à jour.');
    }

    public function supprimer(int $id)
    {
        $db = db_connect();
        $db->transBegin();

        $reservation = $db->table('reservations')->where('id', $id)->get()->getRowArray();
        if (! $reservation) {
            $db->transRollback();
            return redirect()->to('/admin/reservations')->with('error', 'Réservation introuvable.');
        }

        $isCancelled = in_array(
            mb_strtolower(trim((string) $reservation['statut'])),
            ['annulée', 'annulee'],
            true
        );

        if (! $isCancelled) {
            $db->table('chambres')
                ->where('id', $reservation['chambre_id'])
                ->set('nombre_disponible', 'nombre_disponible + ' . (int) $reservation['nombre_chambres'], false)
                ->update();
        }

        $db->table('reservations')->where('id', $id)->delete();
        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->to('/admin/reservations')->with('error', 'La suppression a échoué.');
        }

        $db->transCommit();
        return redirect()->to('/admin/reservations')->with('success', 'Réservation supprimée et stock ajusté.');
    }
}
