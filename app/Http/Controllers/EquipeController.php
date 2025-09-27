<?php
namespace App\Http\Controllers;

use Exception;
use App\Models\Equipe;
use App\Services\EquipeService;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    public function listEquipe()
    {
        try {
            $service = new EquipeService();
            $equipe = $service->getListEquipe();
            return view('listEquipe', compact('equipe'));
       } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function addEquipe()
    {
        try {
            $employe = new Equipe();
            return view('formEquipe', compact('equipe'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function validEquipe(Request $request)
    {
        try {
            $id = $request->get('numEqu');
            if ($numEqu) {
                $service = new EquipeService();
                $equipe = $service->getEquipe($numEqu);
            } else {
                $equipe = new Equipe();
            }
            $equipe->numEqu = $request->input('numEqu');
            $equipe->code = $request->input('code');
            $equipe->libelle = request->input('libelle');
            $equipe->secteur = $request->input('secteur');
            
            $service = new EquipeService();
            $service->saveEquipe($equipe);
            return view('home');
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }




    
    public function editEquipe($id)
    {
        try {
            $service = new EquipeService();
            $equipe = $service->getEquipe($id);
            return view('formEquipe', compact('equipe'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }}
