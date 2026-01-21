<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleHR
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur a une session valide
        if (!session()->has('utilisateur_id')) {
            return redirect('/auth/login')->with('error', 'Veuillez vous authentifier d\'abord.');
        }

        // Récupérer le rôle de l'utilisateur depuis la session
        $idRole = session()->get('id_role');

        // Les rôles autorisés (Admin = 1, Responsable RH = 2)
        // Ajustez les IDs selon votre base de données
        $authorizedRoles = [1, 2]; // Admin et Responsable RH

        if (!in_array($idRole, $authorizedRoles)) {
            return redirect('/dashboard')->with('error', 'Vous n\'avez pas les permissions pour accéder à cette ressource.');
        }

        return $next($request);
    }
}
