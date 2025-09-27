
<!doctype html>
<html lang="fr">

<head>
    <title>projet Employes</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="/assets/css/employes.css"/>

</head>

<body class="body">
<div>
    <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">Gestion des employés</a>
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle
navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <!------------------------ Partie Employé ------------------------->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/listerEmployes') }}">Liste des employés</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/ajouterEmploye') }}">Ajout d'employé</a>
                    </li>
                    <!------------------------ Partie Equipe s------------------------->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/listerEquipe') }}">Lister équipe</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/ajouterEquipe') }}">Ajout d'une équipe</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

</div>
<div class="container">
    @yield('content')
</div>

<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
