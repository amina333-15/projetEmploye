<?php

namespace App\Services;
use App\Exceptions\UserException;
use App\Models\Employe;
use Illuminate\Database\QueryException;

//class EmployeService
//{
//    public function getListEmployes(){
//        $liste = Employe::query()->select()->orderBy('nom')->get();
//        return $liste;
//    }

    public function getListEquipe(){
        try {
            $liste = Employe::query()->select()->orderBy('secteur')->get();
         } catch(QueryException $exception){
            $userMessage="Impossible d'accéder à la base de données.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
        return $liste;
    }

    public function saveEquipe(Equipe $equipe)
    {
        try {
            $equipe->save();
        } catch(QueryException $exception){
            $userMessage="Impossible de mettre à jour la base de données.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }


   // public function getEquipe($id)
    //{
     ///   try {
     //       $equipe = Equipe::query()->find($id);
      //      return $equipe;
      //  }catch(QueryException $exception){
      //      $userMessage="Impossible de lire la base de données.";
      //      throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
      //  }
    //}
}
