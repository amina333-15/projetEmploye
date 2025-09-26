<?php
namespace App\Http\Controllers;

use Exception;
use App\Models\Employe;
use App\Services\EmployeService;
use Illuminate\Http\Request;
use function Laravel\Prompts\password;

class EquipeController extends Controller
{


    public function listEquipe()
    {
        try {
            $servEqu = new EmployeService();
            $servEqu = $servEqu->getListEquipe();
            return view('listEquipe', compact('equipe'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }


    public function listEmployes()
    {
        try {
            $service = new EmployeService();
            $employes = $service->getListEmployes();
            return view('listEmployes', compact('employes'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

//    public function addEmploye()
//    {
//        $employe= new Employe();
//        return view('formEmploye', compact('employe'));
//    }


    public function addEmploye()
    {
        try {
            $employe = new Employe();
            return view('formEmploye', compact('employe'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function validEmploye(Request $request)
    {
        try {
            $id = $request->get('id');
            if ($id) {
                $service = new EmployeService();
                $employe = $service->getEmploye($id);
            } else {
                $employe = new Employe();
            }
            $employe->civilite = $request->input('civil');
            $employe->prenom = $request->input('prenom');
            $employe->nom = $request->input('nom');
            $employe->pwd = password_hash($request->input('mdp'), PASSWORD_DEFAULT);
            $employe->profil = $request->input('profil');
            $employe->interet = $request->input('interet');
            $employe->message = $request->input('msg');
            $service = new EmployeService();
            $service->saveEmploye($employe);
            return view('home');
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function editEmploye($id)
    {
        try {
            $service = new EmployeService();
            $employe = $service->getEmploye($id);
            return view('formEmploye', compact('employe'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }}
