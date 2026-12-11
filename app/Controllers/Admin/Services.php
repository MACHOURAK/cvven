<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;
use App\Models\VillageModel;

class Services extends BaseController
{
    public function index()
    {
        $services = (new ServiceModel())->orderBy('id', 'DESC')->findAll();
        $villages = (new VillageModel())->findAll();
        $names = [];
        foreach ($villages as $village) {
            $names[$village['id']] = $village['nom'];
        }

        return view('admin/services/index', ['services' => $services, 'villageNames' => $names]);
    }

    public function ajouter()
    {
        return view('admin/services/form', ['service' => null, 'villages' => (new VillageModel())->findAll(), 'action' => '/admin/services/enregistrer']);
    }

    public function enregistrer()
    {
        $data = $this->validateData();
        if ($data === null) {
            return redirect()->back()->withInput()->with('error', 'Veuillez renseigner un service et un village valide.');
        }

        (new ServiceModel())->insert($data);
        return redirect()->to('/admin/services')->with('success', 'Service ajouté.');
    }

    public function modifier(int $id)
    {
        $service = (new ServiceModel())->find($id);
        if (! $service) {
            return redirect()->to('/admin/services')->with('error', 'Service introuvable.');
        }

        return view('admin/services/form', ['service' => $service, 'villages' => (new VillageModel())->findAll(), 'action' => '/admin/services/modifier/' . $id]);
    }

    public function enregistrerModification(int $id)
    {
        $model = new ServiceModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/services')->with('error', 'Service introuvable.');
        }

        $data = $this->validateData();
        if ($data === null) {
            return redirect()->back()->withInput()->with('error', 'Veuillez renseigner un service et un village valide.');
        }

        $model->update($id, $data);
        return redirect()->to('/admin/services')->with('success', 'Service modifié.');
    }

    public function supprimer(int $id)
    {
        $model = new ServiceModel();
        if ($model->find($id)) {
            $model->delete($id);
            return redirect()->to('/admin/services')->with('success', 'Service supprimé.');
        }

        return redirect()->to('/admin/services')->with('error', 'Service introuvable.');
    }

    private function validateData(): ?array
    {
        $nom = trim((string) $this->request->getPost('nom'));
        $villageId = (int) $this->request->getPost('village_id');
        if ($nom === '' || $villageId < 1 || ! (new VillageModel())->find($villageId)) {
            return null;
        }

        return ['nom' => $nom, 'village_id' => $villageId];
    }
}
