@extends("layouts.master")

@section('content')
    <form method="POST" action="{{url('/validerEquipe')}}">
        {{csrf_field() }}

        <input type="hidden" name="id" value="{{ $equipe->numEqu }}">

        <h1>@if($equipe->numEqu) Fiche @else Ajout @endif d'une équipe</h1>








        <div class="col-md-12 card card-body bg-light">

            <!----- Début partie boutton radio--->
            <div class="form-group">
                <lebel class="col-md-3">Civilité :</lebel>
                <div class="col-md-6">
                    <p><input type="radio" name="civil" value="Mme" @if($equipe->civilite == "Mme") checked @endif>Madame</p>
                    <p><input type="radio" name="civil" value="M" @if($equipe->civilite == "M") checked @endif>Monsieur</p>
                </div>
            </div>
            <!----- Fin partie boutton radio--->

            <!----- Début partie text & mdp--->
            <div class="form-group">
                <label class="col-md-3">Nom :</label>
                <div class="col-md-6">
                    <input type="text" name="nom" value="{{ $employe->nom }}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Prénom :</label>
                <div class="col-md-6">
                    <input type="text" name="prenom" value="{{ $employe->prenom }}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Mot de passe :</label>
                <div class="col-md-6">
                    <input type="password" name="mdp" value="" class="form-control" @if (!$employe->numEmp) required @endif>
                </div>
            </div>
            <!----- Fin partie text & mdp--->

            <!----- Début partie select--->
            <div class="form-group">
                <label class="col-md-3">Profil : Vous êtes</label>
                <div class="col-md-6">
                    <select class="form-select" name="profil">
                        <option value="parti" @if ($employe->profil == "parti")  @endif>Un particulier</option>
                        <option value="profe" @if ($employe->profil == "profe")  @endif selected>Un professionnel</option>
                        <option value="insti" @if ($employe->profil == "insti")  @endif>Un institutionnel</option>
                    </select>
                </div>
            </div>
            <!----- Fin partie select--->

            <!----- Début partie checkbox--->
            <div class="form-group">
                <label class="col-md-6">Quel type de présentation recherchez-vous ?</label>
                <div class="col-md-6">
                    <p><input type="checkbox" name="interet" value="location" @if ($employe->interet == "location") checked @endif/>Location de mobilier</p>
                    <p><input type="checkbox" name="interet" value="achat" @if ($employe->interet == "achat") checked @endif/>Achat de mobilier</p>
                </div>
            </div>
            <!----- Fin partie checkbox--->

            <!----- Début partie commantaire--->
            <div class="form-group">
                <label class="col-md-3">Message :</label>
                <div class="col-md-6">
	                <textarea rows="2" name="msg">{{$employe->message}}</textarea>
                </div>
            </div>
            <!----- Fin partie commantaire--->

            <!--

                <div class="form-group">
                    <label class="col-md-3">Identifiant :</label>
                    <div class="col-md-6">
                        <input type="text" name="id" value="{{ $employe->numEmp }}">
                    </div>
                </div>
            </>
           ----->

            <!----- Début partie validation--->
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="submit" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{url('/')}}'">
                        Annuler
                    </button>
                     </div>
            </div>
            <!----- Fin partie validation--->

        </div>
    </form>
